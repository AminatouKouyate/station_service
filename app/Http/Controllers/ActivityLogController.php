<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Contrôleur de l'historique — affiche le journal d'activité avec filtres de recherche. */
class ActivityLogController extends Controller
{
    /** Liste paginée des logs d'activité avec filtres par recherche et par type d'action. */
    public function index(Request $request): View
    {
        $query = ActivityLog::with('user')->latest();

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('description', 'like', "%{$search}%")
                  ->orWhere('action', 'like', "%{$search}%")
                  ->orWhereHas('user', fn($q2) => $q2->where('name', 'like', "%{$search}%"));
            });
        }

        if ($action = $request->input('action')) {
            $query->where('action', $action);
        }

        // KPIs (sur l'ensemble filtré, avant pagination)
        $nombreActions = (clone $query)->count();
        $actionsAujourdhui = (clone $query)->whereDate('created_at', today())->count();
        $actionsSemaine = (clone $query)->where('created_at', '>=', now()->startOfWeek())->count();

        $logs = $query->paginate(20)->withQueryString();

        $actions = ActivityLog::distinct()->pluck('action')->filter()->values();

        return view('historique.index', compact(
            'logs',
            'actions',
            'nombreActions',
            'actionsAujourdhui',
            'actionsSemaine'
        ));
    }
}
