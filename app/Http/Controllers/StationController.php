<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Approvisionnement;
use App\Models\Depense;
use App\Models\Station;
use App\Models\StationProduit;
use App\Models\Vente;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/** Contrôleur des stations-service — CRUD complet avec vue détaillée (index journalier, stock, ventes). */
class StationController extends Controller
{
    /** Liste des stations avec recherche + tableau de bord d'ensemble. */
    public function index(Request $request): View
    {
        $query = Station::withCount(['pompes']);

        if ($search = $request->input('search')) {
            $query->where('nom', 'like', "%{$search}%")
                  ->orWhere('adresse', 'like', "%{$search}%");
        }

        $stations = $query->latest()->paginate(10)->withQueryString();

        // ---- Tableau de bord (statistiques globales, mois en cours) ----
        $debutMois = now()->startOfMonth();
        $finMois = now()->endOfMonth();

        $totalStations = Station::count();
        $stationsActives = Station::where('is_active', true)->count();
        $totalPompes = DB::table('pompes')->count();

        $ventesMois = Vente::whereBetween('date_vente', [$debutMois, $finMois])->sum('prix_total');
        $depensesMois = Depense::whereBetween('date_depense', [$debutMois, $finMois])->sum('montant');
        $beneficeMois = $ventesMois - $depensesMois;

        $stockTotal = StationProduit::sum('stock');

        // Ventes du mois par station (pour la colonne du tableau)
        $ventesParStation = Vente::whereBetween('date_vente', [$debutMois, $finMois])
            ->select('station_id', DB::raw('SUM(prix_total) as total'))
            ->groupBy('station_id')
            ->pluck('total', 'station_id');

        return view('stations.index', compact(
            'stations',
            'totalStations',
            'stationsActives',
            'totalPompes',
            'ventesMois',
            'depensesMois',
            'beneficeMois',
            'stockTotal',
            'ventesParStation'
        ));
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

        $station = Station::create($request->only(['nom', 'adresse', 'telephone']));
        ActivityLog::log('station_ajoutee', "Station « {$station->nom} » ajoutée.", $station);

        return redirect()->route('stations.index')->with('success', 'Station ajoutée avec succès.');
    }

    /** Détail d'une station : index journalier par produit, stock, totaux financiers et dernières opérations. */
    public function show(Request $request, Station $station): View
    {
        $user = $request->user();
        $date = $request->input('date', now()->format('Y-m-d'));

        $station->load(['pompes', 'users']);

        // Index journalier — ventes du jour par produit
        $indexJournalier = Vente::where('station_id', $station->id)
            ->whereDate('date_vente', $date)
            ->select('produit_id', DB::raw('SUM(quantite) as total_quantite'), DB::raw('SUM(prix_total) as total_montant'))
            ->groupBy('produit_id')
            ->with('produit')
            ->get();

        $totalJournalier = $indexJournalier->sum('total_montant');
        $totalLitresJour = $indexJournalier->sum('total_quantite');

        // Stock par produit
        $stockParProduit = StationProduit::where('station_id', $station->id)
            ->with('produit')
            ->get();

        // Totaux (filtrés sur la date sélectionnée)
        $totalVentes = Vente::where('station_id', $station->id)
            ->whereDate('date_vente', $date)
            ->sum('prix_total');

        $totalDepenses = Depense::where('station_id', $station->id)
            ->whereDate('date_depense', $date)
            ->sum('montant');

        $totalAppros = Approvisionnement::where('station_id', $station->id)
            ->where('statut', 'valide')
            ->whereDate('date_approvisionnement', $date)
            ->sum('prix_total');

        $benefice = $totalVentes - $totalDepenses;

        // Dernières ventes
        $ventes = Vente::where('station_id', $station->id)
            ->with('produit', 'user', 'client')
            ->latest('date_vente')
            ->take(10)
            ->get();

        $depenses = $station->depenses()->latest('date_depense')->take(10)->get();

        $appros = Approvisionnement::where('station_id', $station->id)
            ->whereDate('date_approvisionnement', $date)
            ->with(['fournisseur', 'produit', 'citerne'])
            ->latest('date_approvisionnement')
            ->get();

        $totalLitresAppros = $appros->where('statut', 'valide')->sum('quantite');

        $approsRecents = Approvisionnement::where('station_id', $station->id)
            ->with(['fournisseur', 'produit', 'citerne'])
            ->latest('date_approvisionnement')
            ->take(15)
            ->get();

        return view('stations.show', compact(
            'station',
            'date',
            'indexJournalier',
            'totalJournalier',
            'totalLitresJour',
            'stockParProduit',
            'totalVentes',
            'totalDepenses',
            'totalAppros',
            'totalLitresAppros',
            'benefice',
            'ventes',
            'depenses',
            'appros',
            'approsRecents'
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
        ActivityLog::log('station_modifiee', "Station « {$station->nom} » modifiée.", $station);

        return redirect()->route('stations.index')->with('success', 'Station modifiée avec succès.');
    }

    public function destroy(Station $station): RedirectResponse
    {
        ActivityLog::log('station_supprimee', "Station « {$station->nom} » supprimée.", $station);
        $station->delete();

        return redirect()->route('stations.index')->with('success', 'Station supprimée avec succès.');
    }
}
