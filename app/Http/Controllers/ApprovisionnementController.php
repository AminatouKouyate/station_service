<?php

namespace App\Http\Controllers;

use App\Models\Approvisionnement;
use App\Models\Citerne;
use App\Models\Fournisseur;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ApprovisionnementController extends Controller
{
    public function index(Request $request): View
    {
        $query = Approvisionnement::with(['fournisseur', 'citerne.produit']);

        if ($search = $request->input('search')) {
            $query->whereHas('fournisseur', function ($q) use ($search) {
                $q->where('nom', 'like', "%{$search}%");
            })
            ->orWhereHas('citerne.produit', function ($q) use ($search) {
                $q->where('nom', 'like', "%{$search}%");
            });
        }

        $approvisionnements = $query->latest()->paginate(10)->withQueryString();

        return view('approvisionnements.index', compact('approvisionnements'));
    }

    public function create(): View
    {
        $fournisseurs = Fournisseur::orderBy('nom')->get();
        $citernes = Citerne::with('produit')->orderBy('id')->get();

        return view('approvisionnements.create', compact('fournisseurs', 'citernes'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'fournisseur_id' => 'required|exists:fournisseurs,id',
            'citerne_id' => 'required|exists:citernes,id',
            'quantite' => 'required|numeric|min:0.01',
            'prix_unitaire' => 'required|numeric|min:0',
            'date_approvisionnement' => 'required|date',
        ]);

        $citerne = Citerne::findOrFail($request->citerne_id);
        $montant = $request->quantite * $request->prix_unitaire;

        Approvisionnement::create([
            'fournisseur_id' => $request->fournisseur_id,
            'citerne_id' => $request->citerne_id,
            'quantite' => $request->quantite,
            'prix_total' => $montant,
            'date_approvisionnement' => $request->date_approvisionnement,
        ]);

        $citerne->increment('stock_actuel', $request->quantite);
        if ($citerne->produit) {
            $citerne->produit->increment('stock', $request->quantite);
        }

        return redirect()->route('approvisionnements.index')->with('success', 'Approvisionnement enregistré et stock mis à jour.');
    }

    public function show(Approvisionnement $approvisionnement): View
    {
        $approvisionnement->load(['fournisseur', 'citerne.produit']);

        return view('approvisionnements.show', compact('approvisionnement'));
    }

    public function edit(Approvisionnement $approvisionnement): View
    {
        $fournisseurs = Fournisseur::orderBy('nom')->get();
        $citernes = Citerne::with('produit')->orderBy('id')->get();

        return view('approvisionnements.edit', compact('approvisionnement', 'fournisseurs', 'citernes'));
    }

    public function update(Request $request, Approvisionnement $approvisionnement): RedirectResponse
    {
        $request->validate([
            'fournisseur_id' => 'required|exists:fournisseurs,id',
            'citerne_id' => 'required|exists:citernes,id',
            'quantite' => 'required|numeric|min:0.01',
            'prix_unitaire' => 'required|numeric|min:0',
            'date_approvisionnement' => 'required|date',
        ]);

        $oldQuantite = $approvisionnement->quantite;
        $oldCiterne = $approvisionnement->citerne;
        $newCiterne = Citerne::findOrFail($request->citerne_id);

        if ($oldCiterne && $oldCiterne->id !== $newCiterne->id) {
            $oldCiterne->decrement('stock_actuel', $oldQuantite);
            if ($oldCiterne->produit) {
                $oldCiterne->produit->decrement('stock', $oldQuantite);
            }
            $newCiterne->increment('stock_actuel', $request->quantite);
            if ($newCiterne->produit) {
                $newCiterne->produit->increment('stock', $request->quantite);
            }
        } else {
            $quantityDelta = $request->quantite - $oldQuantite;
            $newCiterne->increment('stock_actuel', $quantityDelta);
            if ($newCiterne->produit) {
                $newCiterne->produit->increment('stock', $quantityDelta);
            }
        }

        $approvisionnement->update([
            'fournisseur_id' => $request->fournisseur_id,
            'citerne_id' => $request->citerne_id,
            'quantite' => $request->quantite,
            'prix_total' => $request->quantite * $request->prix_unitaire,
            'date_approvisionnement' => $request->date_approvisionnement,
        ]);

        return redirect()->route('approvisionnements.index')->with('success', 'Approvisionnement mis à jour avec succès.');
    }

    public function destroy(Approvisionnement $approvisionnement): RedirectResponse
    {
        $citerne = $approvisionnement->citerne;

        if ($citerne) {
            $citerne->decrement('stock_actuel', $approvisionnement->quantite);
            if ($citerne->produit) {
                $citerne->produit->decrement('stock', $approvisionnement->quantite);
            }
        }

        $approvisionnement->delete();

        return redirect()->route('approvisionnements.index')->with('success', 'Approvisionnement supprimé et stock ajusté.');
    }
}
