@extends('adminlte::page')

@section('title', 'Historique des actions')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1><i class="fas fa-history mr-2"></i> Historique des actions</h1>
    </div>
@stop

@section('content')
    {{-- Filtres --}}
    <div class="card card-outline card-primary mb-3">
        <div class="card-body py-2">
            <form action="{{ route('historique.index') }}" method="GET" class="form-inline flex-wrap" style="gap:0.5rem;">
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Rechercher..."
                       value="{{ request('search') }}">
                <select name="action" class="form-control form-control-sm">
                    <option value="">— Toutes les actions —</option>
                    @foreach($actions as $act)
                        <option value="{{ $act }}" {{ request('action') === $act ? 'selected' : '' }}>{{ ucfirst(str_replace('_', ' ', $act)) }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-primary btn-sm">
                    <i class="fas fa-filter mr-1"></i> Filtrer
                </button>
                <a href="{{ route('historique.index') }}" class="btn btn-link btn-sm">Réinitialiser</a>
            </form>
        </div>
    </div>

    {{-- KPIs --}}
    <div class="row">
        <div class="col-xl-4 col-lg-4 col-md-6">
            <div class="kpi-card">
                <div class="kpi-icon kpi-icon-blue"><i class="fas fa-history"></i></div>
                <p class="kpi-label">Actions</p>
                <h3>{{ $nombreActions }}</h3>
                <small class="text-muted">Total sur la sélection</small>
            </div>
        </div>
        <div class="col-xl-4 col-lg-4 col-md-6">
            <div class="kpi-card">
                <div class="kpi-icon kpi-icon-green"><i class="fas fa-calendar-day"></i></div>
                <p class="kpi-label">Aujourd'hui</p>
                <h3>{{ $actionsAujourdhui }}</h3>
                <small class="text-muted">Actions du jour</small>
            </div>
        </div>
        <div class="col-xl-4 col-lg-4 col-md-6">
            <div class="kpi-card">
                <div class="kpi-icon kpi-icon-teal"><i class="fas fa-calendar-week"></i></div>
                <p class="kpi-label">Cette semaine</p>
                <h3>{{ $actionsSemaine }}</h3>
                <small class="text-muted">Depuis lundi</small>
            </div>
        </div>
    </div>

    {{-- Liste des actions --}}
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="card-title"><i class="fas fa-list mr-1"></i> Journal d'activité</h3>
            <span class="badge badge-primary">{{ $nombreActions }} action(s)</span>
        </div>
        <div class="card-body table-responsive p-0">
            <table class="table table-striped table-hover mb-0">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Utilisateur</th>
                        <th>Action</th>
                        <th>Description</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                        <tr>
                            <td>{{ $log->created_at->format('d/m/Y H:i') }}</td>
                            <td>{{ $log->user->name ?? 'Système' }}</td>
                            <td>
                                @php
                                    $badgeClass = match(true) {
                                        str_contains($log->action, 'ajout') || str_contains($log->action, 'cree') => 'success',
                                        str_contains($log->action, 'modif') => 'info',
                                        str_contains($log->action, 'supprim') => 'danger',
                                        str_contains($log->action, 'valide') => 'success',
                                        str_contains($log->action, 'rejete') => 'danger',
                                        str_contains($log->action, 'demande') => 'warning',
                                        default => 'secondary',
                                    };
                                @endphp
                                <span class="badge badge-{{ $badgeClass }}">{{ ucfirst(str_replace('_', ' ', $log->action)) }}</span>
                            </td>
                            <td>{{ $log->description }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">
                                <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                                Aucune action enregistrée.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($logs->hasPages())
            <div class="card-footer">
                {{ $logs->links() }}
            </div>
        @endif
    </div>
@stop
