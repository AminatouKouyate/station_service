<?php

namespace App\Http\Controllers;

use App\Models\Pompe;
use App\Models\Citerne;
use App\Models\Station;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Contrôleur des pompes — CRUD des pompes à carburant rattachées aux stations. */
class PompeController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $query = Pompe::with(['station']);

        if (!$user->isAdmin() && !$user->isComptable() && $user->station_id) {
            $query->where('station_id', $user->station_id);
        }

        if ($search = $request->input('search')) {
            $query->where('nom', 'like', "%{$search}%");
        }

        // KPIs (sur l'ensemble filtré, avant pagination)
        $nombrePompes = (clone $query)->count();
        $nombreStations = (clone $query)->distinct()->count('station_id');

        $pompes = $query->latest()->paginate(10)->withQueryString();

        return view('pompes.index', compact('pompes', 'nombrePompes', 'nombreStations'));
    }

    public function create(): View
    {
        $user = auth()->user();
        if (!$user->isAdmin() && !$user->isComptable() && $user->station_id) {
            $stations = Station::where('id', $user->station_id)->get();
        } else {
            $stations = Station::where('is_active', true)->orderBy('nom')->get();
        }

        return view('pompes.create', compact('stations'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'nom' => 'required|string|max:100',
            'station_id' => 'required|exists:stations,id',
            'citerne_id' => 'required|exists:citernes,id',
        ]);

        $user = $request->user();
        $stationId = (!$user->isAdmin() && !$user->isComptable() && $user->station_id) ? $user->station_id : $request->station_id;

        Pompe::create([
            'nom' => $request->nom,
            'station_id' => $stationId,
        ]);

        return redirect()->route('pompes.index')->with('success', 'Pompe ajoutée avec succès.');
    }

    public function show(Pompe $pompe): View
    {
        $this->authorizeStation($pompe->station_id);
        $pompe->load(['station']);

        return view('pompes.show', compact('pompe'));
    }

    public function edit(Pompe $pompe): View
    {
        $this->authorizeStation($pompe->station_id);
        $user = auth()->user();

        if (!$user->isAdmin() && !$user->isComptable() && $user->station_id) {
            $stations = Station::where('id', $user->station_id)->get();
        } else {
            $stations = Station::where('is_active', true)->orderBy('nom')->get();
        }

        return view('pompes.edit', compact('pompe', 'stations'));
    }

    public function update(Request $request, Pompe $pompe): RedirectResponse
    {
        $this->authorizeStation($pompe->station_id);

        $request->validate([
            'nom' => 'required|string|max:100',
            'station_id' => 'required|exists:stations,id',
        ]);

        $user = $request->user();
        $stationId = (!$user->isAdmin() && !$user->isComptable() && $user->station_id) ? $user->station_id : $request->station_id;

        $pompe->update([
            'nom' => $request->nom,
            'station_id' => $stationId,
            'citerne_id' => $request->citerne_id,
        ]);

        return redirect()->route('pompes.index')->with('success', 'Pompe modifiée avec succès.');
    }

    public function destroy(Pompe $pompe): RedirectResponse
    {
        $this->authorizeStation($pompe->station_id);
        $pompe->delete();

        return redirect()->route('pompes.index')->with('success', 'Pompe supprimée avec succès.');
    }

    /** Vérifie que l'utilisateur a accès à la station concernée. */
    private function authorizeStation(?int $stationId): void
    {
        $user = auth()->user();
        if (!$user->isAdmin() && !$user->isComptable() && $user->station_id && $user->station_id !== $stationId) {
            abort(403, 'Accès non autorisé.');
        }
    }
}
