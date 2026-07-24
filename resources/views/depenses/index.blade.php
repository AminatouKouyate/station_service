@extends('adminlte::page')

@section('title', 'Dépenses')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1><i class="fas fa-money-bill-wave mr-2"></i> Historique des dépenses</h1>
        <a href="{{ route('depenses.create') }}" class="btn btn-warning">
            <i class="fas fa-plus mr-1"></i> Ajouter une dépense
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
            <form action="{{ route('depenses.index') }}" method="GET" class="form-inline flex-wrap" style="gap:0.5rem;">
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Rechercher description ou montant..."
                       value="{{ request('search') }}">
                <button type="submit" class="btn btn-primary btn-sm">
                    <i class="fas fa-filter mr-1"></i> Filtrer
                </button>
                <a href="{{ route('depenses.index') }}" class="btn btn-link btn-sm">Réinitialiser</a>
            </form>
        </div>
    </div>

    {{-- KPIs --}}
    <div class="row">
        <div class="col-xl-4 col-lg-4 col-md-6">
            <div class="kpi-card">
                <div class="kpi-icon kpi-icon-blue"><i class="fas fa-receipt"></i></div>
                <p class="kpi-label">Dépenses</p>
                <h3>{{ $nombreDepenses }}</h3>
                <small class="text-muted">Total enregistrées</small>
            </div>
        </div>
        <div class="col-xl-4 col-lg-4 col-md-6">
            <div class="kpi-card">
                <div class="kpi-icon kpi-icon-red"><i class="fas fa-money-bill-wave"></i></div>
                <p class="kpi-label">Montant total</p>
                <h3>{{ number_format($montantTotal, 0, ',', ' ') }} <span class="kpi-unit">FCFA</span></h3>
                <small class="text-danger">Sur la sélection</small>
            </div>
        </div>
        <div class="col-xl-4 col-lg-4 col-md-6">
            <div class="kpi-card">
                <div class="kpi-icon kpi-icon-orange"><i class="fas fa-calendar-alt"></i></div>
                <p class="kpi-label">Ce mois-ci</p>
                <h3>{{ number_format($montantMois, 0, ',', ' ') }} <span class="kpi-unit">FCFA</span></h3>
                <small class="text-muted">Mois en cours</small>
            </div>
        </div>
    </div>

    {{-- Liste des dépenses --}}
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="card-title"><i class="fas fa-list mr-1"></i> Détail des dépenses</h3>
            <span class="badge badge-primary">{{ $nombreDepenses }} dépense(s)</span>
        </div>
        <div class="card-body table-responsive p-0">
            <table class="table table-striped table-hover mb-0">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Catégorie</th>
                        <th>Citerne</th>
                        <th>Description</th>
                        <th class="text-right">Montant (FCFA)</th>
                        <th>Source</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($depenses as $depense)
                        <tr>
                            <td>{{ $depense->date_depense?->format('d/m/Y') ?? $depense->created_at->format('d/m/Y') }}</td>
                            <td><span class="badge badge-light">{{ $depense->category_label }}</span></td>
                            <td>{{ $depense->citerne->libelle ?? '—' }}</td>
                            <td>{{ $depense->description ?? '—' }}</td>
                            <td class="text-right">{{ number_format($depense->montant, 2, ',', ' ') }}</td>
                            <td>
                                <span class="badge badge-{{ ($depense->source_argent ?? 'station') === 'station' ? 'warning' : 'info' }}">
                                    {{ $depense->source_label }}
                                </span>
                            </td>
                            <td class="text-right text-nowrap">
                                <x-action-buttons
                                    :showRoute="route('depenses.show', $depense)"
                                    :editRoute="route('depenses.edit', $depense)"
                                    :deleteRoute="route('depenses.destroy', $depense)"
                                    deleteConfirm="Supprimer cette dépense ?" />
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                                Aucune dépense trouvée.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($depenses->hasPages())
            <div class="card-footer">
                {{ $depenses->links() }}
            </div>
        @endif
    </div>
@stop
