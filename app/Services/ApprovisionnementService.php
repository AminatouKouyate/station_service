<?php

namespace App\Services;

use App\Models\Approvisionnement;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

/**
 * Service de gestion des Approvisionnements.
 * Centralise la logique métier : création, validation, rejet, impact stocks.
 */
class ApprovisionnementService
{
    /**
     * Créer un nouvel approvisionnement.
     *
     * @param array $data Données du nouvel approvisionnement
     * @param User $user Utilisateur qui crée
     * @return Approvisionnement
     * @throws \Exception
     */
    public function create(array $data, User $user): Approvisionnement
    {
        return DB::transaction(function () use ($data, $user) {
            $prixUnitaire = $data['prix_unitaire'] ?? null;
            $appro = Approvisionnement::create([
                'station_id' => $data['station_id'] ?? null,
                'fournisseur_id' => $data['fournisseur_id'] ?? null,
                'citerne_id' => $data['citerne_id'] ?? null,
                'from_citerne' => $data['from_citerne'] ?? false,
                'produit_id' => $data['produit_id'],
                'quantite' => $data['quantite'],
                'prix_unitaire' => $prixUnitaire,
                'prix_total' => $prixUnitaire ? $data['quantite'] * $prixUnitaire : null,
                'date_approvisionnement' => $data['date_approvisionnement'] ?? today(),
                'est_import' => $data['est_import'] ?? false,
                'statut' => $data['statut'] ?? Approvisionnement::STATUT_EN_ATTENTE,
            ]);

            // Validation immédiate : permettre à l'admin de créer directement un approvisionnement validé,
            // même si aucun "statut" n'est fourni dans $data.
            if ($user->isAdmin() && $appro->citerne_id) {
                $appro->update(['statut' => Approvisionnement::STATUT_VALIDE]);
                $this->validate($appro, $user);
            } elseif ($appro->statut === Approvisionnement::STATUT_VALIDE) {
                $this->validate($appro, $user);
            }

            // Log l'action
            $produitName = $appro->produit?->nom ?? 'N/A';
            ActivityLog::create([
                'user_id' => $user->id,
                'action' => 'create',
                'model_type' => Approvisionnement::class,
                'model_id' => $appro->id,
                'description' => "Approvisionnement créé : {$appro->quantite} {$produitName}",
                'properties' => $appro->toArray(),
            ]);

            return $appro;
        });
    }

    /**
     * Valider un approvisionnement.
     * Met à jour le stock de la citerne et/ou station.
     *
     * @param Approvisionnement $appro
     * @param User|null $user
     * @return void
     * @throws \Exception
     */
    public function validate(Approvisionnement $appro, ?User $user = null): void
    {
        DB::transaction(function () use ($appro, $user) {
            // Marquer comme validé
            $appro->update(['statut' => Approvisionnement::STATUT_VALIDE]);

            // Mettre à jour le stock
            $this->updateStocks($appro, true);

            // Log
            $produitName = $appro->produit?->nom ?? 'N/A';
            ActivityLog::create([
                'user_id' => $user?->id,
                'action' => 'validate',
                'model_type' => Approvisionnement::class,
                'model_id' => $appro->id,
                'description' => "Approvisionnement validé : {$appro->quantite} {$produitName}",
            ]);

            // Notifier l'administrateur si approvisionnement import
            if ($appro->est_import) {
                // Notification : "Approvisionnement import validé"
                // NotificationService::notifyAdmins(...)
            }
        });
    }

    /**
     * Rejeter une demande d'approvisionnement.
     *
     * @param Approvisionnement $appro
     * @param string|null $raison
     * @param User|null $user
     * @return void
     */
    public function reject(Approvisionnement $appro, ?string $raison = null, ?User $user = null): void
    {
        DB::transaction(function () use ($appro, $raison, $user) {
            $appro->update(['statut' => Approvisionnement::STATUT_REJETE]);

            ActivityLog::create([
                'user_id' => $user?->id,
                'action' => 'reject',
                'model_type' => Approvisionnement::class,
                'model_id' => $appro->id,
                'description' => "Approvisionnement rejeté : {$raison}",
                'properties' => ['raison' => $raison],
            ]);
        });
    }

    /**
     * Mettre à jour les stocks suite à un appro.
     * - Augmente le stock de la citerne (si citerne_id)
     * - Augmente le stock de la station-produit
     *
     * @param Approvisionnement $appro
     * @param bool $add Ajouter (true) ou retirer (false) le stock
     * @return void
     */
    protected function updateStocks(Approvisionnement $appro, bool $add = true): void
    {
        $quantity = $appro->quantite;
        $signedQuantity = $add ? $quantity : -$quantity;

        // Mettre à jour la citerne si fournie
        $fromCiterne = $appro->from_citerne;

        if ($appro->citerne_id) {
        $citerne = $appro->citerne;

        // Mettre à jour le prix d'achat unitaire de la citerne à partir de l'approvisionnement
        // (compatibilité schéma : certaines DB de test / environnements peuvent ne pas avoir cette colonne)
        if (
            $add
            && $appro->prix_unitaire
            && !($appro->station_id && $fromCiterne)
            && Schema::hasColumn('citernes', 'prix_achat_unitaire')
        ) {
            $citerne->update(['prix_achat_unitaire' => $appro->prix_unitaire]);
        }

        if ($appro->station_id && $fromCiterne) {
                // Transfert d'une citerne vers une station : retirer du stock de la citerne.
                if ($add) {
                    if ($quantity > $citerne->stock_actuel) {
                        throw new \RuntimeException("Stock insuffisant dans la citerne pour ce transfert.");
                    }
                    $citerne->decrement('stock_actuel', $quantity);
                } else {
                    $citerne->increment('stock_actuel', $quantity);
                }
            } else {
                if ($add) {
                    // Vérifier compatibilité produit uniquement quand on remplit la citerne depuis l'extérieur.
                    if (!$citerne->canReceiveProduit($appro->produit_id)) {
                        throw new \RuntimeException("La citerne contient déjà un autre produit. Videz-la avant de changer de produit.");
                    }

                    if ($citerne->isEmpty()) {
                        $citerne->update(['produit_id' => $appro->produit_id]);
                    }
                }

                $citerne->increment('stock_actuel', $signedQuantity);
            }

            $citerne->refresh();
            if ($citerne->stock_actuel <= 0) {
                $citerne->update(['produit_id' => null, 'stock_actuel' => 0]);
            }
        }

        // Mettre à jour stock par station-produit
        if ($appro->station_id && $appro->produit_id) {
            $stationProduit = \App\Models\StationProduit::firstOrCreate(
                [
                    'station_id' => $appro->station_id,
                    'produit_id' => $appro->produit_id,
                ],
                ['stock' => 0]
            );

            $stationProduit->increment('stock', $signedQuantity);
        }

        // Mettre à jour stock global du produit uniquement si ce n'est pas un transfert citerne -> station.
        if (!($appro->station_id && $appro->citerne_id && $fromCiterne)) {
            $appro->produit->increment('stock', $signedQuantity);
        }

        Log::info("Stocks mis à jour pour approvisionnement #{$appro->id} : {$signedQuantity} unités");
    }

    /**
     * Obtenir les approvisionment en attente.
     */
    public function getPendingApprovisionnements()
    {
        return Approvisionnement::where('statut', Approvisionnement::STATUT_EN_ATTENTE)
            ->with(['station', 'produit', 'fournisseur'])
            ->latest()
            ->get();
    }

    /**
     * Obtenir les stats des approvisionment.
     */
    public function getStats()
    {
        return [
            'pending_count' => Approvisionnement::where('statut', Approvisionnement::STATUT_EN_ATTENTE)->count(),
            'validated_count' => Approvisionnement::where('statut', Approvisionnement::STATUT_VALIDE)->count(),
            'rejected_count' => Approvisionnement::where('statut', Approvisionnement::STATUT_REJETE)->count(),
            'total_value' => Approvisionnement::sum('prix_total'),
        ];
    }
}
