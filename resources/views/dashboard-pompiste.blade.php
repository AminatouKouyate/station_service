@extends('adminlte::page')

@section('title', 'Mon Dashboard')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1><i class="fas fa-tachometer-alt"></i> Mon Dashboard</h1>
        <form action="{{ route('dashboard') }}" method="GET" class="form-inline">
            <div class="input-group">
                <input type="date" name="start_date" class="form-control form-control-sm" value="{{ $startDate }}">
                <input type="date" name="end_date" class="form-control form-control-sm" value="{{ $endDate }}">
                <div class="input-group-append">
                    <button type="submit" class="btn btn-sm btn-primary"><i class="fas fa-filter"></i></button>
                </div>
            </div>
        </form>
    </div>
@stop

@section('css')
@vite('resources/css/dashboard.css')
@stop

@section('content')
    {{-- KPI Cards --}}
    <div class="row">
        <div class="col-lg-3 col-md-6">
            <div class="kpi-card">
                <div class="kpi-icon kpi-icon-green"><i class="fas fa-dollar-sign"></i></div>
                <p class="kpi-label">Mes ventes</p>
                <h3>{{ number_format($chiffreAffaires, 0, ',', ' ') }} <span class="kpi-unit">FCFA</span></h3>
                <small class="text-success"><i class="fas fa-calendar-day"></i> Aujourd'hui : {{ number_format($ventesAujourdhui, 0, ',', ' ') }} FCFA</small>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="kpi-card">
                <div class="kpi-icon kpi-icon-purple"><i class="fas fa-shopping-cart"></i></div>
                <p class="kpi-label">Nombre de ventes</p>
                <h3>{{ $nombreVentes }}</h3>
                <small class="text-muted">Période sélectionnée</small>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="kpi-card">
                <div class="kpi-icon kpi-icon-blue"><i class="fas fa-gas-pump"></i></div>
                <p class="kpi-label">Stock disponible</p>
                <h3>{{ number_format($stockTotal, 0, ',', ' ') }} L</h3>
                <small class="text-muted">
                    @foreach($stockParProduit as $sp)
                        {{ $sp->produit->nom ?? '?' }}: {{ number_format($sp->total_stock, 0, ',', ' ') }} L{{ !$loop->last ? ' | ' : '' }}
                    @endforeach
                </small>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="kpi-card">
                <div class="kpi-icon kpi-icon-teal"><i class="fas fa-users"></i></div>
                <p class="kpi-label">Clients enregistrés</p>
                <h3>{{ $nombreClients }}</h3>
                <small class="text-muted">Total</small>
            </div>
        </div>
    </div>

    {{-- Graphique + Alertes --}}
    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header border-0">
                    <h3 class="card-title"><i class="fas fa-chart-area mr-1"></i> Évolution de mes ventes</h3>
                </div>
                <div class="card-body">
                    <canvas id="caChart" style="height: 280px;"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-exclamation-triangle text-warning mr-1"></i> Alertes stock</h3>
                </div>
                <div class="card-body p-0">
                    @forelse($alertes as $alerte)
                        <div class="alert-item">
                            <div class="alert-icon alert-icon-danger"><i class="fas fa-exclamation-triangle"></i></div>
                            <div class="alert-content">
                                <strong>Stock faible</strong>
                                <p>{{ $alerte->produit->nom ?? 'Produit' }} — {{ $alerte->station->nom ?? 'Station' }} : {{ number_format($alerte->stock, 0, ',', ' ') }} L restants</p>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-4">
                            <i class="fas fa-check-circle text-success fa-2x mb-2"></i>
                            <p class="text-muted mb-0">Aucune alerte</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    {{-- Tables : Ventes + Clients --}}
    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header border-0 d-flex justify-content-between align-items-center">
                    <h3 class="card-title"><i class="fas fa-shopping-cart mr-1"></i> Mes dernières ventes</h3>
                    <a href="{{ route('ventes.index') }}" class="btn btn-sm btn-primary">Voir tout</a>
                </div>
                <div class="card-body table-responsive p-0">
                    <table class="table table-striped table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Pompe</th>
                                <th>Produit</th>
                                <th>Quantité</th>
                                <th>Montant</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($dernieresVentes as $vente)
                                <tr>
                                    <td>{{ $vente->created_at->format('d/m/Y H:i') }}</td>
                                    <td>{{ $vente->pompe->nom ?? '—' }}</td>
                                    <td>{{ $vente->produit->nom ?? '—' }}</td>
                                    <td>{{ number_format($vente->quantite, 2, ',', ' ') }} L</td>
                                    <td class="text-success font-weight-bold">{{ number_format($vente->prix_total, 0, ',', ' ') }} FCFA</td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center text-muted py-3">Aucune vente</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title"><i class="fas fa-users mr-1"></i> Derniers clients</h3>
                    <a href="{{ route('clients.index') }}" class="btn btn-sm btn-primary">Voir tout</a>
                </div>
                <div class="card-body table-responsive p-0">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Nom</th>
                                <th>Téléphone</th>
                                <th>Type</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($derniersClients as $client)
                                <tr>
                                    <td><a href="{{ route('clients.show', $client) }}">{{ $client->nom }}</a></td>
                                    <td>{{ $client->telephone ?? '—' }}</td>
                                    <td>
                                        <span class="badge badge-{{ $client->type === 'grossiste' ? 'primary' : 'secondary' }}">
                                            {{ ucfirst($client->type) }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="text-center text-muted py-3">Aucun client</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Actions rapides --}}
    <div class="row mt-3">
        <div class="col-xl-4 col-lg-4 col-md-6 col-6 mb-3">
            <a href="{{ route('ventes.create') }}" class="quick-action">
                <div class="quick-action-icon" style="background:#28a745;"><i class="fas fa-plus"></i></div>
                <div class="quick-action-text">
                    <strong>Nouvelle vente</strong>
                    <small>Enregistrer une vente</small>
                </div>
            </a>
        </div>
        <div class="col-xl-4 col-lg-4 col-md-6 col-6 mb-3">
            <a href="{{ route('clients.index') }}" class="quick-action">
                <div class="quick-action-icon" style="background:#17a2b8;"><i class="fas fa-users"></i></div>
                <div class="quick-action-text">
                    <strong>Clients</strong>
                    <small>Consulter les clients</small>
                </div>
            </a>
        </div>
        <div class="col-xl-4 col-lg-4 col-md-6 col-6 mb-3">
            <a href="{{ route('approvisionnements.index') }}" class="quick-action">
                <div class="quick-action-icon" style="background:#007bff;"><i class="fas fa-boxes"></i></div>
                <div class="quick-action-text">
                    <strong>Stocks</strong>
                    <small>Consulter les stocks</small>
                </div>
            </a>
        </div>
    </div>
@stop

@section('footer')
    <div class="d-flex justify-content-between w-100">
        <span>&copy; {{ date('Y') }} Koyera Group — Gestion Stations. Tous droits réservés.</span>
        <span>Version 1.0.0</span>
    </div>
@stop

@section('js')
<script type="application/json" id="dashboard-data">
    {!! json_encode([
        'ventesLabels' => $ventesParJour->pluck('date')->map(fn($d) => \Carbon\Carbon::parse($d)->format('d/m')),
        'ventesData' => $ventesParJour->pluck('total')->map(fn($v) => (float) $v),
    ]) !!}
</script>
@vite('resources/js/dashboard-pompiste.js')
@stop
