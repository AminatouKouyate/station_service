<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Approvisionnement;
use App\Models\Citerne;
use App\Models\Depense;
use App\Models\Station;
use App\Models\User;
use App\Models\Vente;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/** Contrôleur du tableau de bord Admin — vue globale de toutes les stations sans filtre. */
class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $startDate = $request->input('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->input('end_date', now()->endOfMonth()->format('Y-m-d'));

        // KPIs — sans filtre de station (l'admin voit tout)
        $chiffreAffaires = Vente::whereBetween('date_vente', [$startDate, $endDate])->sum('prix_total');
        $ventesAujourdhui = Vente::whereDate('date_vente', now())->sum('prix_total');

        $stockTotal = Citerne::sum('stock_actuel');
        $stockParProduit = Citerne::with('produit')
            ->select('produit_id', DB::raw('SUM(stock_actuel) as total_stock'))
            ->groupBy('produit_id')
            ->get();

        $citernesTotal = Citerne::count();
        $stationsActives = Station::where('is_active', true)->count();
        $personnelActif = User::where('is_active', true)->count();

        $depensesMois = Depense::whereBetween('date_depense', [$startDate, $endDate])->sum('montant');
        $depensesStation = Depense::whereBetween('date_depense', [$startDate, $endDate])->where('source_argent', 'station')->sum('montant');
        $benefice = $chiffreAffaires - $depensesStation;

        // Dépenses par catégorie
        $depensesParCategorie = Depense::select('category', DB::raw('SUM(montant) as total'))
            ->whereBetween('date_depense', [$startDate, $endDate])
            ->whereNotNull('category')
            ->groupBy('category')
            ->get();

        // Évolution du CA
        $ventesParJour = Vente::select(
                DB::raw('DATE(date_vente) as date'),
                DB::raw('SUM(prix_total) as total')
            )
            ->whereBetween('date_vente', [$startDate, $endDate])
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Alertes
        $alertes = Citerne::with('produit')
            ->whereColumn('stock_actuel', '<', DB::raw('capacite_max * 0.2'))
            ->where('capacite_max', '>', 0)
            ->get();

        // Dernières ventes
        $dernieresVentes = Vente::with(['pompe.station', 'produit', 'user'])->latest('date_vente')->take(5)->get();

        // Dépenses récentes
        $dernieresDepenses = Depense::with('station')->latest('date_depense')->take(5)->get();

        // Approvisionnements récents
        $derniersApprovisionnements = Approvisionnement::with(['citerne.produit', 'fournisseur'])
            ->latest('date_approvisionnement')->take(5)->get();

        // Citernes
        $citernes = Citerne::with('produit')->get();

        $depensesCategoryLabels = Depense::categoryLabels();

        return view('admin.dashboard', compact(
            'chiffreAffaires',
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
