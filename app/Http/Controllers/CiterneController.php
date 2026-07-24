<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Approvisionnement;
use App\Models\Citerne;
use App\Models\Depense;
use App\Models\Produit;
use App\Models\Vente;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/** Contrôleur des citernes — CRUD des citernes de stockage de carburant (indépendantes des stations). */
class CiterneController extends Controller
{
    public function index(Request $request): View
    {
        $query = Citerne::with(['produit']);

        if ($request->boolean('disponible')) {
            $query->disponible();
        }

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('nom', 'like', "%{$search}%")
                    ->orWhere('plaque_avant', 'like', "%{$search}%")
                    ->orWhere('plaque_arriere', 'like', "%{$search}%")
                    ->orWhereHas('produit', fn ($q2) => $q2->where('nom', 'like', "%{$search}%"));
            });
        }

        // KPIs calculés sur l'ensemble filtré (avant pagination)
        $statsCiternes = (clone $query)->get();
        $nombreCiternes = $statsCiternes->count();
        $capaciteTotale = $statsCiternes->sum('capacite_max');
        $stockTotal = $statsCiternes->sum('stock_actuel');
        $valeurStock = $statsCiternes->sum(fn ($c) => $c->stock_actuel * ($c->prix_achat_unitaire ?? 0));
        $tauxRemplissage = $capaciteTotale > 0 ? round($stockTotal / $capaciteTotale * 100) : 0;

        $citernes = $query->orderBy('nom')->paginate(10)->withQueryString();

        return view('citernes.index', compact(
            'citernes',
            'nombreCiternes',
            'capaciteTotale',
            'stockTotal',
            'valeurStock',
            'tauxRemplissage'
        ));
    }

    public function create(): View
    {
        $produits = Produit::orderBy('nom')->get();

        return view('citernes.create', compact('produits'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nom' => 'required|string|max:255',
            'plaque_avant' => 'nullable|string|max:100',
            'plaque_arriere' => 'nullable|string|max:100',
            'produit_id' => 'nullable|exists:produits,id',
            'capacite_max' => 'required|numeric|min:0.01',
            'stock_actuel' => 'required|numeric|min:0|lte:capacite_max',
        ], [
            'stock_actuel.lte' => 'Le stock actuel ne peut pas dépasser la capacité maximale.',
        ]);

        $citerne = Citerne::create($data);
        ActivityLog::log('citerne_ajoutee', "Citerne « {$citerne->libelle} » ajoutée (capacité: {$citerne->capacite_max} L).", $citerne);

        return redirect()->route('citernes.index')->with('success', 'Citerne ajoutée avec succès.');
    }

    public function show(Request $request, Citerne $citerne): View
    {
        // Garde-fou : le comptable ne doit jamais voir les bénéfices/calc. profit
        if ($request->user() && $request->user()->isComptable()) {
            abort(403, 'Accès refusé.');
        }

        $date = $request->input('date', now()->format('Y-m-d'));

        $citerne->load(['produit', 'approvisionnements', 'pompes']);

        $totalVentes = Vente::where('citerne_id', $citerne->id)
            ->whereDate('date_vente', $date)
            ->sum('prix_total');

        $totalLitresJour = Vente::where('citerne_id', $citerne->id)
            ->whereDate('date_vente', $date)
            ->sum('quantite');

        $totalDepenses = Depense::where('citerne_id', $citerne->id)
            ->whereDate('date_depense', $date)
            ->sum('montant');

        // Bénéfice = somme(ventes.prix_total - ventes.cout_achat)
        // (le cout d'achat vient des approvisionnements et est stocké sur chaque vente)
        $benefice = Vente::where('citerne_id', $citerne->id)
            ->whereDate('date_vente', $date)
            ->sum(DB::raw('prix_total - cout_achat'));

        $ventes = Vente::where('citerne_id', $citerne->id)
            ->with('produit', 'user', 'client', 'station', 'depenses')
            ->latest('date_vente')
            ->take(10)
            ->get();

        $depenses = Depense::where('citerne_id', $citerne->id)
            ->with('vente')
            ->latest('date_depense')
            ->take(10)
            ->get();

        $appros = Approvisionnement::where('citerne_id', $citerne->id)
            ->with('fournisseur', 'produit')
            ->latest('date_approvisionnement')
            ->take(10)
            ->get();

        $totalAppros = Approvisionnement::where('citerne_id', $citerne->id)
            ->where('statut', 'valide')
            ->whereDate('date_approvisionnement', $date)
            ->sum('prix_total');

        return view('citernes.show', compact(
            'citerne',
            'date',
            'totalVentes',
            'totalLitresJour',
            'totalDepenses',
            'totalAppros',
            'benefice',
            'ventes',
            'depenses',
            'appros'
        ));
    }

    public function edit(Citerne $citerne): View
    {
        $produits = Produit::orderBy('nom')->get();

        return view('citernes.edit', compact('citerne', 'produits'));
    }

    public function update(Request $request, Citerne $citerne): RedirectResponse
    {
        $data = $request->validate([
            'nom' => 'required|string|max:255',
            'plaque_avant' => 'nullable|string|max:100',
            'plaque_arriere' => 'nullable|string|max:100',
            'produit_id' => 'nullable|exists:produits,id',
            'capacite_max' => 'required|numeric|min:0.01',
            'stock_actuel' => 'required|numeric|min:0|lte:capacite_max',
        ], [
            'stock_actuel.lte' => 'Le stock actuel ne peut pas dépasser la capacité maximale.',
        ]);

        $citerne->update($data);
        ActivityLog::log('citerne_modifiee', "Citerne « {$citerne->libelle} » modifiée.", $citerne);

        return redirect()->route('citernes.index')->with('success', 'Citerne modifiée avec succès.');
    }

    public function destroy(Citerne $citerne): RedirectResponse
    {
        ActivityLog::log('citerne_supprimee', "Citerne « {$citerne->libelle} » supprimée.", $citerne);
        $citerne->delete();

        return redirect()->route('citernes.index')->with('success', 'Citerne supprimée avec succès.');
    }
}
