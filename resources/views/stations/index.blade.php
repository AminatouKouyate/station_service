@extends('adminlte::page')

@section('title', 'Stations')

@section('css')
    @vite('resources/css/dashboard.css')
@stop

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1><i class="fas fa-building mr-2"></i> Gestion des Stations</h1>
        <a href="{{ route('stations.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Ajouter une Station
        </a>
    </div>
@stop

@section('content')
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <button type="button" class="close" data-dismiss="alert">&times;</button>
            {{ session('success') }}
        </div>
    @endif

    {{-- Tableau de bord d'ensemble --}}
    <div class="row">
        <div class="col-xl-3 col-lg-4 col-md-6">
            <div class="kpi-card">
                <div class="kpi-icon kpi-icon-purple"><i class="fas fa-building"></i></div>
                <p class="kpi-label">Stations</p>
                <h3>{{ $totalStations }}</h3>
                <small class="text-muted">{{ $stationsActives }} active(s)</small>
            </div>
        </div>
        <div class="col-xl-3 col-lg-4 col-md-6">
            <div class="kpi-card">
                <div class="kpi-icon kpi-icon-blue"><i class="fas fa-gas-pump"></i></div>
                <p class="kpi-label">Pompes</p>
                <h3>{{ $totalPompes }}</h3>
                <small class="text-muted">Toutes stations</small>
            </div>
        </div>
        <div class="col-xl-3 col-lg-4 col-md-6">
            <div class="kpi-card">
                <div class="kpi-icon kpi-icon-green"><i class="fas fa-cash-register"></i></div>
                <p class="kpi-label">Ventes du mois</p>
                <h3>{{ number_format($ventesMois, 0, ',', ' ') }} <span class="kpi-unit">FCFA</span></h3>
                <small class="text-muted">Mois en cours</small>
            </div>
        </div>
        @can('view_prix_achat')
        <div class="col-xl-3 col-lg-4 col-md-6">
            <div class="kpi-card">
                <div class="kpi-icon kpi-icon-teal"><i class="fas fa-chart-line"></i></div>
                <p class="kpi-label">Bénéfice du mois</p>
                <h3 class="{{ $beneficeMois >= 0 ? 'text-success' : 'text-danger' }}">{{ number_format($beneficeMois, 0, ',', ' ') }} <span class="kpi-unit">FCFA</span></h3>
                <small class="text-muted">Ventes − dépenses</small>
            </div>
        </div>
        @else
        <div class="col-xl-3 col-lg-4 col-md-6">
            <div class="kpi-card">
                <div class="kpi-icon kpi-icon-orange"><i class="fas fa-boxes"></i></div>
                <p class="kpi-label">Stock disponible</p>
                <h3>{{ number_format($stockTotal, 0, ',', ' ') }} <span class="kpi-unit">L</span></h3>
                <small class="text-muted">Toutes stations</small>
            </div>
        </div>
        @endcan
    </div>

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="card-title"><i class="fas fa-list mr-1"></i> Liste des stations</h3>
            <form action="{{ route('stations.index') }}" method="GET" class="form-inline">
                <div class="input-group">
                    <input type="text" name="search" class="form-control form-control-sm" placeholder="Rechercher une station..."
                           value="{{ request('search') }}">
                    <div class="input-group-append">
                        <button type="submit" class="btn btn-primary btn-sm">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </div>
            </form>
        </div>
        <div class="card-body table-responsive p-0">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Adresse</th>
                        <th>Téléphone</th>
                        <th>Pompes</th>
                        <th class="text-right">Ventes (mois)</th>
                        <th>Statut</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($stations as $station)
                        <tr>
                            <td class="font-weight-bold">{{ $station->nom }}</td>
                            <td>{{ $station->adresse ?? '—' }}</td>
                            <td>{{ $station->telephone ?? '—' }}</td>
                            <td><span class="badge badge-primary">{{ $station->pompes_count }}</span></td>
                            <td class="text-right font-weight-bold text-success">{{ number_format($ventesParStation[$station->id] ?? 0, 0, ',', ' ') }} FCFA</td>
                            <td>
                                @if($station->is_active)
                                    <span class="badge badge-status badge-disponible">Active</span>
                                @else
                                    <span class="badge badge-status badge-en-entretien">Inactive</span>
                                @endif
                            </td>
                            <td class="text-right text-nowrap">
                                <x-action-buttons
                                    :showRoute="route('stations.show', $station)"
                                    :editRoute="route('stations.edit', $station)"
                                    :deleteRoute="route('stations.destroy', $station)"
                                    deleteConfirm="Supprimer cette station ?" />
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                <i class="fas fa-building fa-2x mb-2 d-block"></i>
                                Aucune station trouvée.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($stations->hasPages())
            <div class="card-footer">
                {{ $stations->links() }}
            </div>
        @endif
    </div>
@stop
