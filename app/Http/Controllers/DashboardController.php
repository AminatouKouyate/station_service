<?php

namespace App\Http\Controllers;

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

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $startDate = $request->input('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->input('end_date', now()->endOfMonth()->format('Y-m-d'));

        // Pompiste : dashboard limité à ses propres ventes
        if ($user->isPompiste()) {
            return $this->pompisteDashboard($user, $startDate, $endDate);
        }

        // KPI 1 — Chiffre d'affaires
        $chiffreAffaires = Vente::whereBetween('date_vente', [$startDate, $endDate])->sum('prix_total');
        $ventesAujourdhui = Vente::whereDate('date_vente', now())->sum('prix_total');

        // KPI 2 — Stock disponible par produit
        $stockTotal = Citerne::sum('stock_actuel');
        $stockParProduit = Citerne::with('produit')
            ->select('produit_id', DB::raw('SUM(stock_actuel) as total_stock'))
            ->groupBy('produit_id')
            ->get();

        // KPI 3 — Citernes
        $citernesTotal = Citerne::count();

        // KPI 4 — Stations actives
        $stationsActives = Station::where('is_active', true)->count();

        // KPI 5 — Dépenses
        $depensesMois = Depense::whereBetween('date_depense', [$startDate, $endDate])->sum('montant');

        // KPI 6 — Personnel actif
        $personnelActif = User::where('is_active', true)->count();

        // Évolution du CA
        $ventesParJour = Vente::select(
                DB::raw('DATE(date_vente) as date'),
                DB::raw('SUM(prix_total) as total')
            )
            ->whereBetween('date_vente', [$startDate, $endDate])
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Alertes — citernes à stock faible (< 20%)
        $alertes = Citerne::with('produit')
            ->whereColumn('stock_actuel', '<', DB::raw('capacite * 0.2'))
            ->where('capacite', '>', 0)
            ->get();

        // Dernières ventes
        $dernieresVentes = Vente::with(['pompe', 'produit', 'user'])
            ->latest('date_vente')
            ->take(5)
            ->get();

        // Citernes
        $citernes = Citerne::with('produit')->get();

        return view('dashboard', compact(
            'chiffreAffaires',
            'ventesAujourdhui',
            'stockTotal',
            'stockParProduit',
            'citernesTotal',
            'stationsActives',
            'depensesMois',
            'personnelActif',
            'ventesParJour',
            'alertes',
            'dernieresVentes',
            'citernes',
            'startDate',
            'endDate',
        ));
    }

    private function pompisteDashboard(User $user, string $startDate, string $endDate): View
    {
        $mesVentes = Vente::where('user_id', $user->id)
            ->whereBetween('date_vente', [$startDate, $endDate]);

        $chiffreAffaires = $mesVentes->sum('prix_total');
        $ventesAujourdhui = Vente::where('user_id', $user->id)
            ->whereDate('date_vente', now())
            ->sum('prix_total');
        $nombreVentes = $mesVentes->count();

        $ventesParJour = Vente::where('user_id', $user->id)
            ->select(
                DB::raw('DATE(date_vente) as date'),
                DB::raw('SUM(prix_total) as total')
            )
            ->whereBetween('date_vente', [$startDate, $endDate])
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $dernieresVentes = Vente::with(['pompe', 'produit'])
            ->where('user_id', $user->id)
            ->latest('date_vente')
            ->take(10)
            ->get();

        return view('dashboard-pompiste', compact(
            'chiffreAffaires',
            'ventesAujourdhui',
            'nombreVentes',
            'ventesParJour',
            'dernieresVentes',
            'startDate',
            'endDate',
        ));
    }
}
