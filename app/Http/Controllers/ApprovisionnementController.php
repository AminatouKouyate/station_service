<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Approvisionnement;
use App\Models\Citerne;
use App\Models\Document;
use App\Models\Fournisseur;
use App\Models\Produit;
use App\Models\Station;
use App\Models\StationProduit;
use App\Services\ApprovisionnementService;
use App\Services\NotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/** Contrôleur des approvisionnements — gère le cycle de vie complet : demande (gérant) → validation/rejet (admin/comptable). */
class ApprovisionnementController extends Controller
{
    /**
     * Service métier pour les approvisionnements.
     * Centralise la logique : création, validation, rejet, gestion stocks.
     */
    protected ApprovisionnementService $service;

    public function __construct(ApprovisionnementService $service)
    {
        $this->service = $service;
    }

    /** Liste des approvisionnements avec filtres (recherche, statut) et restriction par station. */
    public function index(Request $request): View
    {
        $user = $request->user();
        $query = Approvisionnement::with(['station', 'fournisseur', 'citerne.produit', 'produit']);

        if (!$user->isAdmin() && !$user->isComptable() && $user->station_id) {
            $query->where(function ($q) use ($user) {
                $q->where('station_id', $user->station_id)
                    ->orWhere(function ($q2) {
                        $q2->whereNull('station_id')->whereNotNull('citerne_id');
                    });
            });
        }

        // Gérant ne voit pas les prix
        if ($user->isGerant()) {
            $query->where('statut', '!=', 'rejete');
        }

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->whereHas('fournisseur', function ($q2) use ($search) {
                    $q2->where('nom', 'like', "%{$search}%");
                })
                ->orWhereHas('produit', function ($q2) use ($search) {
                    $q2->where('nom', 'like', "%{$search}%");
                });
            });
        }

        // KPIs calculÃ©s sur la base filtrÃ©e (accÃ¨s + recherche), avant le filtre de statut
        $kpiBase = clone $query;
        $nombreAppro = (clone $kpiBase)->count();
        $enAttente = (clone $kpiBase)->where('statut', 'en_attente')->count();
        $quantiteTotale = (float) (clone $kpiBase)->sum('quantite');
        $montantTotal = (float) (clone $kpiBase)->where('statut', 'valide')->sum('prix_total');

        if ($statut = $request->input('statut')) {
            $query->where('statut', $statut);
        }

        $approvisionnements = $query->latest()->paginate(10)->withQueryString();

        return view('approvisionnements.index', compact(
            'approvisionnements',
            'nombreAppro',
            'enAttente',
            'quantiteTotale',
            'montantTotal',
        ));
    }

    /** Formulaire de création depuis une citerne (même flux que la création standard). */
    public function createForCiterne(Request $request, Citerne $citerne): View
    {
        $user = $request->user();
        // Interdit au comptable et gérant : ils ne doivent pas approvisionner une citerne
        if ($user && ($user->isComptable() || $user->isGerant())) {
            abort(403, 'Accès refusé.');
        }

        // Mark the form as originating from a citerne (transfer intent)
        $request->merge(['citerne_id' => $citerne->id, 'from_citerne' => true]);

        return $this->create($request);
    }

    /** Formulaire de création — gérant crée une demande, admin/comptable crée et valide directement. */
    public function create(Request $request): View
    {
        $user = auth()->user();

        $selectedCiterneId = $request->query('citerne_id') ?? $request->route('citerne')?->id;

        // Interdit au comptable : aucun flux de formulaire “approvisionnement de citerne”
        if ($user && ($user->isComptable() || $user->isGerant()) && $selectedCiterneId) {
            abort(403, 'Accès refusé.');
        }

        $selectedCiterne = $selectedCiterneId
            ? Citerne::with('produit')->find($selectedCiterneId)
            : null;

        $selectedStationId = $request->query('station_id');
        $selectedStation = $selectedStationId
            ? Station::find($selectedStationId)
            : null;

        if (!$user->isAdmin() && !$user->isComptable() && $user->station_id) {
            $selectedStationId = $selectedStationId ?? $user->station_id;
            $stations = Station::where('id', $user->station_id)->get();
        } else {
            $stations = Station::where('is_active', true)->orderBy('nom')->get();
        }

        $fournisseurs = Fournisseur::orderBy('nom')->get();
        $produits = Produit::orderBy('nom')->get();

        // Admin/Comptable/Gérant peut aussi voir les citernes
        $citernes = collect();
        if ($user->isAdmin() || $user->isComptable() || $user->isGerant()) {
            $citernes = Citerne::with('produit')->orderBy('nom')->get();
        }

        if ($selectedCiterne && ($user->isAdmin() || $user->isComptable())) {
            $cancelUrl = route('citernes.show', $selectedCiterne);
        } elseif ($selectedStation) {
            $cancelUrl = route('stations.show', $selectedStation);
        } elseif ($selectedCiterne && $user->isGerant()) {
            $cancelUrl = route('approvisionnements.index');
        } else {
            $cancelUrl = route('approvisionnements.index');
        }

        $approvisionnementCiterne = (bool) $selectedCiterne;

        return view('approvisionnements.create', compact(
            'stations',
            'fournisseurs',
            'produits',
            'citernes',
            'selectedCiterne',
            'selectedStationId',
            'approvisionnementCiterne',
            'cancelUrl'
        ));
    }

    /** Enregistre un nouvel approvisionnement. Admin/Comptable : validation immédiate avec mise à jour du stock. Gérant : demande en attente. */
    public function store(Request $request): RedirectResponse
    {
        // Vérification : seuls admin, comptable, gérant peuvent créer
        $this->authorize('create', Approvisionnement::class);

        $user = $request->user();
        $canValidate = $user->isAdmin() || $user->isComptable() || $user->isGerant();

        // Cas "approvisionnement de citerne" : seule la citerne est renseignée.
        // Si une station est aussi fournie, c'est un approvisionnement de station avec citerne optionnelle.
        $isApproCiterne = (!$request->filled('station_id') && $request->filled('citerne_id'));

        // Interdit au comptable et gérant : ils ne doivent pas approvisionner une citerne
        if ($user && ($user->isComptable() || $user->isGerant()) && $isApproCiterne) {
            abort(403, 'Accès refusé.');
        }

        $rules = [
            'produit_id' => 'required|exists:produits,id',
            'quantite' => 'required|numeric|min:0.01',
            'date_approvisionnement' => 'required|date',
            'fournisseur_id' => 'nullable|exists:fournisseurs,id',
            'from_citerne' => 'nullable|boolean',
        ];

        if ($isApproCiterne) {
            $rules['citerne_id'] = 'required|exists:citernes,id';
            $rules['station_id'] = 'nullable|prohibited';
        } else {
            $rules['station_id'] = 'required|exists:stations,id';
            $rules['citerne_id'] = 'nullable|exists:citernes,id';
        }

        // Seul l'admin saisit le prix manuellement
        if ($user->isAdmin()) {
            $rules['prix_unitaire'] = 'nullable|numeric|min:0';
        }

        $validated = $request->validate($rules);

        if ($isApproCiterne) {
            $validated['station_id'] = null;
        } elseif ($user->isGerant() && $user->station_id) {
            $validated['station_id'] = $user->station_id;
        }

        // Un transfert citerne → station conserve le coût d'approvisionnement
        // de la citerne. Les autres demandes sans prix restent en attente de l'admin.
        if (!$user->isAdmin()) {
            $citerne = !empty($validated['citerne_id']) && !empty($validated['from_citerne'])
                ? Citerne::find($validated['citerne_id'])
                : null;
            $validated['prix_unitaire'] = $citerne?->prix_achat_unitaire;
        }

        // Déterminer le statut : validé si prix disponible, sinon en attente
        // Ne pas utiliser !empty() car un prix peut valoir 0 (test/edge-case)
        $hasPrix = array_key_exists('prix_unitaire', $validated) && $validated['prix_unitaire'] !== null;
        $validated['statut'] = ($canValidate && $hasPrix)
            ? Approvisionnement::STATUT_VALIDE
            : Approvisionnement::STATUT_EN_ATTENTE;

        try {
            $appro = $this->service->create($validated, $user);
            ActivityLog::log('approvisionnement_cree', "Approvisionnement #{$appro->id} : {$validated['quantite']} L créé.", $appro);

            $message = ($canValidate && $hasPrix)
                ? 'Approvisionnement créé et validé.'
                : 'Demande d\'approvisionnement envoyée. En attente de validation.';

            // Notifier les admins si c'est une demande en attente
            if (!$canValidate || !$hasPrix) {
                NotificationService::notifyAdmins(
                    "{$user->name} a créé une demande d'approvisionnement de {$validated['quantite']} L",
                    'approvisionnement',
                    route('approvisionnements.show', $appro)
                );
            }

            $citerneId = $validated['citerne_id'] ?? $request->input('from_citerne');
            if ($citerneId && ($user->isAdmin() || $user->isComptable())) {
                return redirect()->route('citernes.show', $citerneId)->with('success', $message);
            }

            if (!empty($validated['station_id'])) {
                return redirect()->route('stations.show', $validated['station_id'])->with('success', $message);
            }

            return redirect()->route('approvisionnements.index')->with('success', $message);
        } catch (\Exception $e) {
            return back()->withInput()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /** Affiche les détails d'un approvisionnement. */
    public function show(Approvisionnement $approvisionnement): View
    {
        $this->authorizeStation($approvisionnement->station_id);

        $approvisionnement->load(['station', 'fournisseur', 'citerne.produit', 'produit']);

        return view('approvisionnements.show', compact('approvisionnement'));
    }

    /** Formulaire de validation — permet à l'admin/comptable de définir le prix et valider. */
    public function showValider(Approvisionnement $approvisionnement): View
    {
        $approvisionnement->load(['station', 'fournisseur', 'produit', 'citerne.produit']);
        $citernes = Citerne::with('produit')->orderBy('nom')->get();

        return view('approvisionnements.valider', compact('approvisionnement', 'citernes'));
    }

    /** Valide un approvisionnement en attente : définit le prix, met à jour le stock, crée un bon de réception. */
    public function valider(Request $request, Approvisionnement $approvisionnement): RedirectResponse
    {
        // Vérification d'autorisation
        $this->authorize('validate', $approvisionnement);

        // Interdit au comptable et gérant : validation d'un approvisionnement de citerne
        $user = $request->user();
        if ($user && ($user->isComptable() || $user->isGerant()) && $approvisionnement->citerne_id && !$approvisionnement->station_id) {
            abort(403, 'Accès refusé.');
        }

        if (!$approvisionnement->isEnAttente()) {
            return redirect()->route('approvisionnements.index')
                ->with('error', 'Cet approvisionnement a déjà été traité.');
        }

        $user = $request->user();

        // L'admin saisit le prix. Pour un transfert, les autres rôles peuvent
        // reprendre le coût déjà enregistré sur la citerne source.
        if ($user->isAdmin()) {
            $validated = $request->validate([
                'prix_unitaire' => 'required|numeric|min:0',
                'citerne_id' => 'nullable|exists:citernes,id',
            ]);
        } else {
            $validated = $request->validate([
                'citerne_id' => 'nullable|exists:citernes,id',
            ]);
            $validated['prix_unitaire'] = $approvisionnement->prix_unitaire
                ?? $approvisionnement->citerne?->prix_achat_unitaire;

            if ($validated['prix_unitaire'] === null) {
                return back()->withErrors([
                    'prix_unitaire' => "Le prix d'approvisionnement doit être renseigné par un administrateur.",
                ]);
            }
        }

        $validated['prix_total'] = $approvisionnement->quantite * $validated['prix_unitaire'];
        $approvisionnement->update($validated);
        $approvisionnement->refresh();

        try {
            $this->service->validate($approvisionnement, $request->user());
            ActivityLog::log('approvisionnement_valide', "Approvisionnement #{$approvisionnement->id} validé ({$approvisionnement->quantite} L).", $approvisionnement);

            return redirect()->route('approvisionnements.index')
                ->with('success', 'Approvisionnement validé et stock mis à jour.');
        } catch (\Exception $e) {
            return back()->withInput()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /** Rejette un approvisionnement en attente. */
    public function rejeter(Approvisionnement $approvisionnement): RedirectResponse
    {
        // Vérification d'autorisation
        $this->authorize('reject', $approvisionnement);

        // Interdit au comptable et gérant : rejet d'un approvisionnement de citerne
        $user = auth()->user();
        if ($user && ($user->isComptable() || $user->isGerant()) && $approvisionnement->citerne_id && !$approvisionnement->station_id) {
            abort(403, 'Accès refusé.');
        }

        if (!$approvisionnement->isEnAttente()) {
            return redirect()->route('approvisionnements.index')
                ->with('error', 'Cet approvisionnement a déjà été traité.');
        }

        try {
            $this->service->reject($approvisionnement, 'Rejeté par ' . auth()->user()->name, auth()->user());
            ActivityLog::log('approvisionnement_rejete', "Approvisionnement #{$approvisionnement->id} rejeté.", $approvisionnement);

            return redirect()->route('approvisionnements.index')
                ->with('success', 'Approvisionnement rejeté.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /** Formulaire de modification d'un approvisionnement. */
    public function edit(Approvisionnement $approvisionnement): View
    {
        $this->authorizeStation($approvisionnement->station_id);

        $user = auth()->user();

        $stations = Station::where('is_active', true)->orderBy('nom')->get();
        $citernes = Citerne::with('produit')->orderBy('nom')->get();
        $fournisseurs = Fournisseur::orderBy('nom')->get();
        $produits = Produit::orderBy('nom')->get();

        return view('approvisionnements.edit', compact('approvisionnement', 'stations', 'fournisseurs', 'citernes', 'produits'));
    }

    /** Met à jour un approvisionnement existant et ajuste les stocks si nécessaire. */
    public function update(Request $request, Approvisionnement $approvisionnement): RedirectResponse
    {
        $this->authorizeStation($approvisionnement->station_id);

        $user = $request->user();

        // Interdit au comptable et gérant : modifier un approvisionnement de citerne
        if ($user && ($user->isComptable() || $user->isGerant()) && $approvisionnement->citerne_id && !$approvisionnement->station_id) {
            abort(403, 'Accès refusé.');
        }

        $rules = [
            'station_id' => 'required|exists:stations,id',
            'fournisseur_id' => 'nullable|exists:fournisseurs,id',
            'citerne_id' => 'nullable|exists:citernes,id',
            'produit_id' => 'required|exists:produits,id',
            'quantite' => 'required|numeric|min:0.01',
            'date_approvisionnement' => 'required|date',
        ];

        // Seul l'admin saisit le prix manuellement
        if ($user->isAdmin()) {
            $rules['prix_unitaire'] = 'required|numeric|min:0';
        }

        $request->validate($rules);

        // Les rôles qui ne voient pas le prix conservent le coût déjà enregistré.
        $prixUnitaire = $user->isAdmin()
            ? $request->prix_unitaire
            : $approvisionnement->prix_unitaire;

        $oldQuantite = $approvisionnement->quantite;
        $oldProduitId = $approvisionnement->produit_id;
        $oldStationId = $approvisionnement->station_id;
        $oldCiterneId = $approvisionnement->citerne_id;

        $stationId = $request->station_id;

        DB::transaction(function () use ($request, $approvisionnement, $oldQuantite, $oldProduitId, $oldStationId, $oldCiterneId, $stationId, $prixUnitaire) {
            // Ajuster le stock uniquement si déjà validé
            if ($approvisionnement->isValide()) {
                // ----- Annuler l'ancien impact -----
                // Station-produit : retirer la quantité précédente
                $oldStationProduit = StationProduit::where('station_id', $oldStationId)
                    ->where('produit_id', $oldProduitId)->first();
                if ($oldStationProduit) {
                    $oldStationProduit->decrement('stock', $oldQuantite);
                }

                // Citerne : remettre ou retirer selon le type d'approvisionnement initial
                if ($oldCiterneId) {
                    if ($oldStationId) {
                        // L'ancien approvisionnement était un transfert citerne -> station :
                        // lors de la validation initiale, la citerne avait été décrémentée,
                        // donc pour annuler on doit l'incrémenter.
                        Citerne::where('id', $oldCiterneId)->increment('stock_actuel', $oldQuantite);
                    } else {
                        // L'ancien approvisionnement remplissait la citerne :
                        // la validation a incrémenté la citerne, donc annuler = décrémenter.
                        Citerne::where('id', $oldCiterneId)->decrement('stock_actuel', $oldQuantite);
                    }
                }

                // Produit global : annuler l'impact précédent
                if ($oldProduitId) {
                    $oldProduit = Produit::find($oldProduitId);
                    if ($oldProduit) {
                        // Si l'ancien approvisionnement était un transfert (citerne->station),
                        // le stock global n'avait pas été modifié par le transfert, sinon il avait été incrémenté.
                        if (!($oldStationId && $oldCiterneId)) {
                            $oldProduit->decrement('stock', $oldQuantite);
                        }
                    }
                }

                // ----- Appliquer le nouvel impact -----
                $newStationProduit = StationProduit::firstOrCreate(
                    ['station_id' => $stationId, 'produit_id' => $request->produit_id],
                    ['stock' => 0]
                );
                $newStationProduit->increment('stock', $request->quantite);

                if ($request->citerne_id) {
                    if ($stationId) {
                        // Transfert depuis la citerne vers la station : décrémenter la citerne
                        Citerne::where('id', $request->citerne_id)->decrement('stock_actuel', $request->quantite);
                    } else {
                        // Remplissage de la citerne : incrémenter
                        Citerne::where('id', $request->citerne_id)->increment('stock_actuel', $request->quantite);
                    }
                }

                // Produit global : appliquer le nouvel impact
                $newProduit = Produit::find($request->produit_id);
                if ($newProduit) {
                    if (!($stationId && $request->citerne_id)) {
                        $newProduit->increment('stock', $request->quantite);
                    }
                }
            }

            $approvisionnement->update([
                'station_id' => $stationId,
                'fournisseur_id' => $request->fournisseur_id,
                'citerne_id' => $request->citerne_id,
                'produit_id' => $request->produit_id,
                'quantite' => $request->quantite,
                'prix_unitaire' => $prixUnitaire,
                'prix_total' => $prixUnitaire !== null ? $request->quantite * $prixUnitaire : null,
                'date_approvisionnement' => $request->date_approvisionnement,
            ]);

            ActivityLog::log('approvisionnement_modifie', "Approvisionnement #{$approvisionnement->id} modifié.", $approvisionnement);
        });

        return redirect()->route('approvisionnements.index')->with('success', 'Approvisionnement mis à jour avec succès.');
    }

    /** Supprime un approvisionnement et annule les mouvements de stock associés. */
    public function destroy(Approvisionnement $approvisionnement): RedirectResponse
    {
        $this->authorizeStation($approvisionnement->station_id);

        DB::transaction(function () use ($approvisionnement) {
            if ($approvisionnement->isValide()) {
                // Annuler le stock
                $stationProduit = StationProduit::where('station_id', $approvisionnement->station_id)
                    ->where('produit_id', $approvisionnement->produit_id)->first();
                if ($stationProduit) {
                    $stationProduit->decrement('stock', $approvisionnement->quantite);
                }

                if ($approvisionnement->citerne_id) {
                    Citerne::where('id', $approvisionnement->citerne_id)->decrement('stock_actuel', $approvisionnement->quantite);
                }
            }

            ActivityLog::log('approvisionnement_supprime', "Approvisionnement #{$approvisionnement->id} supprimé.", $approvisionnement);

            $approvisionnement->delete();
        });

        return redirect()->route('approvisionnements.index')->with('success', 'Approvisionnement supprimé et stock ajusté.');
    }

    /** Vérifie que l'utilisateur a accès à la station concernée. */
    private function authorizeStation(?int $stationId): void
    {
        if ($stationId === null) {
            return;
        }

        $user = auth()->user();
        if (!$user->isAdmin() && !$user->isComptable() && $user->station_id && $user->station_id !== $stationId) {
            abort(403, 'Accès non autorisé.');
        }
    }
}
