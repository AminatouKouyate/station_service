<?php

namespace App\Http\Controllers;

use App\Models\Produit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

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

        $produits = $query->latest()->paginate(10)->withQueryString();
        $types = Produit::distinct()->pluck('type')->filter()->values();

        return view('produits.index', compact('produits', 'types') + [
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
            'prix_achat' => 'required|numeric|min:0',
            'prix_vente' => 'required|numeric|min:0',
            'stock' => 'nullable|numeric|min:0',
            'unite' => 'required|string|max:50',
        ]);

        Produit::create($request->only(['nom', 'type', 'prix_achat', 'prix_vente', 'stock', 'unite']));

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
            'prix_achat' => 'required|numeric|min:0',
            'prix_vente' => 'required|numeric|min:0',
            'stock' => 'nullable|numeric|min:0',
            'unite' => 'required|string|max:50',
        ]);

        $produit->update($request->only(['nom', 'type', 'prix_achat', 'prix_vente', 'stock', 'unite']));

        return redirect()->route('produits.index')->with('success', 'Produit modifié avec succès.');
    }

    public function destroy(Produit $produit): RedirectResponse
    {
        $produit->delete();

        return redirect()->route('produits.index')->with('success', 'Produit supprimé avec succès.');
    }
}
