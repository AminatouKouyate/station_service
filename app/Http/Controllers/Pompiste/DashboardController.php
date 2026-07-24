<?php

namespace App\Http\Controllers\Pompiste;

use App\Http\Controllers\Controller;
use App\Models\Vente;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/** Contrôleur du tableau de bord Pompiste — vue limitée aux ventes personnelles du pompiste. */
class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $startDate = $request->input('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->input('end_date', now()->endOfMonth()->format('Y-m-d'));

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

        return view('pompiste.dashboard', compact(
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
