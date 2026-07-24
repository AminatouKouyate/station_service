<?php

namespace App\Http\Controllers\Gerant;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Approvisionnement;
use App\Models\Citerne;
use App\Models\Client;
use App\Models\Document;
use App\Models\Pompe;
use App\Models\Produit;
use App\Services\NotificationService;
use App\Models\Station;
use App\Models\StationProduit;
use App\Models\Vente;
use App\Services\VenteService;
use App\Services\StockService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

/** Contrôleur des ventes (Gérant) — gère la création, modification et suppression des ventes (station + citerne/grossiste). */
class VenteController extends Controller
{
    protected VenteService $venteService;
    protected StockService $stockService;

    public function __construct(VenteService $venteService, StockService $stockService)
    {
        $this->venteService = $venteService;
        $this->stockService = $stockService;
    }

    /** Liste des ventes avec filtres par station et recherche. */
    public function index(Request $request): View
    {
        $user = $request->user();

        if ($user->isPompiste()) {
            $query = Vente::with(['station', 'produit', 'user', 'pompe'])
                ->where('user_id', $user->id)
                ->latest();

            if ($search = $request->input('search')) {
                $query->where(function ($q) use ($search) {
                    $q->whereHas('station', fn ($q2) => $q2->where('nom', 'like', "%{$search}%"))
                        ->orWhereHas('produit', fn ($q2) => $q2->where('nom', 'like', "%{$search}%"));
                });
            }

            $ventes = $query->paginate(15)->withQueryString();

            return view('pompiste.ventes.index', compact('ventes'));
        }

        $query = Vente::with(['station', 'produit', 'user', 'client', 'citerne'])->latest();

        if (!$user->isAdmin() && !$user->isComptable() && $user->station_id) {
            $query->where('station_id', $user->station_id);
        }

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->whereHas('station', fn ($q2) => $q2->where('nom', 'like', "%{$search}%"))
                    ->orWhereHas('produit', fn ($q2) => $q2->where('nom', 'like', "%{$search}%"))
                    ->orWhereHas('user', fn ($q2) => $q2->where('name', 'like', "%{$search}%"))
                    ->orWhereHas('citerne', fn ($q2) => $q2->where('nom', 'like', "%{$search}%"));
            });
        }

        if ($type = $request->input('type_vente')) {
            $query->where('type_vente', $type);
        }

        $nombreVentes = (clone $query)->count();
        $recettesTotales = (clone $query)->sum('prix_total');
        $quantiteTotale = (clone $query)->sum('quantite');
        $beneficeTotal = $user->isAdmin() ? (clone $query)->get()->sum('benefice') : 0;

        $ventes = $query->paginate(15)->withQueryString();

        return view('ventes.index', compact(
            'ventes',
            'nombreVentes',
            'recettesTotales',
            'quantiteTotale',
            'beneficeTotal'
        ));
    }

    /** Formulaire de création de vente (onglets station et citerne). */
    public function create(Request $request): View
    {
        $user = $request->user();

        if ($user->isPompiste()) {
            return $this->createPompiste($request);
        }

        $selectedPump = null;
        $selectedStationId = null;
        $selectedProduitId = null;
        if ($request->filled('pompe_id')) {
            $selectedPump = Pompe::with(['citerne.produit'])->find($request->input('pompe_id'));
            if ($selectedPump) {
                $selectedStationId = $selectedPump->station_id;
                $selectedProduitId = $selectedPump->citerne?->produit_id;
            }
        }

        if (!$user->isAdmin() && !$user->isComptable() && $user->station_id) {
            $stations = Station::where('id', $user->station_id)->get();
        } else {
            $stations = Station::where('is_active', true)->orderBy('nom')->get();
        }

        $produits = Produit::orderBy('nom')->get();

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

        $citernes = Citerne::with('produit')
            ->disponible()
            ->orderBy('nom')
            ->get();

        $clients = Client::orderBy('nom')->get();

        return view('ventes.create', compact('stations', 'produits', 'stockData', 'citernes', 'clients', 'selectedPump', 'selectedStationId', 'selectedProduitId'));
    }

    /** Enregistre une nouvelle vente — vérifie le stock, calcule le prix total et décrémente le stock. */
    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', Vente::class);

        if ($request->user()->isPompiste()) {
            return $this->storePompiste($request);
        }

        $typeVente = $request->input('type_vente', 'pompe');

        if ($typeVente === 'citerne') {
            return $this->storeCiterne($request);
        }

        $data = $request->validate([
            'station_id' => 'required|exists:stations,id',
            'produit_id' => 'required|exists:produits,id',
            'quantite' => 'required|numeric|min:0.01',
            'client_id' => 'nullable|exists:clients,id',
            'pompe_id' => 'nullable|exists:pompes,id',
        ]);

        $user = $request->user();

        if (!$user->isAdmin() && !$user->isComptable() && $user->station_id) {
            $data['station_id'] = $user->station_id;
        }

        if (!$this->stockService->isSufficientStock($data['station_id'], $data['produit_id'], $data['quantite'])) {
            $availableStock = $this->stockService->getStockStation($data['station_id'], $data['produit_id']);

            return back()->withInput()->withErrors([
                'quantite' => "Quantité supérieure au stock de la station ({$availableStock} L disponibles).",
            ]);
        }

        try {
            $produit = Produit::findOrFail($data['produit_id']);
            $data['type_vente'] = 'pompe';
            $data['date_vente'] = today();
            $data['prix_unitaire'] = $produit->prix_vente;

            $vente = $this->venteService->create($data, $user);

            // Auto-generate facture
            $prixTotal = round($data['quantite'] * $data['prix_unitaire'], 2);
            $documentPayload = [
                'type' => Document::TYPE_FACTURE,
                'numero' => Document::generateNumero(Document::TYPE_FACTURE),
                'client_id' => $data['client_id'] ?? null,
                'user_id' => $user->id,
                'date_document' => now(),
                'montant_total' => $prixTotal,
                'montant_paye' => $prixTotal,
            ];

            if (Schema::hasColumn('documents', 'vente_id')) {
                $documentPayload['vente_id'] = $vente->id;
            }

            $document = Document::create($documentPayload);

            $document->lignes()->create([
                'designation' => $produit->nom,
                'quantite' => $data['quantite'],
                'prix_unitaire' => $data['prix_unitaire'],
                'montant' => $prixTotal,
            ]);

            return redirect()->route('ventes.show', $vente)->with('success', 'Vente enregistrée avec succès.');
        } catch (\Exception $e) {
            return back()->withInput()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /** Vente depuis citerne — prix de vente saisi, option citerne entière (admin/gérant). */
    private function storeCiterne(Request $request): RedirectResponse
    {
        $user = $request->user();
        $venteEntiere = $request->boolean('vente_entiere');

        if ($venteEntiere && !$user->can('sell_entire_citerne')) {
            abort(403, 'Seuls l\'administrateur et le gérant peuvent vendre une citerne entière.');
        }

        $transfertStation = $request->boolean('transfert_station');

        $data = $request->validate([
            'citerne_id' => 'required|exists:citernes,id',
            'client_id' => 'required|exists:clients,id',
            'quantite' => $venteEntiere ? 'nullable|numeric|min:0.01' : 'required|numeric|min:0.01',
            'prix_unitaire' => 'required|numeric|min:0',
            'station_id' => $transfertStation ? 'required|exists:stations,id' : 'nullable|exists:stations,id',
            'vente_entiere' => 'nullable|boolean',
            'transfert_station' => 'nullable|boolean',
        ]);

        $citerne = Citerne::with('produit')->findOrFail($data['citerne_id']);

        if (!$citerne->produit) {
            return back()->withInput()->withErrors(['citerne_id' => 'Cette citerne est vide ou sans produit.']);
        }

        $quantite = $venteEntiere ? (float) $citerne->stock_actuel : (float) $data['quantite'];

        if ($quantite <= 0) {
            return back()->withInput()->withErrors(['quantite' => 'La citerne n\'a pas de stock à vendre.']);
        }

        if ($quantite > $citerne->stock_actuel) {
            return back()->withInput()->withErrors([
                'quantite' => "Quantité supérieure au stock de la citerne ({$citerne->stock_actuel} L disponibles).",
            ]);
        }

        if ($transfertStation && !$user->isAdmin() && !$user->isComptable() && $user->station_id) {
            $data['station_id'] = $user->station_id;
        }

        try {
            $vente = $this->venteService->create([
                'station_id' => $transfertStation ? ($data['station_id'] ?? null) : null,
                'citerne_id' => $citerne->id,
                'produit_id' => $citerne->produit_id,
                'client_id' => $data['client_id'],
                'type_vente' => 'citerne',
                'quantite' => $quantite,
                'prix_unitaire' => $data['prix_unitaire'],
                'date_vente' => today(),
                'transfert_station' => $transfertStation,
            ], $user);

            $prixTotal = round($quantite * $data['prix_unitaire'], 2);

            $documentPayload = [
                'type' => Document::TYPE_FACTURE,
                'numero' => Document::generateNumero(Document::TYPE_FACTURE),
                'client_id' => $data['client_id'] ?? null,
                'user_id' => $user->id,
                'date_document' => now(),
                'montant_total' => $prixTotal,
                'montant_paye' => $prixTotal,
            ];

            // Compatibilité schéma : certains environnements peuvent ne pas avoir documents.vente_id
            if (Schema::hasColumn('documents', 'vente_id')) {
                $documentPayload['vente_id'] = $vente->id;
            }

            $document = Document::create($documentPayload);

            $document->lignes()->create([
                'designation' => $citerne->produit->nom.' (citerne '.$citerne->libelle.')',
                'quantite' => $quantite,
                'prix_unitaire' => $data['prix_unitaire'],
                'montant' => $prixTotal,
            ]);

            ActivityLog::log(
                'voyage_cree',
                "Voyage citerne #{$vente->id} : {$quantite} L de {$citerne->produit->nom} ({$citerne->libelle}) — {$prixTotal} FCFA.",
                $vente,
                ['citerne_id' => $citerne->id, 'quantite' => $quantite, 'prix_total' => $prixTotal]
            );

            $message = $venteEntiere
                ? 'Vente de la citerne entière au client enregistrée avec succès.'
                : 'Vente au client depuis la citerne enregistrée avec succès.';

            return redirect()->route('ventes.show', $vente)->with('success', $message);
        } catch (\Exception $e) {
            return back()->withInput()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /** Affiche le détail d'une vente. */
    public function show(Vente $vente): View
    {
        if (auth()->user()->isPompiste()) {
            $vente->load(['station', 'produit', 'user']);

            return view('pompiste.ventes.show', compact('vente'));
        }

        $vente->load(['station', 'produit', 'user', 'client', 'citerne']);

        return view('ventes.show', compact('vente'));
    }

    private function createPompiste(Request $request): View
    {
        $user = $request->user();
        $stations = $user->station_id
            ? Station::where('id', $user->station_id)->get()
            : Station::where('is_active', true)->orderBy('nom')->get();

        $produits = Produit::orderBy('nom')->get();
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

    private function storePompiste(Request $request): RedirectResponse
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

        if (!$this->stockService->isSufficientStock($stationId, $produit->id, $data['quantite'])) {
            $availableStock = $this->stockService->getStockStation($stationId, $produit->id);
            return back()->withInput()->withErrors([
                'quantite' => "Quantité supérieure au stock de la station ({$availableStock} L disponibles).",
            ]);
        }

        try {
            $vente = DB::transaction(function () use ($stationId, $produit, $data, $user) {
                $prixUnitaire = $produit->prix_vente;

                $vente = $this->venteService->create([
                    'station_id' => $stationId,
                    'produit_id' => $produit->id,
                    'client_id' => $data['client_id'] ?? null,
                    'type_vente' => 'pompe',
                    'quantite' => $data['quantite'],
                    'prix_unitaire' => $prixUnitaire,
                    'date_vente' => today(),
                ], $user);

                // Auto-generate facture for every sale
                $prixTotal = round($data['quantite'] * $prixUnitaire, 2);
                $documentPayload = [
                    'type' => Document::TYPE_FACTURE,
                    'numero' => Document::generateNumero(Document::TYPE_FACTURE),
                    'client_id' => $data['client_id'] ?? null,
                    'user_id' => $user->id,
                    'date_document' => now(),
                    'montant_total' => $prixTotal,
                    'montant_paye' => $prixTotal,
                ];

                if (Schema::hasColumn('documents', 'vente_id')) {
                    $documentPayload['vente_id'] = $vente->id;
                }

                $document = Document::create($documentPayload);

                $document->lignes()->create([
                    'designation' => $produit->nom,
                    'quantite' => $data['quantite'],
                    'prix_unitaire' => $prixUnitaire,
                    'montant' => $prixTotal,
                ]);

                return $vente;
            });

            if ($user->isGerant()) {
                NotificationService::notifyAdmins(
                    "{$user->name} a enregistré une vente de {$data['quantite']} L ({$produit->nom}) pour " . number_format($vente->prix_total, 0, ',', ' ') . " FCFA",
                    'vente',
                    route('ventes.show', $vente)
                );
            }

            return redirect()->route('ventes.show', $vente)->with('success', 'Vente enregistrée avec succès.');
        } catch (\Exception $e) {
            return back()->withInput()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /** Formulaire de modification — interdit aux pompistes. */
    public function edit(Vente $vente): View
    {
        $user = auth()->user();
        if ($user->isPompiste()) {
            abort(403, 'Accès non autorisé.');
        }

        if (!$user->isAdmin() && !$user->isComptable() && $user->station_id) {
            $stations = Station::where('id', $user->station_id)->get();
        } else {
            $stations = Station::where('is_active', true)->orderBy('nom')->get();
        }

        $produits = Produit::orderBy('nom')->get();
        $vente->load(['station', 'produit']);

        return view('ventes.edit', compact('vente', 'stations', 'produits'));
    }

    /** Met à jour une vente — restaure l'ancien stock puis déduit le nouveau. */
    public function update(Request $request, Vente $vente): RedirectResponse
    {
        $data = $request->validate([
            'station_id' => 'required|exists:stations,id',
            'produit_id' => 'required|exists:produits,id',
            'quantite' => 'required|numeric|min:0.01',
        ]);

        $produit = Produit::findOrFail($data['produit_id']);
        $prixUnitaire = $produit->prix_vente;
        $prixTotal = round($data['quantite'] * $prixUnitaire, 2);

        DB::transaction(function () use ($vente, $data, $prixUnitaire, $prixTotal) {
            if ($vente->station_id && $vente->produit_id) {
                $oldSp = StationProduit::where('station_id', $vente->station_id)
                    ->where('produit_id', $vente->produit_id)->first();
                if ($oldSp) {
                    $oldSp->increment('stock', $vente->quantite);
                }
            }

            $newSp = StationProduit::firstOrCreate(
                ['station_id' => $data['station_id'], 'produit_id' => $data['produit_id']],
                ['stock' => 0]
            );
            if ($data['quantite'] > $newSp->stock) {
                throw new \RuntimeException("Stock insuffisant ({$newSp->stock} L disponibles).");
            }
            $newSp->decrement('stock', $data['quantite']);

            $updateData = [
                'station_id' => $data['station_id'],
                'produit_id' => $data['produit_id'],
                'quantite' => $data['quantite'],
                'prix_unitaire' => $prixUnitaire,
                'prix_total' => $prixTotal,
            ];

            // Recalcul à partir du prix d'approvisionnement de la station.
            $prixApprovisionnement = Approvisionnement::dernierPrixStation(
                (int) $data['station_id'],
                (int) $data['produit_id'],
                $vente->date_vente
            );
            if ($prixApprovisionnement === null) {
                throw new \RuntimeException(
                    "Aucun prix d'approvisionnement validé n'existe pour ce produit dans la station."
                );
            }

            $coutAchat = $data['quantite'] * $prixApprovisionnement;
            if (Schema::hasColumn('ventes', 'cout_achat')) {
                $updateData['cout_achat'] = $coutAchat;
            }
            if (Schema::hasColumn('ventes', 'benefice')) {
                $updateData['benefice'] = $prixTotal - $coutAchat;
            }

            $vente->update($updateData);

            ActivityLog::log('vente_modifiee', "Vente #{$vente->id} modifiée.", $vente);
        });

        return redirect()->route('ventes.index')->with('success', 'Vente mise à jour avec succès.');
    }

    /** Supprime une vente — restaure le stock (station ou citerne selon le type). */
    public function destroy(Vente $vente): RedirectResponse
    {
        $user = auth()->user();
        if ($user->isPompiste()) {
            abort(403, 'Accès non autorisé.');
        }

        DB::transaction(function () use ($vente) {
            if ($vente->type_vente === 'citerne') {
                if ($vente->citerne_id) {
                    $citerne = Citerne::find($vente->citerne_id);
                    if ($citerne) {
                        $citerne->increment('stock_actuel', $vente->quantite);
                        if (!$citerne->produit_id && $vente->produit_id) {
                            $citerne->update(['produit_id' => $vente->produit_id]);
                        }
                    }
                }
                if ($vente->station_id && $vente->produit_id) {
                    $stationProduit = StationProduit::where('station_id', $vente->station_id)
                        ->where('produit_id', $vente->produit_id)->first();
                    if ($stationProduit) {
                        $stationProduit->decrement('stock', $vente->quantite);
                    }
                }
            } else {
                if ($vente->station_id && $vente->produit_id) {
                    $stationProduit = StationProduit::where('station_id', $vente->station_id)
                        ->where('produit_id', $vente->produit_id)->first();
                    if ($stationProduit) {
                        $stationProduit->increment('stock', $vente->quantite);
                    }
                }
            }

            ActivityLog::log('vente_supprimee', "Vente #{$vente->id} supprimée.", $vente);
            $vente->delete();
        });

        return redirect()->route('ventes.index')->with('success', 'Vente supprimée avec succès.');
    }

    /** Affiche la facture (document) associée à une vente. Génère la facture si elle n'existe pas. */
    public function printFacture(Vente $vente): View
    {
        $this->authorize('view', $vente);

        $document = null;
        if (Schema::hasColumn('documents', 'vente_id')) {
            $document = $vente->documents()
                ->where('type', Document::TYPE_FACTURE)
                ->first();
        }

        // Générer la facture à la volée si inexistante
        if (!$document) {
            $vente->load(['produit', 'citerne']);

            $documentPayload = [
                'type' => Document::TYPE_FACTURE,
                'numero' => Document::generateNumero(Document::TYPE_FACTURE),
                'client_id' => $vente->client_id,
                'user_id' => $vente->user_id,
                'date_document' => $vente->date_vente ?? $vente->created_at,
                'montant_total' => $vente->prix_total,
                'montant_paye' => $vente->prix_total,
            ];

            if (Schema::hasColumn('documents', 'vente_id')) {
                $documentPayload['vente_id'] = $vente->id;
            }

            $document = Document::create($documentPayload);

            $designation = $vente->produit?->nom ?? 'Voyage citerne';
            if ($vente->isVenteCiterne() && $vente->citerne) {
                $designation .= ' (citerne ' . $vente->citerne->libelle . ')';
            }

            $document->lignes()->create([
                'designation' => $designation,
                'quantite' => $vente->quantite,
                'prix_unitaire' => $vente->prix_unitaire,
                'montant' => $vente->prix_total,
            ]);
        }

        $document->load(['client', 'user', 'lignes']);

        ActivityLog::log('voyage_facture', "Facture {$document->numero} générée pour le voyage #{$vente->id}.", $vente);

        return view('documents.facture-print', compact('document'));
    }
}
