@extends('adminlte::page')

@section('title', 'Ventes')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1><i class="fas fa-cash-register mr-2"></i> Historique des ventes</h1>
        <a href="{{ route('ventes.create') }}" class="btn btn-warning">
            <i class="fas fa-plus mr-1"></i> Nouvelle Vente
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
            <form action="{{ route('ventes.index') }}" method="GET" class="form-inline flex-wrap" style="gap:0.5rem;">
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Recherche pompe, produit..."
                       value="{{ request('search') }}">
                <button type="submit" class="btn btn-primary btn-sm">
                    <i class="fas fa-filter mr-1"></i> Filtrer
                </button>
                <a href="{{ route('ventes.index') }}" class="btn btn-link btn-sm">Réinitialiser</a>
            </form>
        </div>
    </div>

    {{-- KPIs --}}
    <div class="row">
        <div class="col-xl-4 col-lg-4 col-md-6">
            <div class="kpi-card">
                <div class="kpi-icon kpi-icon-blue"><i class="fas fa-cash-register"></i></div>
                <p class="kpi-label">Mes ventes</p>
                <h3>{{ $nombreVentes }}</h3>
                <small class="text-muted">Total sur la sélection</small>
            </div>
        </div>
        <div class="col-xl-4 col-lg-4 col-md-6">
            <div class="kpi-card">
                <div class="kpi-icon kpi-icon-green"><i class="fas fa-coins"></i></div>
                <p class="kpi-label">Recettes</p>
                <h3>{{ number_format($recettesTotales, 0, ',', ' ') }} <span class="kpi-unit">FCFA</span></h3>
                <small class="text-success">Total des ventes</small>
            </div>
        </div>
        <div class="col-xl-4 col-lg-4 col-md-6">
            <div class="kpi-card">
                <div class="kpi-icon kpi-icon-teal"><i class="fas fa-gas-pump"></i></div>
                <p class="kpi-label">Quantité vendue</p>
                <h3>{{ number_format($quantiteTotale, 0, ',', ' ') }} <span class="kpi-unit">L</span></h3>
                <small class="text-muted">Volume total</small>
            </div>
        </div>
    </div>

    {{-- Liste des ventes --}}
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="card-title"><i class="fas fa-list mr-1"></i> Détail des ventes</h3>
            <span class="badge badge-primary">{{ $nombreVentes }} vente(s)</span>
        </div>
        <div class="card-body table-responsive p-0">
            <table class="table table-striped table-hover mb-0">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Produit</th>
                        <th class="text-right">Quantité</th>
                        <th class="text-right">Prix unitaire</th>
                        <th class="text-right">Montant</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($ventes as $vente)
                        <tr>
                            <td>{{ $vente->created_at->format('d/m/Y H:i') }}</td>
                            <td>{{ $vente->produit->nom ?? '—' }}</td>
                            <td class="text-right">{{ number_format($vente->quantite, 2, ',', ' ') }} L</td>
                            <td class="text-right">{{ number_format($vente->prix_unitaire, 2, ',', ' ') }} FCFA</td>
                            <td class="text-right font-weight-bold text-success">{{ number_format($vente->prix_total, 2, ',', ' ') }} FCFA</td>
                            <td class="text-right text-nowrap">
                                <x-action-buttons
                                    :showRoute="route('ventes.show', $vente)" />
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                                Aucune vente trouvée.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($ventes->hasPages())
            <div class="card-footer">
                {{ $ventes->links() }}
            </div>
        @endif
    </div>
@stop
