<?php

namespace App\Http\Controllers\Gerant;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Depense;
use App\Models\Station;
use App\Services\NotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Contrôleur des dépenses (Gérant) — CRUD des dépenses avec traçabilité et notifications. */
class DepenseController extends Controller
{
    /** Liste des dépenses avec restriction par station. */
    public function index(Request $request): View
    {
        $user = $request->user();
        $query = Depense::with('citerne');

        // Restriction par station (sauf admin/comptable)
        if (!$user->isAdmin() && !$user->isComptable() && $user->station_id) {
            $query->where('station_id', $user->station_id);
        }

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('description', 'like', "%{$search}%")
                  ->orWhere('montant', 'like', "%{$search}%");
            });
        }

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

    /** Formulaire de création d'une dépense. */
    public function create(Request $request): View
    {
        $this->authorize('create', Depense::class);

        $user = auth()->user();
        if (!$user->isAdmin() && !$user->isComptable() && $user->station_id) {
            $stations = Station::where('id', $user->station_id)->get();
        } else {
            $stations = Station::orderBy('nom')->get();
        }

        $categoryLabels = Depense::categoryLabels();
        $sourceLabels = Depense::sourceLabels();

        $selectedStationId = $request->input('station_id');
        $selectedDate = $request->input('date_depense');

        $voyages = collect();
        $selectedVenteId = $request->input('vente_id');

        // Si un voyage spécifique est passé en paramètre (depuis le module voyages)
        if ($selectedVenteId) {
            $voyages = \App\Models\Vente::query()
                ->where('type_vente', 'citerne')
                ->where('id', $selectedVenteId)
                ->with(['citerne', 'client', 'produit'])
                ->get();
        } elseif ($selectedStationId && $selectedDate) {
            $voyages = \App\Models\Vente::query()
                ->where('type_vente', 'citerne')
                ->where('station_id', $selectedStationId)
                ->whereDate('date_vente', $selectedDate)
                ->with(['citerne', 'client', 'produit'])
                ->orderByDesc('date_vente')
                ->get();
        } elseif ($user->station_id && $selectedDate) {
            $voyages = \App\Models\Vente::query()
                ->where('type_vente', 'citerne')
                ->where('station_id', $user->station_id)
                ->whereDate('date_vente', $selectedDate)
                ->with(['citerne', 'client', 'produit'])
                ->orderByDesc('date_vente')
                ->get();
        }

        return view('depenses.create', compact('stations', 'categoryLabels', 'sourceLabels', 'voyages', 'selectedVenteId'));
    }

    /** Enregistre une dépense, journalise l'action et notifie les admins si créée par un gérant. */
    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', Depense::class);

        $validated = $request->validate([
            'category' => 'nullable|string|in:' . implode(',', Depense::categories()),
            'description' => 'required|string|max:1000',
            'montant' => 'required|numeric|min:0.01',
            'date_depense' => 'required|date',
            'station_id' => 'required|exists:stations,id',
            'source_argent' => 'required|in:station,admin_pdg',
            'vente_id' => 'nullable|exists:ventes,id',
            'citerne_id' => 'nullable|exists:citernes,id',
        ]);

        $user = $request->user();

        // Force la station du gérant
        if (!$user->isAdmin() && !$user->isComptable() && $user->station_id) {
            $validated['station_id'] = $user->station_id;
        }

        // Optionnel : si une vente (voyage) est sélectionnée, on associe la dépense à ce voyage
        // (la validation fine du type_vente est gérée implicitement par l'UI).
        $depense = Depense::create($validated);
        ActivityLog::log('depense_ajoutee', "Dépense de {$validated['montant']} FCFA ajoutée.", $depense);

        // Notifier les admins si créée par un gérant
        if ($user->isGerant()) {
            NotificationService::notifyAdmins(
                "{$user->name} a ajouté une dépense de {$validated['montant']} FCFA",
                'depense',
                route('depenses.show', $depense)
            );
        }

        return redirect()->route('depenses.index')->with('success', 'Dépense ajoutée avec succès.');
    }

    public function show(Depense $depense): View
    {
        $this->authorize('view', $depense);
        return view('depenses.show', compact('depense'));
    }

    public function edit(Depense $depense): View
    {
        $this->authorize('update', $depense);

        $user = auth()->user();
        if (!$user->isAdmin() && !$user->isComptable() && $user->station_id) {
            $stations = Station::where('id', $user->station_id)->get();
        } else {
            $stations = Station::orderBy('nom')->get();
        }

        $categoryLabels = \App\Models\Depense::categoryLabels();
        $sourceLabels = \App\Models\Depense::sourceLabels();

        $voyages = \App\Models\Vente::query()
            ->where('type_vente', 'citerne')
            ->where('station_id', $depense->station_id)
            ->whereDate('date_vente', optional($depense->date_depense)->format('Y-m-d') ?? now()->format('Y-m-d'))
            ->with(['citerne', 'client', 'produit'])
            ->orderByDesc('date_vente')
            ->get();

        return view('depenses.edit', compact('depense', 'stations', 'categoryLabels', 'sourceLabels', 'voyages'));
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
            'source_argent' => 'required|in:station,admin_pdg',
            'vente_id' => 'nullable|exists:ventes,id',
            'citerne_id' => 'nullable|exists:citernes,id',
        ]);

        $user = $request->user();
        if (!$user->isAdmin() && $user->station_id) {
            $validated['station_id'] = $user->station_id;
        }

        $depense->update($validated);
        ActivityLog::log('depense_modifiee', "Dépense #{$depense->id} modifiée.", $depense);

        return redirect()->route('depenses.index')->with('success', 'Dépense mise à jour avec succès.');
    }

    /** Supprime une dépense et journalise l'action. */
    public function destroy(Depense $depense): RedirectResponse
    {
        $this->authorizeStation($depense->station_id);

        ActivityLog::log('depense_supprimee', "Dépense #{$depense->id} supprimée.", $depense);
        $depense->delete();

        return redirect()->route('depenses.index')->with('success', 'Dépense supprimée avec succès.');
    }

    /** Vérifie que l'utilisateur a accès à la station concernée. */
    private function authorizeStation(?int $stationId): void
    {
        $user = auth()->user();
        if (!$user->isAdmin() && $user->station_id && $user->station_id !== $stationId) {
            abort(403, 'Accès non autorisé.');
        }
    }
}
