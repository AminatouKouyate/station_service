<?php

namespace App\Http\Controllers;

use App\Models\Citerne;
use App\Models\Produit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CiterneController extends Controller
{
    public function index(Request $request): View
    {
        $query = Citerne::with('produit');

        if ($search = $request->input('search')) {
            $query->whereHas('produit', function ($q) use ($search) {
                $q->where('nom', 'like', "%{$search}%")
                  ->orWhere('type', 'like', "%{$search}%");
            });
        }

        $citernes = $query->latest()->paginate(10)->withQueryString();

        return view('citernes.index', compact('citernes'));
    }

    public function create(): View
    {
        $produits = Produit::active()->orderBy('nom')->get();

        return view('citernes.create', compact('produits'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nom' => 'required|string|max:255',
            'produit_id' => 'required|exists:produits,id',
            'capacite' => 'required|numeric|min:0.01',
            'stock_actuel' => 'required|numeric|min:0|lte:capacite',
        ]);

        Citerne::create($data);

        return redirect()->route('citernes.index')->with('success', 'Citerne ajoutée avec succès.');
    }

    public function show(Citerne $citerne): View
    {
        return view('citernes.show', compact('citerne'));
    }

    public function edit(Citerne $citerne): View
    {
        $produits = Produit::active()
            ->orWhere('id', $citerne->produit_id)
            ->orderBy('nom')
            ->get();

        return view('citernes.edit', compact('citerne', 'produits'));
    }

    public function update(Request $request, Citerne $citerne): RedirectResponse
    {
        $data = $request->validate([
            'nom' => 'required|string|max:255',
            'produit_id' => 'required|exists:produits,id',
            'capacite' => 'required|numeric|min:0.01',
            'stock_actuel' => 'required|numeric|min:0|lte:capacite',
        ]);

        $citerne->update($data);

        return redirect()->route('citernes.index')->with('success', 'Citerne modifiée avec succès.');
    }

    public function destroy(Citerne $citerne): RedirectResponse
    {
        $citerne->delete();

        return redirect()->route('citernes.index')->with('success', 'Citerne supprimée avec succès.');
    }
}
