<?php

namespace App\Services;

use App\Models\Vente;
use App\Models\Depense;
use App\Models\Approvisionnement;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;

/**
 * Service de Rapports & Recettes.
 * Génère les rapports journaliers, mensuels, etc.
 */
class ReportService
{
    /**
     * Obtenir le rapport journalier d'une station.
     * IMPORTANT: éviter de charger toutes les lignes -> on agrège en SQL.
     */
    public function getDailyReport(int $stationId, Carbon $date)
    {
        $cacheKey = "report:daily:station={$stationId}:date={$date->format('Y-m-d')}";

        return Cache::remember($cacheKey, now()->addMinutes(30), function () use ($stationId, $date) {
            $dateStr = $date->format('Y-m-d');

            // Totaux ventes (SQL)
            $ventesAgg = Vente::where('station_id', $stationId)
                ->whereDate('date_vente', $dateStr);

            $totalVentes = (clone $ventesAgg)->sum('prix_total');
            $ventesCount = (clone $ventesAgg)->count();
            $ventesQuantite = (clone $ventesAgg)->sum('quantite');

            // Totaux depenses (SQL)
            $depensesAgg = Depense::where('station_id', $stationId)
                ->whereDate('date', $dateStr);

            $totalDepenses = (clone $depensesAgg)->sum('montant');
            $benefice = $totalVentes - $totalDepenses;

            // Détails par produit (SQL + eager nom)
            $detailsVentesRows = Vente::query()
                ->selectRaw('produit_id, SUM(quantite) as quantite_sum, SUM(prix_total) as montant_sum')
                ->where('station_id', $stationId)
                ->whereDate('date_vente', $dateStr)
                ->groupBy('produit_id')
                ->get();

            $detailsVentes = $detailsVentesRows->map(function ($row) {
                $produit = $row->produit_id ? \App\Models\Produit::find($row->produit_id) : null;

                return [
                    'produit' => $produit?->nom,
                    'quantite' => (float) $row->quantite_sum,
                    'montant' => (float) $row->montant_sum,
                ];
            });

            // Détails par catégorie (SQL)
            $detailsDepensesRows = Depense::query()
                ->selectRaw('category, SUM(montant) as montant_sum')
                ->where('station_id', $stationId)
                ->whereDate('date', $dateStr)
                ->groupBy('category')
                ->get();

            $detailsDepenses = $detailsDepensesRows->map(fn($row) => [
                'category' => $row->category,
                'montant' => (float) $row->montant_sum,
            ]);

            return [
                'date' => $dateStr,
                'station_id' => $stationId,
                'ventes_count' => $ventesCount,
                'ventes_quantite' => $ventesQuantite,
                'total_ventes' => $totalVentes,
                'total_depenses' => $totalDepenses,
                'benefice' => $benefice,
                'details_ventes' => $detailsVentes,
                'details_depenses' => $detailsDepenses,
            ];
        });
    }

    /**
     * Obtenir le rapport mensuel.
     * IMPORTANT: ne pas faire ->get() sur toutes les lignes.
     */
    public function getMonthlyReport(int $stationId, int $year, int $month)
    {
        $startDate = Carbon::createFromDate($year, $month, 1)->startOfMonth();
        $endDate = $startDate->clone()->endOfMonth();

        $ventesQuery = Vente::where('station_id', $stationId)
            ->whereBetween('date_vente', [$startDate, $endDate]);

        $depensesQuery = Depense::where('station_id', $stationId)
            ->whereBetween('date', [$startDate, $endDate]);

        $totalVentes = (clone $ventesQuery)->sum('prix_total');
        $totalDepenses = (clone $depensesQuery)->sum('montant');

        // Nombre de jours avec ventes
        $joursAvecVentes = (clone $ventesQuery)
            ->selectRaw('COUNT(DISTINCT date_vente) as nb')
            ->value('nb');

        $nombre_jours = (int) ($joursAvecVentes ?? 0);

        return [
            'period' => "{$year}-{$month}",
            'start_date' => $startDate->format('Y-m-d'),
            'end_date' => $endDate->format('Y-m-d'),
            'total_ventes' => $totalVentes,
            'total_depenses' => $totalDepenses,
            'benefice_net' => $totalVentes - $totalDepenses,
            'nombre_jours' => $nombre_jours,
            'ventes_par_jour' => $nombre_jours > 0 ? ($totalVentes / $nombre_jours) : 0,
            'depenses_par_jour' => $totalDepenses / 30, // Approximation
        ];
    }

    /**
     * Rapport des approvisionnements validés.
     */
    public function getApprovisionnementReport(int $stationId, Carbon $startDate = null, Carbon $endDate = null)
    {
        $query = Approvisionnement::where('station_id', $stationId)
            ->where('statut', Approvisionnement::STATUT_VALIDE);

        if ($startDate) {
            $query->whereDate('date_approvisionnement', '>=', $startDate);
        }

        if ($endDate) {
            $query->whereDate('date_approvisionnement', '<=', $endDate);
        }

        // Totaux SQL
        $total_appros = (clone $query)->count();
        $total_quantite = (clone $query)->sum('quantite');
        $total_montant = (clone $query)->sum('prix_total');

        $cout_moyen_litre = $total_quantite > 0
            ? ($total_montant / $total_quantite)
            : 0;

        // Détails par fournisseur SQL
        $parFournisseurRows = (clone $query)
            ->selectRaw('fournisseur_id, SUM(quantite) as quantite_sum, SUM(prix_total) as montant_sum')
            ->groupBy('fournisseur_id')
            ->get();

        $par_fournisseur = $parFournisseurRows->map(function ($row) {
            $fournisseur = $row->fournisseur_id ? \App\Models\Fournisseur::find($row->fournisseur_id) : null;

            return [
                'fournisseur' => $fournisseur?->nom,
                'quantite' => (float) $row->quantite_sum,
                'montant' => (float) $row->montant_sum,
            ];
        });

        return [
            'total_appros' => $total_appros,
            'total_quantite' => $total_quantite,
            'total_montant' => $total_montant,
            'cout_moyen_litre' => $cout_moyen_litre,
            'par_fournisseur' => $par_fournisseur,
        ];
    }

    /**
     * Comparaison journalière vs objectif.
     */
    public function getDailyComparison(int $stationId, Carbon $date, float $targetRevenue = 0)
    {
        $report = $this->getDailyReport($stationId, $date);
        $actualRevenue = $report['total_ventes'];

        return array_merge($report, [
            'target_revenue' => $targetRevenue,
            'variance' => $actualRevenue - $targetRevenue,
            'variance_percent' => $targetRevenue > 0
                ? (($actualRevenue - $targetRevenue) / $targetRevenue) * 100
                : 0,
        ]);
    }
}
