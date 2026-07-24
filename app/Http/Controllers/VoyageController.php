<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Citerne;
use App\Models\Depense;
use App\Models\Vente;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/** Contrôleur des voyages citerne — tableau de bord des voyages avec recettes, dépenses et bénéfice net. */
class VoyageController extends Controller
{
    /** Tableau de bord des voyages citerne avec KPIs et liste détaillée. */
    public function index(Request $request): View
    {
        $startDate = $request->input('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->input('end_date', now()->endOfMonth()->format('Y-m-d'));
        $citerneId = $request->input('citerne_id');

        // Récupérer tous les voyages (ventes citerne). On filtre sur la date de départ
        // (avec repli sur date_vente pour les anciens enregistrements).
        $query = Vente::with(['citerne', 'user'])
            ->where('type_vente', 'citerne')
            ->whereBetween(DB::raw('COALESCE(date_depart, date_vente)'), [$startDate, $endDate]);

        if ($citerneId) {
            $query->where('citerne_id', $citerneId);
        }

        $voyages = $query->orderByDesc(DB::raw('COALESCE(date_depart, date_vente)'))->get();

        // Enrichir chaque voyage avec ses dépenses et son bénéfice net calculés
        $voyages->each(function ($voyage) {
            $voyage->total_depenses = (float) $voyage->depensesVoyage()->sum('montant');
            $voyage->benefice_net = (float) $voyage->prix_total - $voyage->total_depenses;
        });

        // KPIs
        $nombreVoyages = $voyages->count();
        $recettesTotales = (float) $voyages->sum('prix_total');
        $depensesTotales = (float) $voyages->sum('total_depenses');
        $beneficeNet = $recettesTotales - $depensesTotales;

        // Citernes pour le filtre
        $citernes = Citerne::with('produit')->orderBy('nom')->get();

        return view('voyages.index', compact(
            'voyages',
            'nombreVoyages',
            'recettesTotales',
            'depensesTotales',
            'beneficeNet',
            'citernes',
            'startDate',
            'endDate',
            'citerneId',
        ));
    }

    /** Formulaire de création d'un voyage citerne. */
    public function create(): View
    {
        $citernes = Citerne::with('produit')->orderBy('nom')->get();

        return view('voyages.create', compact('citernes'));
    }

    /** Enregistre un nouveau voyage citerne : Recette = Capacité × Prix par litre voyage. */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'citerne_id' => 'required|exists:citernes,id',
            'date_depart' => 'required|date',
            'capacite' => 'required|numeric|min:0.01',
            'prix_litre_voyage' => 'required|numeric|min:0',
        ], [], [
            'citerne_id' => 'citerne',
            'date_depart' => 'date de départ',
            'prix_litre_voyage' => 'prix par litre voyage',
        ]);

        $capacite = (float) $validated['capacite'];
        $prixLitre = (float) $validated['prix_litre_voyage'];
        $recette = round($capacite * $prixLitre, 2);

        // La date d'arrivée reste vide à la création (renseignée au retour de la citerne).
        $voyage = Vente::create([
            'citerne_id' => $validated['citerne_id'],
            'user_id' => $request->user()->id,
            'type_vente' => 'citerne',
            'quantite' => $capacite,
            'prix_unitaire' => $prixLitre,
            'prix_total' => $recette,
            'date_depart' => $validated['date_depart'],
            'date_arrivee' => null,
            'date_vente' => $validated['date_depart'],
        ]);

        ActivityLog::log(
            'voyage_cree',
            "Voyage citerne #{$voyage->id} : capacité {$capacite} L × {$prixLitre} FCFA/L = {$recette} FCFA.",
            $voyage,
            ['citerne_id' => $voyage->citerne_id, 'capacite' => $capacite, 'recette' => $recette]
        );

        return redirect()->route('voyages.show', $voyage)->with('success', 'Voyage créé avec succès.');
    }

    /** Détail d'un voyage citerne avec ses dépenses et bénéfice net. */
    public function show(Vente $voyage): View
    {
        if ($voyage->type_vente !== 'citerne') {
            abort(404, 'Ce n\'est pas un voyage citerne.');
        }

        $voyage->load(['citerne', 'user', 'documents']);

        $depenses = $voyage->depensesVoyage()->latest('date_depense')->get();
        $totalDepenses = (float) $depenses->sum('montant');
        // Bénéfice net = Recette − Dépenses (frais)
        $beneficeNet = (float) $voyage->prix_total - $totalDepenses;

        // Repartition des depenses par categorie pour le tableau recapitulatif
        $depensesParCategorie = $depenses
            ->groupBy('category')
            ->map(fn ($group) => [
                'label' => $group->first()->category_label,
                'count' => $group->count(),
                'total' => (float) $group->sum('montant'),
            ])
            ->sortByDesc('total')
            ->values();

        // Log de consultation
        ActivityLog::log('voyage_consulte', "Consultation du voyage #{$voyage->id}.", $voyage);

        // Historique des actions sur ce voyage (vente + dépenses liées)
        $depenseIds = $depenses->pluck('id')->toArray();
        $logs = ActivityLog::where(function ($q) use ($voyage, $depenseIds) {
                $q->where(function ($q2) use ($voyage) {
                    $q2->where('model_type', Vente::class)->where('model_id', $voyage->id);
                })->orWhere(function ($q2) use ($depenseIds) {
                    if (!empty($depenseIds)) {
                        $q2->where('model_type', Depense::class)->whereIn('model_id', $depenseIds);
                    }
                });
            })
            ->with('user')
            ->latest()
            ->get();

        return view('voyages.show', compact(
            'voyage',
            'depenses',
            'totalDepenses',
            'beneficeNet',
            'depensesParCategorie',
            'logs',
        ));
    }

    /** Renseigne la date d'arrivée (retour de la citerne) du voyage. */
    public function markReturn(Request $request, Vente $voyage): RedirectResponse
    {
        if ($voyage->type_vente !== 'citerne') {
            abort(404);
        }

        $debut = $voyage->date_depart ?? $voyage->date_vente;

        $validated = $request->validate([
            'date_arrivee' => 'required|date' . ($debut ? '|after_or_equal:' . $debut->format('Y-m-d') : ''),
        ], [
            'date_arrivee.after_or_equal' => "La date d'arrivée ne peut pas précéder la date de départ.",
        ], [
            'date_arrivee' => "date d'arrivée",
        ]);

        $voyage->update(['date_arrivee' => $validated['date_arrivee']]);

        ActivityLog::log(
            'voyage_retour',
            "Retour de la citerne du voyage #{$voyage->id} le {$voyage->date_arrivee->format('d/m/Y')}.",
            $voyage,
            ['date_arrivee' => $validated['date_arrivee']]
        );

        return redirect()->route('voyages.show', $voyage)->with('success', 'Date d\'arrivée enregistrée.');
    }

    /** Formulaire « Dépenses de voyage » : choisir la citerne, description, montant. */
    public function createDepenseSelect(): View
    {
        $citernes = Citerne::with('produit')->orderBy('nom')->get();

        return view('voyages.depense-select', compact('citernes'));
    }

    /** Enregistre une dépense de voyage liée à une citerne (3 champs uniquement). */
    public function storeDepenseSelect(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'citerne_id' => 'required|exists:citernes,id',
            'description' => 'required|string|max:1000',
            'montant' => 'required|numeric|min:0.01',
        ], [], [
            'citerne_id' => 'citerne',
        ]);

        $depense = Depense::create([
            'citerne_id' => $validated['citerne_id'],
            'description' => $validated['description'],
            'montant' => $validated['montant'],
            'date_depense' => now()->toDateString(),
            'source_argent' => Depense::SOURCE_ADMIN_PDG,
        ]);

        $citerne = Citerne::find($validated['citerne_id']);
        ActivityLog::log(
            'voyage_depense_ajoutee',
            "Dépense de {$validated['montant']} FCFA ajoutée à la citerne {$citerne?->libelle}.",
            $depense,
            ['depense_id' => $depense->id, 'montant' => $validated['montant'], 'citerne_id' => $validated['citerne_id']]
        );

        return redirect()->route('voyages.index')->with('success', 'Dépense de voyage ajoutée.');
    }

    /** Formulaire d'ajout d'une dépense pour un voyage précis (citerne pré-sélectionnée). */
    public function createDepense(Vente $voyage): View
    {
        if ($voyage->type_vente !== 'citerne') {
            abort(404);
        }

        $voyage->load(['citerne']);

        return view('voyages.depenses-create', compact('voyage'));
    }

    /** Enregistre une dépense liée à un voyage citerne (3 champs : citerne implicite, description, montant). */
    public function storeDepense(Request $request, Vente $voyage): RedirectResponse
    {
        if ($voyage->type_vente !== 'citerne') {
            abort(404);
        }

        $validated = $request->validate([
            'description' => 'required|string|max:1000',
            'montant' => 'required|numeric|min:0.01',
        ]);

        $depense = Depense::create([
            'vente_id' => $voyage->id,
            'citerne_id' => $voyage->citerne_id,
            'description' => $validated['description'],
            'montant' => $validated['montant'],
            'date_depense' => now()->toDateString(),
            'source_argent' => Depense::SOURCE_ADMIN_PDG,
        ]);

        ActivityLog::log(
            'voyage_depense_ajoutee',
            "Dépense de {$validated['montant']} FCFA ajoutée au voyage #{$voyage->id} ({$voyage->citerne?->libelle}).",
            $voyage,
            ['depense_id' => $depense->id, 'montant' => $validated['montant']]
        );

        return redirect()->route('voyages.show', $voyage)->with('success', 'Dépense ajoutée au voyage.');
    }
}
