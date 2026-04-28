<?php

namespace App\Http\Controllers;

use App\Models\Depense;
use App\Models\Station;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DepenseController extends Controller
{
    public function index(Request $request): View
    {
        $query = Depense::query();

        if ($search = $request->input('search')) {
            $query->where('description', 'like', "%{$search}%")
                  ->orWhere('montant', 'like', "%{$search}%");
        }

        $depenses = $query->latest('date_depense')->paginate(15)->withQueryString();

        return view('depenses.index', compact('depenses'));
    }

    public function create(): View
    {
        $stations = Station::orderBy('nom')->get();

        return view('depenses.create', compact('stations'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'description' => 'required|string|max:1000',
            'montant' => 'required|numeric|min:0.01',
            'date_depense' => 'required|date',
            'station_id' => 'nullable|exists:stations,id',
        ]);

        Depense::create($validated);

        return redirect()->route('depenses.index')->with('success', 'Dépense ajoutée avec succès.');
    }

    public function show(Depense $depense): View
    {
        return view('depenses.show', compact('depense'));
    }

    public function edit(Depense $depense): View
    {
        $stations = Station::orderBy('nom')->get();

        return view('depenses.edit', compact('depense', 'stations'));
    }

    public function update(Request $request, Depense $depense): RedirectResponse
    {
        $validated = $request->validate([
            'description' => 'required|string|max:1000',
            'montant' => 'required|numeric|min:0.01',
            'date_depense' => 'required|date',
            'station_id' => 'nullable|exists:stations,id',
        ]);

        $depense->update($validated);

        return redirect()->route('depenses.index')->with('success', 'Dépense mise à jour avec succès.');
    }

    public function destroy(Depense $depense): RedirectResponse
    {
        $depense->delete();

        return redirect()->route('depenses.index')->with('success', 'Dépense supprimée avec succès.');
    }
}
