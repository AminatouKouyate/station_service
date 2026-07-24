<?php

namespace App\Http\Controllers;

use App\Models\Pompe;
use App\Models\Vente;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class VenteController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $query = Vente::with(['pompe.citerne.produit', 'station', 'produit', 'user', 'client'])->latest();

        if (!$user->isAdmin() && $user->station_id) {
            $query->whereHas('pompe', fn($q) => $q->where('station_id', $user->station_id));
        }

        // Pompiste ne voit que ses propres ventes
        if ($user->isPompiste()) {
            $query->where('user_id', $user->id);
        }

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->whereHas('pompe', fn($q2) => $q2->where('nom', 'like', "%{$search}%"))
                  ->orWhereHas('produit', fn($q2) => $q2->where('nom', 'like', "%{$search}%"))
                  ->orWhereHas('user', fn($q2) => $q2->where('name', 'like', "%{$search}%"));
            });
        }

        // KPIs (sur l'ensemble filtré, avant pagination)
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

    public function create(Request $request): View
    {
        $user = $request->user();
        $pumpsQuery = Pompe::with(['citerne.produit'])->whereHas('citerne.produit');

        if (!$user->isAdmin() && $user->station_id) {
            $pumpsQuery->where('station_id', $user->station_id);
        }

        $pumps = $pumpsQuery->get();

        $selectedPump = null;
        if ($request->filled('pompe_id')) {
            $selectedPump = $pumps->firstWhere('id', $request->input('pompe_id'))
                ?? Pompe::with(['citerne.produit'])->find($request->input('pompe_id'));
        }

        return view('ventes.create', compact('pumps', 'selectedPump'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'pompe_id' => 'required|exists:pompes,id',
            'index_depart' => 'required|numeric|min:0',
            'index_arrivee' => 'required|numeric|gt:index_depart',
        ]);

        $pompe = Pompe::with(['citerne.produit'])->findOrFail($data['pompe_id']);
        $citerne = $pompe->citerne;
        $produit = $citerne->produit ?? null;

        $quantite = $data['index_arrivee'] - $data['index_depart'];

        if (! $citerne || ! $produit) {
            return back()->withInput()->withErrors(['pompe_id' => 'La pompe sélectionnée n\'a pas de citerne ou de produit associé.']);
        }

        $prixUnitaire = $produit->prix_vente;
        $prixTotal = round($quantite * $prixUnitaire, 2);

        if ($quantite > $citerne->stock_actuel) {
            return back()->withInput()->withErrors(['index_arrivee' => 'Quantité (index arrivée - départ) supérieure au stock de la citerne.']);
        }

        if ($quantite > $produit->stock) {
            return back()->withInput()->withErrors(['index_arrivee' => 'Quantité supérieure au stock produit.']);
        }

        DB::transaction(function () use ($pompe, $produit, $quantite, $prixUnitaire, $prixTotal) {
            Vente::create([
                'pompe_id' => $pompe->id,
                'produit_id' => $produit->id,
                'user_id' => auth()->id(),
                'quantite' => $quantite,
                'prix_unitaire' => $prixUnitaire,
                'prix_total' => $prixTotal,
                'date_vente' => now(),
            ]);

            $pompe->citerne->decrement('stock_actuel', $quantite);
            $produit->decrement('stock', $quantite);
        });

        return redirect()->route('ventes.index')->with('success', 'Vente enregistrée avec succès.');
    }

    public function show(Vente $vente): View
    {
        $vente->load(['pompe.citerne.produit', 'user']);

        return view('ventes.show', compact('vente'));
    }

    public function edit(Vente $vente): View
    {
        $user = auth()->user();
        if ($user->isPompiste()) {
            abort(403, 'Accès non autorisé.');
        }

        $pumpsQuery = Pompe::with(['citerne.produit'])->whereHas('citerne.produit');
        if (!$user->isAdmin() && $user->station_id) {
            $pumpsQuery->where('station_id', $user->station_id);
        }
        $pumps = $pumpsQuery->get();

        $vente->load(['pompe.citerne.produit']);

        return view('ventes.edit', compact('vente', 'pumps'));
    }

    public function update(Request $request, Vente $vente): RedirectResponse
    {
        $data = $request->validate([
            'pompe_id' => 'required|exists:pompes,id',
            'index_depart' => 'required|numeric|min:0',
            'index_arrivee' => 'required|numeric|gt:index_depart',
        ]);

        $newPompe = Pompe::with(['citerne.produit'])->findOrFail($data['pompe_id']);
        $newCiterne = $newPompe->citerne;
        $newProduit = $newCiterne->produit ?? null;

        $newQuantite = $data['index_arrivee'] - $data['index_depart'];

        if (! $newCiterne || ! $newProduit) {
            return back()->withInput()->withErrors(['pompe_id' => 'La pompe sélectionnée n\'a pas de citerne ou de produit associé.']);
        }

        $newPrixUnitaire = $newProduit->prix_vente;
        $newMontant = round($newQuantite * $newPrixUnitaire, 2);

        DB::transaction(function () use ($vente, $newPompe, $newCiterne, $newProduit, $newQuantite, $newPrixUnitaire, $newMontant) {
            $oldPompe = $vente->pompe()->with(['citerne.produit'])->first();
            $oldCiterne = $oldPompe->citerne;
            $oldProduit = $oldCiterne->produit;

            if ($oldPompe->id !== $newPompe->id || $oldProduit->id !== $newProduit->id) {
                $oldCiterne->increment('stock_actuel', $vente->quantite);
                $oldProduit->increment('stock', $vente->quantite);
            }

            if ($oldPompe->id === $newPompe->id && $oldProduit->id === $newProduit->id) {
                $quantityChange = $newQuantite - $vente->quantite;
                if ($quantityChange > 0) {
                    if ($quantityChange > $newCiterne->stock_actuel) {
                        throw new \RuntimeException('Quantité supérieure au stock de la citerne.');
                    }
                    if ($quantityChange > $newProduit->stock) {
                        throw new \RuntimeException('Quantité supérieure au stock produit.');
                    }
                    $newCiterne->decrement('stock_actuel', $quantityChange);
                    $newProduit->decrement('stock', $quantityChange);
                } elseif ($quantityChange < 0) {
                    $newCiterne->increment('stock_actuel', abs($quantityChange));
                    $newProduit->increment('stock', abs($quantityChange));
                }
            } else {
                if ($newQuantite > $newCiterne->stock_actuel) {
                    throw new \RuntimeException('Quantité supérieure au stock de la citerne.');
                }
                if ($newQuantite > $newProduit->stock) {
                    throw new \RuntimeException('Quantité supérieure au stock produit.');
                }
                $newCiterne->decrement('stock_actuel', $newQuantite);
                $newProduit->decrement('stock', $newQuantite);
            }

            $vente->update([
                'pompe_id' => $newPompe->id,
                'produit_id' => $newProduit->id,
                'quantite' => $newQuantite,
                'prix_unitaire' => $newPrixUnitaire,
                'prix_total' => $newMontant,
            ]);
        });

        return redirect()->route('ventes.index')->with('success', 'Vente mise à jour avec succès.');
    }

    public function destroy(Vente $vente): RedirectResponse
    {
        $user = auth()->user();
        if ($user->isPompiste()) {
            abort(403, 'Accès non autorisé.');
        }

        DB::transaction(function () use ($vente) {
            $pompe = $vente->pompe()->with(['citerne.produit'])->first();
            $citerne = $pompe->citerne;
            $produit = $citerne->produit;

            $citerne->increment('stock_actuel', $vente->quantite);
            $produit->increment('stock', $vente->quantite);

            $vente->delete();
        });

        return redirect()->route('ventes.index')->with('success', 'Vente supprimée avec succès.');
    }
}
