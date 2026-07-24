<?php

namespace App\Http\Controllers;

use App\Models\Approvisionnement;
use App\Models\Depense;
use App\Models\Produit;
use App\Models\Station;
use App\Models\Vente;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;

/** Contrôleur des rapports — génère les statistiques et indicateurs financiers par période et par station. */
class RapportController extends Controller
{
    /** Génère le rapport complet : ventes, achats, dépenses, bénéfice, statistiques par produit et graphiques. */
    public function index(Request $request): View
    {
        $user = $request->user();
        $isAdmin = $user->isAdmin();

        // Période par défaut : ce mois
        $startDate = $request->input('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->input('end_date', now()->endOfMonth()->format('Y-m-d'));

        // Filtre station : l'admin peut choisir n'importe quelle station, les autres voient la leur
        $stations = $isAdmin ? Station::where('is_active', true)->orderBy('nom')->get() : collect();
        $selectedStationId = $isAdmin ? $request->input('station_id') : $user->station_id;

        // Ventes totales
        $vtQuery = Vente::whereBetween('created_at', [$startDate, $endDate]);
        if ($selectedStationId) {
            $vtQuery->where('station_id', $selectedStationId);
        }
        $ventesTotales = $vtQuery->sum('prix_total');
        $quantiteVendue = (clone $vtQuery)->sum('quantite');

        // Achats totaux (approvisionnements)
        $aaQuery = Approvisionnement::whereBetween('created_at', [$startDate, $endDate]);
        if ($selectedStationId) {
            $aaQuery->where('station_id', $selectedStationId);
        }
        $achatsTotaux = $aaQuery->sum('prix_total');

        // Dépenses totales
        $dtQuery = Depense::whereBetween('date_depense', [$startDate, $endDate]);
        if ($selectedStationId) {
            $dtQuery->where('station_id', $selectedStationId);
        }
        $depensesTotales = $dtQuery->sum('montant');

        // Bénéfice = cout de vente (prix_total) - cout d'achat (ventes.cout_achat)
        // (le cout d'achat provient des approvisionnements et est stocké sur chaque vente)
        $benefice = (clone $vtQuery)->sum('prix_total') - (clone $vtQuery)->sum('cout_achat');

        // Stock restant total
        $stockRestant = Produit::sum('stock');

        // Produit le plus vendu
        $produitPlusVenduQuery = Vente::select('produit_id', DB::raw('SUM(quantite) as total_quantite'))
            ->whereBetween('created_at', [$startDate, $endDate]);
        if ($selectedStationId) {
            $produitPlusVenduQuery->where('station_id', $selectedStationId);
        }
        $produitPlusVendu = $produitPlusVenduQuery
            ->groupBy('produit_id')
            ->with('produit')
            ->orderBy('total_quantite', 'desc')
            ->first();

        // Ventes journalières (derniers 30 jours)
        $vjQuery = Vente::select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('SUM(prix_total) as total_montant'),
                DB::raw('SUM(quantite) as total_quantite')
            )
            ->whereBetween('created_at', [now()->subDays(30), now()]);
        if ($selectedStationId) {
            $vjQuery->where('station_id', $selectedStationId);
        }
        $ventesJournalieres = $vjQuery->groupBy('date')->orderBy('date')->get();

        // Ventes mensuelles (derniers 12 mois)
        $vmQuery = Vente::select(
                DB::raw('EXTRACT(YEAR FROM created_at) as annee'),
                DB::raw('EXTRACT(MONTH FROM created_at) as mois'),
                DB::raw('SUM(prix_total) as total_montant'),
                DB::raw('SUM(quantite) as total_quantite')
            )
            ->whereBetween('created_at', [now()->subMonths(12), now()]);
        if ($selectedStationId) {
            $vmQuery->where('station_id', $selectedStationId);
        }
        $ventesMensuelles = $vmQuery
            ->groupBy('annee', 'mois')
            ->orderBy('annee', 'desc')
            ->orderBy('mois', 'desc')
            ->get();

        // Statistiques par produit
        $statsProduits = Produit::all()->map(function ($produit) use ($startDate, $endDate, $selectedStationId) {
            $ventes = Vente::where('produit_id', $produit->id)
                ->whereBetween('created_at', [$startDate, $endDate]);

            if ($selectedStationId) {
                $ventes->where('station_id', $selectedStationId);
            }

            $ventesQuantite = (clone $ventes)->sum('quantite');
            $ventesMontant = (clone $ventes)->sum('prix_total');
            $coutAchat = (clone $ventes)->sum('cout_achat');

            return [
                'nom' => $produit->nom,
                'stock' => $produit->stock,
                'ventes_quantite' => $ventesQuantite,
                'ventes_montant' => $ventesMontant,
                'ventes_cout_achat' => $coutAchat,
                'ventes_benefice' => $ventesMontant - $coutAchat,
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
            'endDate',
            'isAdmin',
            'stations',
            'selectedStationId'
        ));
    }
}
