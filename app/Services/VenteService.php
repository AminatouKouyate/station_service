<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\Approvisionnement;
use App\Models\User;
use App\Models\Vente;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

class VenteService
{
    /**
     * Enregistrer une nouvelle vente.
     * - Réduit le stock de la pompe/citerne
     * - Crée une activité
     * - Calcule le coût d'achat et le bénéfice
     *
     * @param array $data Données de la vente
     * @param User $user Utilisateur (pompiste/gérant) qui enregistre
     * @return Vente
     * @throws \Exception
     */
    public function create(array $data, User $user): Vente
    {
        return DB::transaction(function () use ($data, $user) {
            $typeVente = $data['type_vente'] ?? 'pompe';

            if (empty($data['quantite']) || $data['quantite'] <= 0) {
                throw new \Exception('La quantité doit être positive');
            }

            // Calcul du coût d'achat
            $coutAchat = $this->calculateCoutAchat($data);

            // Calcul du bénéfice
            $prixTotal = $data['quantite'] * $data['prix_unitaire'];
            $benefice = $prixTotal - $coutAchat;

            $payload = [
                'station_id' => $data['station_id'] ?? null,
                'pompe_id' => $data['pompe_id'] ?? null,
                'citerne_id' => $data['citerne_id'] ?? null,
                'produit_id' => $data['produit_id'],
                'user_id' => $user->id,
                'client_id' => $data['client_id'] ?? null,
                'type_vente' => $typeVente,
                'quantite' => $data['quantite'],
                'prix_unitaire' => $data['prix_unitaire'],
                'prix_total' => $prixTotal,
                'date_vente' => $data['date_vente'] ?? today(),
                'index_depart' => $data['index_depart'] ?? null,
                'index_arrivee' => $data['index_arrivee'] ?? null,
            ];

            // Compatibilité schéma : certains environnements/tests peuvent utiliser une structure
            // de table sans colonnes cout_achat/benefice.
            if (Schema::hasColumn('ventes', 'cout_achat')) {
                $payload['cout_achat'] = $coutAchat;
            }
            if (Schema::hasColumn('ventes', 'benefice')) {
                $payload['benefice'] = $benefice;
            }

            $vente = Vente::create($payload);

            $this->updateStocks($vente, !empty($data['transfert_station']));

            ActivityLog::create([
                'user_id' => $user->id,
                'action' => 'create',
                'model_type' => Vente::class,
                'model_id' => $vente->id,
                'description' => "Vente créée : {$vente->quantite} L à {$vente->prix_unitaire} (Bénéfice: {$benefice})",
                'properties' => ['type' => $typeVente, 'benefice' => $benefice],
            ]);

            return $vente;
        });
    }

    /**
     * Calculer le coût d'achat en fonction du type de vente.
     *
     * @param array $data Données de la vente
     * @return float
     */
    private function calculateCoutAchat(array $data): float
    {
        $quantite = (float) $data['quantite'];

        // Pour les ventes de citerne : prix d'achat = coût d'approvisionnement
        if (!empty($data['citerne_id']) && $data['type_vente'] === 'citerne') {
            $citerne = \App\Models\Citerne::find($data['citerne_id']);
            if ($citerne) {
                // 1. Prix d'achat unitaire stocké sur la citerne (mis à jour lors de l'approvisionnement)
                if ($citerne->prix_achat_unitaire) {
                    return $quantite * (float) $citerne->prix_achat_unitaire;
                }
                // 2. Fallback : dernier prix d'approvisionnement validé
                $dernierPrix = $citerne->dernierPrixApprovision();
                if ($dernierPrix) {
                    return $quantite * $dernierPrix;
                }
            }
        }

        // Pour les ventes de pompe/station : utiliser le coût réellement enregistré
        // lors du dernier approvisionnement validé de cette station.
        if (!empty($data['station_id']) && !empty($data['produit_id'])) {
            $prixApprovisionnement = Approvisionnement::dernierPrixStation(
                (int) $data['station_id'],
                (int) $data['produit_id'],
                $data['date_vente'] ?? today()
            );

            if ($prixApprovisionnement !== null) {
                return $quantite * $prixApprovisionnement;
            }
        }

        // Fallback: coût fourni en données
        if (!empty($data['cout_achat'])) {
            return (float) $data['cout_achat'];
        }

        if (!empty($data['station_id'])) {
            throw new \RuntimeException(
                "Aucun prix d'approvisionnement validé n'existe pour ce produit dans la station."
            );
        }

        return 0;
    }

    /**
     * Mettre à jour les stocks suite à une vente.
     *
     * @param Vente $vente
     * @return void
     */
    protected function updateStocks(Vente $vente, bool $transfertStation = false): void
    {
        $quantite = $vente->quantite;

        if ($vente->type_vente === 'citerne' && $vente->citerne_id) {
            $citerne = $vente->citerne;
            $citerne->decrement('stock_actuel', $quantite);
            $citerne->refresh();
            if ($citerne->stock_actuel <= 0) {
                $citerne->update(['produit_id' => null, 'stock_actuel' => 0]);
            }

            if ($transfertStation && $vente->station_id && $vente->produit_id) {
                $stationProduit = \App\Models\StationProduit::firstOrCreate(
                    [
                        'station_id' => $vente->station_id,
                        'produit_id' => $vente->produit_id,
                    ],
                    ['stock' => 0]
                );
                $stationProduit->increment('stock', $quantite);
                Log::info("Transfert citerne → station pour vente #{$vente->id} : +{$quantite} L station");
            } else {
                Log::info("Vente client depuis citerne #{$vente->id} : -{$quantite} L");
            }

            return;
        }

        if ($vente->citerne_id) {
            $vente->citerne->decrement('stock_actuel', $quantite);
        }

        if ($vente->station_id && $vente->produit_id) {
            $stationProduit = \App\Models\StationProduit::where([
                'station_id' => $vente->station_id,
                'produit_id' => $vente->produit_id,
            ])->first();

            if ($stationProduit) {
                $stationProduit->decrement('stock', $quantite);
            }
        }

        $vente->produit->decrement('stock', $quantite);

        Log::info("Stocks réduits pour vente #{$vente->id} : -{$quantite} L");
    }

    /**
     * Obtenir les statistiques de ventes.
     */
    public function getStats(\Carbon\Carbon $startDate = null, \Carbon\Carbon $endDate = null)
    {
        $query = Vente::query();

        if ($startDate) {
            $query->whereDate('date_vente', '>=', $startDate);
        }

        if ($endDate) {
            $query->whereDate('date_vente', '<=', $endDate);
        }

        return [
            'total_ventes' => $query->count(),
            'total_quantite' => $query->sum('quantite'),
            'total_revenue' => $query->sum('prix_total'),
            'moyenne_vente' => $query->avg('prix_total'),
        ];
    }

    /**
     * Obtenir les ventes par station.
     */
    public function getByStation(
        int $stationId,
        \Carbon\Carbon $startDate = null,
        \Carbon\Carbon $endDate = null
    ) {
        $query = Vente::where('station_id', $stationId);

        if ($startDate) {
            $query->whereDate('date_vente', '>=', $startDate);
        }

        if ($endDate) {
            $query->whereDate('date_vente', '<=', $endDate);
        }

        // Sécurité performance : éviter de rapatrier l'historique complet
        if (!$startDate && !$endDate) {
            return $query->latest('date_vente')->limit(500)->get();
        }

        return $query->latest('date_vente')->get();
    }

    /**
     * Obtenir les ventes par produit.
     */
    public function getByProduit(
        int $produitId,
        \Carbon\Carbon $startDate = null,
        \Carbon\Carbon $endDate = null
    ) {
        $query = Vente::where('produit_id', $produitId);

        if ($startDate) {
            $query->whereDate('date_vente', '>=', $startDate);
        }

        if ($endDate) {
            $query->whereDate('date_vente', '<=', $endDate);
        }

        // Sécurité performance : éviter de rapatrier l'historique complet
        if (!$startDate && !$endDate) {
            return $query->latest('date_vente')->limit(500)->get();
        }

        return $query->latest('date_vente')->get();
    }
}
