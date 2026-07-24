@extends('adminlte::page')

@section('title', 'Fournisseurs')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1><i class="fas fa-truck mr-2"></i> Gestion des Fournisseurs</h1>
        <a href="{{ route('fournisseurs.create') }}" class="btn btn-warning">
            <i class="fas fa-plus mr-1"></i> Ajouter un Fournisseur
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

    {{-- Filtres --}}
    <div class="card card-outline card-primary mb-3">
        <div class="card-body py-2">
            <form action="{{ route('fournisseurs.index') }}" method="GET" class="form-inline flex-wrap" style="gap:0.5rem;">
                <input type="text" name="search" class="form-control form-control-sm mr-2" placeholder="Nom, contact, téléphone..."
                       value="{{ request('search') }}">
                <button type="submit" class="btn btn-primary btn-sm">
                    <i class="fas fa-filter mr-1"></i> Filtrer
                </button>
                <a href="{{ route('fournisseurs.index') }}" class="btn btn-link btn-sm">Réinitialiser</a>
            </form>
        </div>
    </div>

    {{-- KPIs --}}
    <div class="row">
        <div class="col-xl-4 col-md-6">
            <div class="kpi-card">
                <div class="kpi-icon kpi-icon-blue"><i class="fas fa-truck"></i></div>
                <p class="kpi-label">Fournisseurs</p>
                <h3>{{ $nombreFournisseurs }}</h3>
                <small class="text-muted">Total enregistrés</small>
            </div>
        </div>
        <div class="col-xl-4 col-md-6">
            <div class="kpi-card">
                <div class="kpi-icon kpi-icon-teal"><i class="fas fa-truck-loading"></i></div>
                <p class="kpi-label">Approvisionnements</p>
                <h3>{{ $totalApprovisionnements }}</h3>
                <small class="text-muted">Toutes commandes</small>
            </div>
        </div>
        <div class="col-xl-4 col-md-6">
            <div class="kpi-card">
                <div class="kpi-icon kpi-icon-green"><i class="fas fa-coins"></i></div>
                <p class="kpi-label">Montant approvisionné</p>
                <h3>{{ number_format($montantApprovisionnements, 0, ',', ' ') }} <span class="kpi-unit">FCFA</span></h3>
                <small class="text-success">Commandes validées</small>
            </div>
        </div>
    </div>

    {{-- Liste des fournisseurs --}}
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="card-title"><i class="fas fa-list mr-1"></i> Détail des fournisseurs</h3>
            <span class="badge badge-primary">{{ $nombreFournisseurs }} fournisseur(s)</span>
        </div>
        <div class="card-body table-responsive p-0">
            <table class="table table-striped table-hover mb-0">
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Contact</th>
                        <th>Téléphone</th>
                        <th class="text-right">Montant global</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($fournisseurs as $fournisseur)
                        <tr>
                            <td>{{ $fournisseur->nom }}</td>
                            <td>{{ $fournisseur->contact ?? '—' }}</td>
                            <td>{{ $fournisseur->telephone ?? '—' }}</td>
                            <td class="text-right text-nowrap">
                                {{ number_format($fournisseur->appros_montant ?? 0, 0, ',', ' ') }} FCFA
                            </td>
                            <td class="text-right text-nowrap">
                                <x-action-buttons
                                    :showRoute="route('fournisseurs.show', $fournisseur)"
                                    :editRoute="route('fournisseurs.edit', $fournisseur)"
                                    :deleteRoute="route('fournisseurs.destroy', $fournisseur)"
                                    deleteConfirm="Supprimer ce fournisseur ?" />
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">Aucun fournisseur trouvé.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($fournisseurs->hasPages())
            <div class="card-footer">
                {{ $fournisseurs->links() }}
            </div>
        @endif
    </div>
@stop
