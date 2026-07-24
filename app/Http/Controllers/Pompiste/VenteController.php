<?php

namespace App\Http\Controllers\Pompiste;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Client;
use App\Models\Document;
use App\Models\Produit;
use App\Models\Station;
use App\Models\StationProduit;
use App\Models\Vente;
use App\Services\NotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/** Contrôleur des ventes (Pompiste) — permet au pompiste de voir et créer ses propres ventes. */
class VenteController extends Controller
{
    /** Liste des ventes du pompiste connecté uniquement. */
    public function index(Request $request): View
    {
        $user = $request->user();
        $query = Vente::with(['station', 'produit', 'user', 'pompe'])
            ->where('user_id', $user->id)
            ->latest();

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->whereHas('station', fn($q2) => $q2->where('nom', 'like', "%{$search}%"))
                  ->orWhereHas('produit', fn($q2) => $q2->where('nom', 'like', "%{$search}%"));
            });
        }

        // KPIs (sur l'ensemble filtré, avant pagination)
        $nombreVentes = (clone $query)->count();
        $recettesTotales = (clone $query)->sum('prix_total');
        $quantiteTotale = (clone $query)->sum('quantite');

        $ventes = $query->paginate(15)->withQueryString();

        return view('pompiste.ventes.index', compact(
            'ventes',
            'nombreVentes',
            'recettesTotales',
            'quantiteTotale'
        ));
    }

    /** Formulaire de création de vente — prépare les données de stock pour l'interface JS. */
    public function create(Request $request): View
    {
        $user = $request->user();

        if ($user->station_id) {
            $stations = Station::where('id', $user->station_id)->get();
        } else {
            $stations = Station::where('is_active', true)->orderBy('nom')->get();
        }

        $produits = Produit::orderBy('nom')->get();

        // Préparer les données de stock pour le JavaScript
        $stockData = [];
        foreach ($stations as $station) {
            foreach ($station->stockProduits()->with('produit')->get() as $sp) {
                $stockData[$station->id][$sp->produit_id] = [
                    'stock' => (float) $sp->stock,
                    'prix_vente' => (float) $sp->produit->prix_vente,
                    'nom' => $sp->produit->nom,
                ];
            }
        }

        $clients = Client::orderBy('nom')->get();

        return view('pompiste.ventes.create', compact('stations', 'produits', 'stockData', 'clients'));
    }

    /** Enregistre une vente — vérifie le stock, crée automatiquement une facture si un client est spécifié. */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'station_id' => 'required|exists:stations,id',
            'produit_id' => 'required|exists:produits,id',
            'quantite' => 'required|numeric|min:0.01',
            'client_id' => 'nullable|exists:clients,id',
        ]);

        $user = $request->user();
        $stationId = $user->station_id ?? $data['station_id'];
        $produit = Produit::findOrFail($data['produit_id']);

        $stationProduit = StationProduit::where('station_id', $stationId)
            ->where('produit_id', $produit->id)->first();

        $stockStation = $stationProduit->stock ?? 0;
        if ($data['quantite'] > $stockStation) {
            return back()->withInput()->withErrors(['quantite' => "Quantité supérieure au stock de la station ({$stockStation} L disponibles)."]);
        }

        $prixUnitaire = $produit->prix_vente;
        $prixTotal = round($data['quantite'] * $prixUnitaire, 2);

        $vente = DB::transaction(function () use ($stationId, $produit, $data, $prixUnitaire, $prixTotal, $stationProduit) {
            $vente = Vente::create([
                'station_id' => $stationId,
                'produit_id' => $produit->id,
                'user_id' => auth()->id(),
                'client_id' => $data['client_id'] ?? null,
                'quantite' => $data['quantite'],
                'prix_unitaire' => $prixUnitaire,
                'prix_total' => $prixTotal,
                'date_vente' => now(),
            ]);

            $stationProduit->decrement('stock', $data['quantite']);

            ActivityLog::log('vente_ajoutee', "Vente de {$data['quantite']} L ({$produit->nom}) pour {$prixTotal} FCFA.", $vente);

            // Créer automatiquement une facture si un client est spécifié
            if (!empty($data['client_id'])) {
                $document = Document::create([
                    'type' => Document::TYPE_FACTURE,
                    'numero' => Document::generateNumero(Document::TYPE_FACTURE),
                    'client_id' => $data['client_id'],
                    'user_id' => auth()->id(),
                    'date_document' => now(),
                    'montant_total' => $prixTotal,
                ]);

                $document->lignes()->create([
                    'designation' => $produit->nom,
                    'quantite' => $data['quantite'],
                    'prix_unitaire' => $prixUnitaire,
                    'montant' => $prixTotal,
                ]);
            }

            return $vente;
        });

        if (auth()->user()->isGerant()) {
            NotificationService::notifyAdmins(
                auth()->user()->name . " a enregistré une vente de {$data['quantite']} L ({$produit->nom}) pour {$prixTotal} FCFA",
                'vente',
                route('ventes.show', $vente)
            );
        }

        return redirect()->route('ventes.index')->with('success', 'Vente enregistrée avec succès.');
    }

    public function show(Vente $vente): View
    {
        $vente->load(['station', 'produit', 'user']);

        return view('pompiste.ventes.show', compact('vente'));
    }
}
