<?php

namespace App\Http\Controllers\Gerant;

use App\Http\Controllers\Controller;
use App\Models\Approvisionnement;
use App\Models\Citerne;
use App\Models\Client;
use App\Models\Depense;
use App\Models\Fournisseur;
use App\Models\Produit;
use App\Models\Station;
use App\Models\User;
use App\Models\Vente;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/** Contrôleur du tableau de bord Gérant — vue filtrée par la station assignée au gérant. */
class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $startDate = $request->input('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->input('end_date', now()->endOfMonth()->format('Y-m-d'));

        $stationId = $user->station_id;

        // KPI 1 — Chiffre d'affaires
        $caQuery = Vente::whereBetween('date_vente', [$startDate, $endDate]);
        if ($stationId) {
            $caQuery->whereHas('pompe', fn($q) => $q->where('station_id', $stationId));
        }
        $chiffreAffaires = $caQuery->sum('prix_total');
        $coutAchatTotal = (clone $caQuery)->sum('cout_achat');

        $vaQuery = Vente::whereDate('date_vente', now());
        if ($stationId) {
            $vaQuery->whereHas('pompe', fn($q) => $q->where('station_id', $stationId));
        }
        $ventesAujourdhui = $vaQuery->sum('prix_total');

        // KPI 2 — Stock disponible par produit
        $stockQuery = Citerne::query();
        if ($stationId) {
            $stockQuery->where('station_id', $stationId);
        }
        $stockTotal = (clone $stockQuery)->sum('stock_actuel');

        $stockParProduit = (clone $stockQuery)->with('produit')
            ->select('produit_id', DB::raw('SUM(stock_actuel) as total_stock'))
            ->groupBy('produit_id')
            ->get();

        // KPI 3 — Citernes
        $citernesTotal = (clone $stockQuery)->count();

        // KPI 4 — Stations actives
        if ($stationId) {
            $stationsActives = Station::find($stationId)?->nom ?? '—';
            $personnelActif = User::where('is_active', true)->where('station_id', $stationId)->count();
        } else {
            $stationsActives = Station::where('is_active', true)->count();
            // KPI 6 — Personnel actif
            $personnelActif = User::where('is_active', true)->count();
        }

        // KPI 5 — Dépenses
        $depensesQuery = Depense::whereBetween('date_depense', [$startDate, $endDate]);
        if ($stationId) {
            $depensesQuery->where('station_id', $stationId);
        }
        $depensesMois = (clone $depensesQuery)->sum('montant');

        // Évolution du CA
        $vpjQuery = Vente::select(
                DB::raw('DATE(date_vente) as date'),
                DB::raw('SUM(prix_total) as total')
            )
            ->whereBetween('date_vente', [$startDate, $endDate]);
        if ($stationId) {
            $vpjQuery->whereHas('pompe', fn($q) => $q->where('station_id', $stationId));
        }
        $ventesParJour = $vpjQuery->groupBy('date')->orderBy('date')->get();

        // Alertes — citernes à stock faible (< 20%)
        $alertesQuery = Citerne::with('produit')
            ->whereColumn('stock_actuel', '<', DB::raw('capacite_max * 0.2'))
            ->where('capacite_max', '>', 0);
        if ($stationId) {
            $alertesQuery->where('station_id', $stationId);
        }
        $alertes = $alertesQuery->get();

        // Bénéfice = Ventes - Dépenses (station)
        $depensesStation = (clone $depensesQuery)->where('source_argent', 'station')->sum('montant');
        $benefice = $chiffreAffaires - $coutAchatTotal - $depensesStation;

        // Dépenses par catégorie
        $depensesCatQuery = Depense::select('category', DB::raw('SUM(montant) as total'))
            ->whereBetween('date_depense', [$startDate, $endDate])
            ->whereNotNull('category');
        if ($stationId) {
            $depensesCatQuery->where('station_id', $stationId);
        }
        $depensesParCategorie = $depensesCatQuery->groupBy('category')->get();

        // Dernières ventes
        $dvQuery = Vente::with(['pompe', 'produit', 'user'])->latest('date_vente');
        if ($stationId) {
            $dvQuery->whereHas('pompe', fn($q) => $q->where('station_id', $stationId));
        }
        $dernieresVentes = $dvQuery->take(5)->get();

        // Dépenses récentes
        $ddQuery = Depense::with('station')->latest('date_depense');
        if ($stationId) {
            $ddQuery->where('station_id', $stationId);
        }
        $dernieresDepenses = $ddQuery->take(5)->get();

        // Approvisionnements récents
        $daQuery = Approvisionnement::with(['citerne.produit', 'fournisseur'])->latest('date_approvisionnement');
        if ($stationId) {
            $daQuery->where('station_id', $stationId);
        }
        $derniersApprovisionnements = $daQuery->take(5)->get();

        // Citernes
        $citernes = Citerne::with('produit')->orderBy('nom')->get();

        $depensesCategoryLabels = Depense::categoryLabels();

        return view('dashboard', compact(
            'chiffreAffaires',
            'coutAchatTotal',
            'ventesAujourdhui',
            'stockTotal',
            'stockParProduit',
            'citernesTotal',
            'stationsActives',
            'depensesMois',
            'benefice',
            'personnelActif',
            'ventesParJour',
            'depensesParCategorie',
            'alertes',
            'dernieresVentes',
            'dernieresDepenses',
            'derniersApprovisionnements',
            'citernes',
            'startDate',
            'endDate',
            'depensesCategoryLabels',
        ));
    }
}
