<?php

namespace App\Http\Controllers;

use App\Models\Approvisionnement;
use App\Models\Depense;
use App\Models\Produit;
use App\Models\Vente;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;

class RapportController extends Controller
{
    public function index(Request $request): View
    {
        // Période par défaut : ce mois
        $startDate = $request->input('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->input('end_date', now()->endOfMonth()->format('Y-m-d'));

        // Ventes totales
        $ventesTotales = Vente::whereBetween('created_at', [$startDate, $endDate])->sum('prix_total');
        $quantiteVendue = Vente::whereBetween('created_at', [$startDate, $endDate])->sum('quantite'); // Assumes 'quantite' is correct

        // Achats totaux (approvisionnements)
        $achatsTotaux = Approvisionnement::whereBetween('created_at', [$startDate, $endDate])->sum('prix_total');

        // Dépenses totales
        $depensesTotales = Depense::whereBetween('date_depense', [$startDate, $endDate])->sum('montant');

        // Bénéfice
        $benefice = $ventesTotales - $achatsTotaux - $depensesTotales;

        // Stock restant total
        $stockRestant = Produit::sum('stock');

        // Produit le plus vendu
        $produitPlusVendu = Vente::select('produit_id', DB::raw('SUM(quantite) as total_quantite'))
            ->whereBetween('created_at', [$startDate, $endDate])
            ->groupBy('produit_id')
            ->with('produit')
            ->orderBy('total_quantite', 'desc')
            ->first();

        // Ventes journalières (derniers 30 jours)
        $ventesJournalieres = Vente::select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('SUM(prix_total) as total_montant'),
                DB::raw('SUM(quantite) as total_quantite')
            )
            ->whereBetween('created_at', [now()->subDays(30), now()])
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Ventes mensuelles (derniers 12 mois)
        $ventesMensuelles = Vente::select(
                DB::raw('EXTRACT(YEAR FROM created_at) as annee'),
                DB::raw('EXTRACT(MONTH FROM created_at) as mois'),
                DB::raw('SUM(prix_total) as total_montant'),
                DB::raw('SUM(quantite) as total_quantite')
            )
            ->whereBetween('created_at', [now()->subMonths(12), now()])
            ->groupBy('annee', 'mois')
            ->orderBy('annee', 'desc')
            ->orderBy('mois', 'desc')
            ->get();

        // Statistiques par produit
        $statsProduits = Produit::with(['citernes.pompes.ventes' => function($query) use ($startDate, $endDate) {
            $query->whereBetween('created_at', [$startDate, $endDate]);
        }])->get()->map(function($produit) {
            $ventes = $produit->citernes->flatMap->pompes->flatMap->ventes;
            return [
                'nom' => $produit->nom,
                'stock' => $produit->stock,
                'ventes_quantite' => $ventes->sum('quantite'),
                'ventes_montant' => $ventes->sum('prix_total'),
            ];
        });

        return view('rapports.index', compact(
            'ventesTotales',
            'quantiteVendue',
            'achatsTotaux',
            'depensesTotales',
            'benefice',
            'stockRestant',
            'produitPlusVendu',
            'ventesJournalieres',
            'ventesMensuelles',
            'statsProduits',
            'startDate',
            'endDate'
        ));
    }
}
