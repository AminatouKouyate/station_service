@extends('adminlte::page')

@section('title', 'Pompes')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1><i class="fas fa-gas-pump mr-2"></i> Gestion des Pompes</h1>
        <a href="{{ route('pompes.create') }}" class="btn btn-warning">
            <i class="fas fa-plus mr-1"></i> Ajouter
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
            <form action="{{ route('pompes.index') }}" method="GET" class="form-inline flex-wrap" style="gap:0.5rem;">
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Rechercher une pompe..."
                       value="{{ request('search') }}">
                <button type="submit" class="btn btn-primary btn-sm">
                    <i class="fas fa-filter mr-1"></i> Filtrer
                </button>
                <a href="{{ route('pompes.index') }}" class="btn btn-link btn-sm">Réinitialiser</a>
            </form>
        </div>
    </div>

    {{-- KPIs --}}
    <div class="row">
        <div class="col-xl-3 col-lg-4 col-md-6">
            <div class="kpi-card">
                <div class="kpi-icon kpi-icon-blue"><i class="fas fa-gas-pump"></i></div>
                <p class="kpi-label">Pompes</p>
                <h3>{{ $nombrePompes }}</h3>
                <small class="text-muted">Total enregistrées</small>
            </div>
        </div>
        <div class="col-xl-3 col-lg-4 col-md-6">
            <div class="kpi-card">
                <div class="kpi-icon kpi-icon-teal"><i class="fas fa-store"></i></div>
                <p class="kpi-label">Stations</p>
                <h3>{{ $nombreStations }}</h3>
                <small class="text-muted">Stations concernées</small>
            </div>
        </div>
    </div>

    {{-- Liste des pompes --}}
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="card-title"><i class="fas fa-list mr-1"></i> Détail des pompes</h3>
            <span class="badge badge-primary">{{ $nombrePompes }} pompe(s)</span>
        </div>
        <div class="card-body table-responsive p-0">
            <table class="table table-striped table-hover mb-0">
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Station</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pompes as $pompe)
                        <tr>
                            <td><i class="fas fa-gas-pump text-primary mr-1"></i> {{ $pompe->nom }}</td>
                            <td>{{ $pompe->station->nom ?? '—' }}</td>
                            <td class="text-right">
                                <div class="d-flex flex-nowrap justify-content-end" style="gap: 0.25rem;">
                                    <a href="{{ route('pompes.edit', $pompe) }}" class="btn btn-sm btn-info"><i class="fas fa-edit"></i> Modifier</a>
                                    <form action="{{ route('pompes.destroy', $pompe) }}" method="POST" class="d-inline">@csrf @method('DELETE')
                                        <button type="button" class="btn btn-sm btn-danger btn-delete" data-message="Supprimer ?"><i class="fas fa-trash"></i> Supprimer</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center text-muted py-4">
                                <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                                Aucune pompe.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($pompes->hasPages())
            <div class="card-footer">{{ $pompes->links() }}</div>
        @endif
    </div>
@stop
