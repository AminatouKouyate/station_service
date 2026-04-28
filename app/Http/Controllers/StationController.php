<?php

namespace App\Http\Controllers;

use App\Models\Approvisionnement;
use App\Models\Station;
use App\Models\Vente;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StationController extends Controller
{
    public function index(Request $request): View
    {
        $query = Station::withCount(['citernes', 'pompes']);

        if ($search = $request->input('search')) {
            $query->where('nom', 'like', "%{$search}%")
                  ->orWhere('adresse', 'like', "%{$search}%");
        }

        $stations = $query->latest()->paginate(10)->withQueryString();

        return view('stations.index', compact('stations'));
    }

    public function create(): View
    {
        return view('stations.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'adresse' => 'nullable|string|max:255',
            'telephone' => 'nullable|string|max:50',
        ]);

        Station::create($request->only(['nom', 'adresse', 'telephone']));

        return redirect()->route('stations.index')->with('success', 'Station ajoutée avec succès.');
    }

    public function show(Station $station): View
    {
        $station->load(['citernes.produit', 'pompes.citerne.produit', 'pompes.ventes', 'depenses', 'users']);

        $pompeIds = $station->pompes->pluck('id');
        $citerneIds = $station->citernes->pluck('id');

        $totalVentes = Vente::whereIn('pompe_id', $pompeIds)->sum('prix_total');
        $totalDepenses = $station->depenses->sum('montant');
        $totalAppros = Approvisionnement::whereIn('citerne_id', $citerneIds)->sum('prix_total');
        $benefice = $totalVentes - $totalDepenses - $totalAppros;

        $ventes = Vente::whereIn('pompe_id', $pompeIds)
            ->with('produit', 'pompe', 'client')
            ->latest()
            ->take(10)
            ->get();

        $depenses = $station->depenses()->latest()->take(10)->get();

        $appros = Approvisionnement::whereIn('citerne_id', $citerneIds)
            ->with('fournisseur', 'citerne.produit')
            ->latest()
            ->take(10)
            ->get();

        return view('stations.show', compact(
            'station',
            'totalVentes',
            'totalDepenses',
            'totalAppros',
            'benefice',
            'ventes',
            'depenses',
            'appros'
        ));
    }

    public function edit(Station $station): View
    {
        return view('stations.edit', compact('station'));
    }

    public function update(Request $request, Station $station): RedirectResponse
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'adresse' => 'nullable|string|max:255',
            'telephone' => 'nullable|string|max:50',
        ]);

        $station->update($request->only(['nom', 'adresse', 'telephone']));

        return redirect()->route('stations.index')->with('success', 'Station modifiée avec succès.');
    }

    public function destroy(Station $station): RedirectResponse
    {
        $station->delete();

        return redirect()->route('stations.index')->with('success', 'Station supprimée avec succès.');
    }
}
