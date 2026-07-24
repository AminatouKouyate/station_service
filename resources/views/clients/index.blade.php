@extends('adminlte::page')

@section('title', 'Clients')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1><i class="fas fa-users mr-2"></i> Gestion des Clients</h1>
        <a href="{{ route('clients.create') }}" class="btn btn-warning">
            <i class="fas fa-plus mr-1"></i> Ajouter un Client
        </a>
    </div>
@stop

@section('content')
    <x-alert-success />

    {{-- Filtres --}}
    <div class="card card-outline card-primary mb-3">
        <div class="card-body py-2">
            <form action="{{ route('clients.index') }}" method="GET" class="form-inline flex-wrap" style="gap:0.5rem;">
                <input type="text" name="search" class="form-control form-control-sm mr-2" placeholder="Nom, téléphone, adresse..."
                       value="{{ request('search') }}">
                <button type="submit" class="btn btn-primary btn-sm">
                    <i class="fas fa-filter mr-1"></i> Filtrer
                </button>
                <a href="{{ route('clients.index') }}" class="btn btn-link btn-sm">Réinitialiser</a>
            </form>
        </div>
    </div>

    {{-- KPIs --}}
    <div class="row">
        <div class="col-xl-3 col-lg-4 col-md-6">
            <div class="kpi-card">
                <div class="kpi-icon kpi-icon-blue"><i class="fas fa-users"></i></div>
                <p class="kpi-label">Clients</p>
                <h3>{{ $nombreClients }}</h3>
                <small class="text-muted">Total enregistrés</small>
            </div>
        </div>
        <div class="col-xl-3 col-lg-4 col-md-6">
            <div class="kpi-card">
                <div class="kpi-icon kpi-icon-orange"><i class="fas fa-store"></i></div>
                <p class="kpi-label">Grossistes</p>
                <h3>{{ $nombreGrossistes }}</h3>
                <small class="text-muted">Clients grossistes</small>
            </div>
        </div>
        <div class="col-xl-3 col-lg-4 col-md-6">
            <div class="kpi-card">
                <div class="kpi-icon kpi-icon-teal"><i class="fas fa-user-tag"></i></div>
                <p class="kpi-label">Détaillants</p>
                <h3>{{ $nombreDetaillants }}</h3>
                <small class="text-muted">Clients détaillants</small>
            </div>
        </div>
        <div class="col-xl-3 col-lg-4 col-md-6">
            <div class="kpi-card">
                <div class="kpi-icon kpi-icon-green"><i class="fas fa-coins"></i></div>
                <p class="kpi-label">Chiffre d'affaires</p>
                <h3>{{ number_format($chiffreAffaires, 0, ',', ' ') }} <span class="kpi-unit">FCFA</span></h3>
                <small class="text-success">Total des ventes</small>
            </div>
        </div>
    </div>

    {{-- Liste des clients --}}
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="card-title"><i class="fas fa-list mr-1"></i> Détail des clients</h3>
            <span class="badge badge-primary">{{ $nombreClients }} client(s)</span>
        </div>
        <div class="card-body table-responsive p-0">
            <table class="table table-striped table-hover mb-0">
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Type</th>
                        <th>Téléphone</th>
                        <th>Adresse</th>
                        <th>Email</th>
                        <th class="text-right">CA (FCFA)</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($clients as $client)
                        <tr>
                            <td>{{ $client->nom }}</td>
                            <td><span class="badge {{ $client->type === 'grossiste' ? 'badge-warning' : 'badge-info' }}">{{ ucfirst($client->type) }}</span></td>
                            <td>{{ $client->telephone ?? '—' }}</td>
                            <td>{{ $client->adresse ?? '—' }}</td>
                            <td>{{ $client->email ?? '—' }}</td>
                            <td class="text-right font-weight-bold">{{ number_format($client->ventes_sum_prix_total ?? 0, 0, ',', ' ') }}</td>
                            <td class="text-right">
                                <x-action-buttons
                                    :showRoute="route('clients.show', $client)"
                                    :editRoute="route('clients.edit', $client)"
                                    :deleteRoute="route('clients.destroy', $client)"
                                    deleteConfirm="Supprimer ce client ?" />
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">Aucun client trouvé.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($clients->hasPages())
            <div class="card-footer">
                {{ $clients->links() }}
            </div>
        @endif
    </div>
@stop
