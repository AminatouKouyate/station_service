<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Produit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Contrôleur des produits — CRUD des produits (carburants, lubrifiants, etc.). */
class ProduitController extends Controller
{
    public function index(Request $request): View
    {
        $query = Produit::query();

        if ($search = $request->input('search')) {
            $query->where('nom', 'like', "%{$search}%");
        }

        if ($type = $request->input('type')) {
            $query->where('type', $type);
        }

        // KPIs (sur l'ensemble filtré, avant pagination)
        $statsProduits = (clone $query)->get();
        $nombreProduits = $statsProduits->count();
        $valeurStock = $statsProduits->sum(fn($p) => (float) $p->stock * (float) $p->prix_vente);
        $stockFaible = $statsProduits->filter(fn($p) => $p->stock > 0 && $p->stock < 500)->count();
        $enRupture = $statsProduits->filter(fn($p) => $p->stock <= 0)->count();

        $produits = $query->latest()->paginate(10)->withQueryString();
        $types = Produit::distinct()->pluck('type')->filter()->values();

        return view('produits.index', compact(
            'produits',
            'types',
            'nombreProduits',
            'valeurStock',
            'stockFaible',
            'enRupture'
        ) + [
            'filters' => $request->only(['search', 'type']),
        ]);
    }

    public function create(): View
    {
        return view('produits.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'type' => 'required|string|max:255',
            'prix_vente' => 'required|numeric|min:0',
            'stock' => 'nullable|numeric|min:0',
            'unite' => 'required|string|max:50',
        ]);

        $produit = Produit::create($request->only(['nom', 'type', 'prix_vente', 'stock', 'unite']));
        ActivityLog::log('produit_ajoute', "Produit « {$produit->nom} » ajouté (vente: {$produit->prix_vente} FCFA).", $produit);

        return redirect()->route('produits.index')->with('success', 'Produit ajouté avec succès.');
    }

    public function edit(Produit $produit): View
    {
        return view('produits.edit', compact('produit'));
    }

    public function update(Request $request, Produit $produit): RedirectResponse
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'type' => 'required|string|max:255',
            'prix_vente' => 'required|numeric|min:0',
            'stock' => 'nullable|numeric|min:0',
            'unite' => 'required|string|max:50',
        ]);

        $produit->update($request->only(['nom', 'type', 'prix_vente', 'stock', 'unite']));
        ActivityLog::log('produit_modifie', "Produit « {$produit->nom} » modifié.", $produit);

        return redirect()->route('produits.index')->with('success', 'Produit modifié avec succès.');
    }

    public function destroy(Produit $produit): RedirectResponse
    {
        ActivityLog::log('produit_supprime', "Produit « {$produit->nom} » supprimé.", $produit);
        $produit->delete();

        return redirect()->route('produits.index')->with('success', 'Produit supprimé avec succès.');
    }
}
