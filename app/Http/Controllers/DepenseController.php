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
        $user = $request->user();
        $query = Depense::query();

        if (!$user->isAdmin() && $user->station_id) {
            $query->where('station_id', $user->station_id);
        }

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('description', 'like', "%{$search}%")
                  ->orWhere('montant', 'like', "%{$search}%");
            });
        }

        // KPIs (sur l'ensemble filtré, avant pagination)
        $nombreDepenses = (clone $query)->count();
        $montantTotal = (clone $query)->sum('montant');
        $montantMois = (clone $query)
            ->whereMonth('date_depense', now()->month)
            ->whereYear('date_depense', now()->year)
            ->sum('montant');

        $depenses = $query->latest('date_depense')->paginate(15)->withQueryString();

        return view('depenses.index', compact(
            'depenses',
            'nombreDepenses',
            'montantTotal',
            'montantMois'
        ));
    }

    public function create(): View
    {
        $user = auth()->user();
        if (!$user->isAdmin() && $user->station_id) {
            $stations = Station::where('id', $user->station_id)->get();
        } else {
            $stations = Station::orderBy('nom')->get();
        }

        $categoryLabels = \App\Models\Depense::categoryLabels();

        return view('depenses.create', compact('stations', 'categoryLabels'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category' => 'nullable|string|in:' . implode(',', \App\Models\Depense::categories()),
            'description' => 'required|string|max:1000',
            'montant' => 'required|numeric|min:0.01',
            'date_depense' => 'required|date',
            'station_id' => 'required|exists:stations,id',
        ]);

        $user = $request->user();
        if (!$user->isAdmin() && $user->station_id) {
            $validated['station_id'] = $user->station_id;
        }

        Depense::create($validated);

        return redirect()->route('depenses.index')->with('success', 'Dépense ajoutée avec succès.');
    }

    public function show(Depense $depense): View
    {
        $this->authorizeStation($depense->station_id);

        return view('depenses.show', compact('depense'));
    }

    public function edit(Depense $depense): View
    {
        $this->authorizeStation($depense->station_id);

        $user = auth()->user();
        if (!$user->isAdmin() && $user->station_id) {
            $stations = Station::where('id', $user->station_id)->get();
        } else {
            $stations = Station::orderBy('nom')->get();
        }

        $categoryLabels = \App\Models\Depense::categoryLabels();

        return view('depenses.edit', compact('depense', 'stations', 'categoryLabels'));
    }

    public function update(Request $request, Depense $depense): RedirectResponse
    {
        $this->authorizeStation($depense->station_id);

        $validated = $request->validate([
            'category' => 'nullable|string|in:' . implode(',', \App\Models\Depense::categories()),
            'description' => 'required|string|max:1000',
            'montant' => 'required|numeric|min:0.01',
            'date_depense' => 'required|date',
            'station_id' => 'required|exists:stations,id',
        ]);

        $user = $request->user();
        if (!$user->isAdmin() && $user->station_id) {
            $validated['station_id'] = $user->station_id;
        }

        $depense->update($validated);

        return redirect()->route('depenses.index')->with('success', 'Dépense mise à jour avec succès.');
    }

    public function destroy(Depense $depense): RedirectResponse
    {
        $this->authorizeStation($depense->station_id);

        $depense->delete();

        return redirect()->route('depenses.index')->with('success', 'Dépense supprimée avec succès.');
    }

    private function authorizeStation(?int $stationId): void
    {
        $user = auth()->user();
        if (!$user->isAdmin() && $user->station_id && $user->station_id !== $stationId) {
            abort(403, 'Accès non autorisé.');
        }
    }
}
