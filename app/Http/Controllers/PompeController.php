<?php

namespace App\Http\Controllers;

use App\Models\Citerne;
use App\Models\Pompe;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PompeController extends Controller
{
    public function index(Request $request): View
    {
        $query = Pompe::with(['citerne.produit']);

        if ($search = $request->input('search')) {
            $query->where('nom', 'like', "%{$search}%")
                  ->orWhereHas('citerne', function ($q) use ($search) {
                      $q->where('id', 'like', "%{$search}%")
                        ->orWhereHas('produit', function ($q2) use ($search) {
                            $q2->where('nom', 'like', "%{$search}%");
                        });
                  });
        }

        $pompes = $query->latest()->paginate(10)->withQueryString();

        return view('pompes.index', compact('pompes'));
    }

    public function create(): View
    {
        $citernes = Citerne::with('produit')->orderBy('id')->get();

        return view('pompes.create', compact('citernes'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'nom' => 'required|string|max:100',
            'citerne_id' => 'required|exists:citernes,id',
            'is_active' => 'sometimes|boolean',
        ]);

        Pompe::create($request->only(['nom', 'citerne_id', 'is_active']));

        return redirect()->route('pompes.index')->with('success', 'Pompe ajoutée avec succès.');
    }

    public function show(Pompe $pompe): View
    {
        $pompe->load(['citerne.produit', 'ventes.produit']);

        $ventes = $pompe->ventes()->latest()->limit(15)->get();
        $totalQuantite = $pompe->ventes->sum('quantite');
        $totalMontant = $pompe->ventes->sum('prix_total');

        return view('pompes.show', compact('pompe', 'ventes', 'totalQuantite', 'totalMontant'));
    }

    public function edit(Pompe $pompe): View
    {
        $citernes = Citerne::with('produit')
            ->orWhere('id', $pompe->citerne_id)
            ->orderBy('id')
            ->get();

        return view('pompes.edit', compact('pompe', 'citernes'));
    }

    public function update(Request $request, Pompe $pompe): RedirectResponse
    {
        $request->validate([
            'nom' => 'required|string|max:100',
            'citerne_id' => 'required|exists:citernes,id',
            'is_active' => 'sometimes|boolean',
        ]);

        $pompe->update($request->only(['nom', 'citerne_id', 'is_active']));

        return redirect()->route('pompes.index')->with('success', 'Pompe modifiée avec succès.');
    }

    public function destroy(Pompe $pompe): RedirectResponse
    {
        $pompe->delete();

        return redirect()->route('pompes.index')->with('success', 'Pompe supprimée avec succès.');
    }
}
