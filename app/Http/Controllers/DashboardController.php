<?php

namespace App\Http\Controllers;

use App\Models\Approvisionnement;
use App\Models\Citerne;
use App\Models\Client;
use App\Models\Depense;
use App\Models\Fournisseur;
use App\Models\Produit;
use App\Models\Station;
use App\Models\StationProduit;
use App\Models\User;
use App\Models\Vente;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/** Contrôleur du tableau de bord — redirige vers le dashboard adapté selon le rôle de l'utilisateur. */
class DashboardController extends Controller
{
    /** Point d'entrée — détermine le rôle et affiche le dashboard correspondant. */
    public function index(Request $request): View
    {
        $user = $request->user();
        $startDate = $request->input('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->input('end_date', now()->endOfMonth()->format('Y-m-d'));

        return match (true) {
            $user->isPompiste() => $this->pompisteDashboard($user, $startDate, $endDate),
            $user->isComptable() => $this->comptableDashboard($user, $startDate, $endDate),
            default => $this->adminGerantDashboard($user, $startDate, $endDate),
        };
    }

    /** Dashboard Admin/Gérant — vue complète avec KPIs, graphiques, alertes et activité récente. */
    private function adminGerantDashboard(User $user, string $startDate, string $endDate): View
    {
        $stationId = $user->station_id;
        $isAdmin = $user->isAdmin();
        $isGerant = $user->isGerant();

        // KPI 1 — Chiffre d'affaires
        $caQuery = Vente::whereBetween('date_vente', [$startDate, $endDate]);
        if (!$isAdmin && $stationId) {
            $caQuery->where('station_id', $stationId);
        }
        $chiffreAffaires = $caQuery->sum('prix_total');
        $coutAchatTotal = (clone $caQuery)->sum('cout_achat');

        $vaQuery = Vente::whereDate('date_vente', now());
        if (!$isAdmin && $stationId) {
            $vaQuery->where('station_id', $stationId);
        }
        $ventesAujourdhui = $vaQuery->sum('prix_total');

        // KPI 2 — Stock disponible par produit
        $stockQuery = StationProduit::query();
        if (!$isAdmin && $stationId) {
            $stockQuery->where('station_id', $stationId);
        }
        $stockTotal = (clone $stockQuery)->sum('stock');

        $stockParProduit = (clone $stockQuery)->with('produit')
            ->select('produit_id', DB::raw('SUM(stock) as total_stock'))
            ->groupBy('produit_id')
            ->get();

        // KPI 3 — Citernes (admin uniquement, pas le gérant)
        $citernesTotal = 0;
        $citernes = collect();
        if (!$isGerant) {
            $citernesTotal = Citerne::count();
            $citernes = Citerne::with('produit')->get();
        }

        // KPI 3bis - Voyages citerne sur la periode
        $voyagesTotal = 0;
        $voyagesRecettes = 0;
        $voyagesDepenses = 0;
        $voyagesBenefice = 0;
        $voyages = collect();
        if (!$isGerant) {
            $voyages = Vente::with(['citerne', 'user'])
                ->venteCiterne()
                ->whereBetween(DB::raw('COALESCE(date_depart, date_vente)'), [$startDate, $endDate])
                ->orderByDesc(DB::raw('COALESCE(date_depart, date_vente)'))
                ->get();

            $voyages->each(function ($voyage) {
                $voyage->total_depenses = (float) $voyage->depensesVoyage()->sum('montant');
                $voyage->benefice_net = (float) $voyage->prix_total - $voyage->total_depenses;
            });

            $voyagesTotal = $voyages->count();
            $voyagesRecettes = (float) $voyages->sum('prix_total');
            $voyagesDepenses = (float) $voyages->sum('total_depenses');
            $voyagesBenefice = $voyagesRecettes - $voyagesDepenses;
        }

        // KPI 4 — Stations actives
        if (!$isAdmin && $stationId) {
            $stationsActives = Station::find($stationId)?->nom ?? '—';
            $personnelActif = User::where('is_active', true)->where('station_id', $stationId)->count();
        } else {
            $stationsActives = Station::where('is_active', true)->count();
            $personnelActif = User::where('is_active', true)->count();
        }

        // KPI 5 — Dépenses (seules celles source=station déduites du CA)
        $depensesQuery = Depense::whereBetween('date_depense', [$startDate, $endDate]);
        if (!$isAdmin && $stationId) {
            $depensesQuery->where('station_id', $stationId);
        }
        $depensesMois = $depensesQuery->sum('montant');

        // Dépenses station uniquement (pour le calcul du bénéfice)
        $depensesStationQuery = Depense::whereBetween('date_depense', [$startDate, $endDate])
            ->where('source_argent', 'station');
        if (!$isAdmin && $stationId) {
            $depensesStationQuery->where('station_id', $stationId);
        }
        $depensesStation = $depensesStationQuery->sum('montant');

        // Évolution du CA
        $vpjQuery = Vente::select(
                DB::raw('DATE(date_vente) as date'),
                DB::raw('SUM(prix_total) as total')
            )
            ->whereBetween('date_vente', [$startDate, $endDate]);
        if (!$isAdmin && $stationId) {
            $vpjQuery->where('station_id', $stationId);
        }
        $ventesParJour = $vpjQuery->groupBy('date')->orderBy('date')->get();

        // Alertes — stock faible
        $alertesQuery = StationProduit::with(['station', 'produit'])
            ->where('stock', '<', 500)
            ->where('stock', '>', 0);
        if (!$isAdmin && $stationId) {
            $alertesQuery->where('station_id', $stationId);
        }
        $alertesStock = $alertesQuery->get();

        // Alertes — approvisionnements en attente
        $approEnAttente = Approvisionnement::with(['station', 'produit'])
            ->where('statut', 'en_attente');
        if (!$isAdmin && $stationId) {
            $approEnAttente->where('station_id', $stationId);
        }
        $alertesAppro = $approEnAttente->get();

        // Fusionner les alertes
        $alertes = collect();
        foreach ($alertesStock as $a) {
            $alertes->push((object)[
                'type' => 'stock_faible',
                'message' => ($a->produit->nom ?? 'Produit') . ' — ' . ($a->station->nom ?? 'Station') . ' : ' . number_format($a->stock, 0, ',', ' ') . ' L restants',
            ]);
        }
        foreach ($alertesAppro as $a) {
            $alertes->push((object)[
                'type' => 'appro_en_attente',
                'message' => 'Approvisionnement en attente : ' . ($a->produit->nom ?? 'Produit') . ' — ' . ($a->station->nom ?? 'Station') . ' (' . number_format($a->quantite, 0, ',', ' ') . ' L)',
            ]);
        }

        // Achats (approvisionnements validés uniquement)
        $achatsQuery = Approvisionnement::where('statut', 'valide')
            ->whereBetween('date_approvisionnement', [$startDate, $endDate]);
        if (!$isAdmin && $stationId) {
            $achatsQuery->where('station_id', $stationId);
        }
        $achatsTotaux = $achatsQuery->sum('prix_total');

        // Bénéfice = Recettes - Dépenses (station uniquement)
        $benefice = $chiffreAffaires - $coutAchatTotal - $depensesStation;

        // Dépenses par catégorie
        $depensesCatQuery = Depense::select('category', DB::raw('SUM(montant) as total'))
            ->whereBetween('date_depense', [$startDate, $endDate])
            ->whereNotNull('category');
        if (!$isAdmin && $stationId) {
            $depensesCatQuery->where('station_id', $stationId);
        }
        $depensesParCategorie = $depensesCatQuery->groupBy('category')->get();

        // Dernières ventes
        $dvQuery = Vente::with(['pompe.station', 'produit', 'user'])->latest('date_vente');
        if (!$isAdmin && $stationId) {
            $dvQuery->where('station_id', $stationId);
        }
        $dernieresVentes = $dvQuery->take(5)->get();

        // Dépenses récentes
        $ddQuery = Depense::with('station')->latest('date_depense');
        if (!$isAdmin && $stationId) {
            $ddQuery->where('station_id', $stationId);
        }
        $dernieresDepenses = $ddQuery->take(5)->get();

        // Approvisionnements récents (gérant : masquer les montants)
        $daQuery = Approvisionnement::with(['produit', 'fournisseur', 'station'])->latest('date_approvisionnement');
        if (!$isAdmin && $stationId) {
            $daQuery->where('station_id', $stationId);
        }
        $derniersApprovisionnements = $daQuery->take(5)->get();

        $depensesCategoryLabels = Depense::categoryLabels();

        return view('dashboard', compact(
            'user',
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
            'voyages',
            'voyagesTotal',
            'voyagesRecettes',
            'voyagesDepenses',
            'voyagesBenefice',
            'startDate',
            'endDate',
            'depensesCategoryLabels',
        ));
    }

    /** Dashboard Pompiste — vue limitée aux ventes personnelles, stock et clients. */
    private function pompisteDashboard(User $user, string $startDate, string $endDate): View
    {
        $stationId = $user->station_id;

        // Mes ventes
        $mesVentes = Vente::where('user_id', $user->id)
            ->whereBetween('date_vente', [$startDate, $endDate]);

        $chiffreAffaires = $mesVentes->sum('prix_total');
        $ventesAujourdhui = Vente::where('user_id', $user->id)
            ->whereDate('date_vente', now())
            ->sum('prix_total');
        $nombreVentes = (clone $mesVentes)->count();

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

        // Stock de la station
        $stockQuery = StationProduit::query();
        if ($stationId) {
            $stockQuery->where('station_id', $stationId);
        }
        $stockTotal = (clone $stockQuery)->sum('stock');

        $stockParProduit = (clone $stockQuery)->with('produit')
            ->select('produit_id', DB::raw('SUM(stock) as total_stock'))
            ->groupBy('produit_id')
            ->get();

        // Alertes stock
        $alertesQuery = StationProduit::with(['station', 'produit'])
            ->where('stock', '<', 500)
            ->where('stock', '>', 0);
        if ($stationId) {
            $alertesQuery->where('station_id', $stationId);
        }
        $alertes = $alertesQuery->get();

        // Clients
        $nombreClients = Client::count();
        $derniersClients = Client::latest()->take(5)->get();

        return view('dashboard-pompiste', compact(
            'chiffreAffaires',
            'ventesAujourdhui',
            'nombreVentes',
            'ventesParJour',
            'dernieresVentes',
            'stockTotal',
            'stockParProduit',
            'alertes',
            'nombreClients',
            'derniersClients',
            'startDate',
            'endDate',
        ));
    }

    /** Dashboard Comptable — vue financière avec recettes, dépenses, bénéfice et alertes. */
    private function comptableDashboard(User $user, string $startDate, string $endDate): View
    {
        $stationId = $user->station_id;
        $cacheKey = "dashboard_comptable_{$stationId}_{$startDate}_{$endDate}";

        $data = Cache::remember($cacheKey, now()->addMinutes(5), function () use ($stationId, $startDate, $endDate) {
            // 1 requête — Recettes + évolution CA
            $ventesBase = Vente::whereBetween('date_vente', [$startDate, $endDate])
                ->when($stationId, fn($q) => $q->where('station_id', $stationId));

            $recettesTotales = (clone $ventesBase)->sum('prix_total');
            $coutAchatTotal = (clone $ventesBase)->sum('cout_achat');

            $ventesParJour = (clone $ventesBase)
                ->select(DB::raw('DATE(date_vente) as date'), DB::raw('SUM(prix_total) as total'))
                ->groupBy('date')->orderBy('date')->get();

            // 1 requête — Dépenses totales + par station + par catégorie
            $depensesAgg = Depense::whereBetween('date_depense', [$startDate, $endDate])
                ->when($stationId, fn($q) => $q->where('station_id', $stationId))
                ->select(
                    DB::raw('SUM(montant) as total'),
                    DB::raw("SUM(CASE WHEN source_argent = 'station' THEN montant ELSE 0 END) as total_station"),
                )
                ->first();

            $depensesTotales = (float) ($depensesAgg->total ?? 0);
            $depensesStation = (float) ($depensesAgg->total_station ?? 0);

            $depensesParCategorie = Depense::select('category', DB::raw('SUM(montant) as total'))
                ->whereBetween('date_depense', [$startDate, $endDate])
                ->when($stationId, fn($q) => $q->where('station_id', $stationId))
                ->whereNotNull('category')
                ->groupBy('category')->get();

            // 1 requête — Achats
            $achatsTotaux = Approvisionnement::where('statut', 'valide')
                ->whereBetween('date_approvisionnement', [$startDate, $endDate])
                ->when($stationId, fn($q) => $q->where('station_id', $stationId))
                ->sum('prix_total');

            $benefice = $recettesTotales - $coutAchatTotal - $depensesStation;

            // 1 requête — Stock par produit (inclut le total)
            $stockParProduit = StationProduit::with('produit')
                ->when($stationId, fn($q) => $q->where('station_id', $stationId))
                ->select('produit_id', DB::raw('SUM(stock) as total_stock'))
                ->groupBy('produit_id')->get();

            $stockTotal = $stockParProduit->sum('total_stock');

            // 1 requête — Alertes stock
            $alertesStock = StationProduit::with(['station:id,nom', 'produit:id,nom'])
                ->where('stock', '<', 500)->where('stock', '>', 0)
                ->when($stationId, fn($q) => $q->where('station_id', $stationId))
                ->get();

            // 1 requête — Alertes appro
            $alertesAppro = Approvisionnement::with(['station:id,nom', 'produit:id,nom'])
                ->where('statut', 'en_attente')
                ->when($stationId, fn($q) => $q->where('station_id', $stationId))
                ->get();

            $alertes = collect();
            foreach ($alertesStock as $a) {
                $alertes->push((object)[
                    'type' => 'stock_faible',
                    'message' => ($a->produit->nom ?? 'Produit') . ' — ' . ($a->station->nom ?? 'Station') . ' : ' . number_format($a->stock, 0, ',', ' ') . ' L restants',
                ]);
            }
            foreach ($alertesAppro as $a) {
                $alertes->push((object)[
                    'type' => 'appro_en_attente',
                    'message' => 'Approvisionnement en attente : ' . ($a->produit->nom ?? 'Produit') . ' — ' . ($a->station->nom ?? 'Station') . ' (' . number_format($a->quantite, 0, ',', ' ') . ' L)',
                ]);
            }

            return compact(
                'recettesTotales', 'coutAchatTotal', 'depensesTotales', 'achatsTotaux', 'benefice',
                'stockTotal', 'stockParProduit', 'depensesParCategorie',
                'ventesParJour', 'alertes',
            );
        });

        $depensesCategoryLabels = Depense::categoryLabels();

        return view('dashboard-comptable', array_merge($data, compact(
            'startDate', 'endDate', 'depensesCategoryLabels',
        )));
    }
}
