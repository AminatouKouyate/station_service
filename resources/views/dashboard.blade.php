@extends('adminlte::page')

@section('title', 'Dashboard')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1><i class="fas fa-tachometer-alt"></i> Dashboard</h1>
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

@section('content')
    {{-- KPI Cards --}}
    <div class="row">
        {{-- Chiffre d'affaires --}}
        <div class="col-lg-4 col-md-6 col-sm-6">
            <div class="small-box" style="background: #fff; border-left: 4px solid #28a745;">
                <div class="inner">
                    <h3 style="color: #28a745;">{{ number_format($chiffreAffaires, 0, ',', ' ') }}</h3>
                    <p class="text-muted mb-0">Chiffre d'affaires (FCFA)</p>
                    <small class="text-success"><i class="fas fa-calendar-day"></i> Aujourd'hui : {{ number_format($ventesAujourdhui, 0, ',', ' ') }} FCFA</small>
                </div>
                <div class="icon" style="color: #28a745;">
                    <i class="fas fa-dollar-sign"></i>
                </div>
            </div>
        </div>

        {{-- Stock disponible --}}
        <div class="col-lg-4 col-md-6 col-sm-6">
            <div class="small-box" style="background: #fff; border-left: 4px solid #007bff;">
                <div class="inner">
                    <h3 style="color: #007bff;">{{ number_format($stockTotal, 0, ',', ' ') }} L</h3>
                    <p class="text-muted mb-0">Stock disponible</p>
                    <small class="text-muted">
                        @foreach($stockParProduit as $sp)
                            {{ $sp->produit->nom ?? '?' }}: {{ number_format($sp->total_stock, 0, ',', ' ') }} L{{ !$loop->last ? ' | ' : '' }}
                        @endforeach
                    </small>
                </div>
                <div class="icon" style="color: #007bff;">
                    <i class="fas fa-gas-pump"></i>
                </div>
            </div>
        </div>

        {{-- Citernes actives --}}
        <div class="col-lg-4 col-md-6 col-sm-6">
            <div class="small-box" style="background: #fff; border-left: 4px solid #fd7e14;">
                <div class="inner">
                    <h3 style="color: #fd7e14;">{{ $citernesTotal }}</h3>
                    <p class="text-muted mb-0">Citernes</p>
                    <small class="text-muted">Citernes enregistrées</small>
                </div>
                <div class="icon" style="color: #fd7e14;">
                    <i class="fas fa-truck"></i>
                </div>
            </div>
        </div>

        {{-- Stations --}}
        <div class="col-lg-4 col-md-6 col-sm-6">
            <div class="small-box" style="background: #fff; border-left: 4px solid #6f42c1;">
                <div class="inner">
                    <h3 style="color: #6f42c1;">{{ $stationsActives }}</h3>
                    <p class="text-muted mb-0">Stations actives</p>
                    <small class="text-muted">En service</small>
                </div>
                <div class="icon" style="color: #6f42c1;">
                    <i class="fas fa-building"></i>
                </div>
            </div>
        </div>

        {{-- Dépenses --}}
        <div class="col-lg-4 col-md-6 col-sm-6">
            <div class="small-box" style="background: #fff; border-left: 4px solid #dc3545;">
                <div class="inner">
                    <h3 style="color: #dc3545;">{{ number_format($depensesMois, 0, ',', ' ') }}</h3>
                    <p class="text-muted mb-0">Dépenses (FCFA)</p>
                    <small class="text-muted">Période sélectionnée</small>
                </div>
                <div class="icon" style="color: #dc3545;">
                    <i class="fas fa-chart-line"></i>
                </div>
            </div>
        </div>

        {{-- Personnel --}}
        <div class="col-lg-4 col-md-6 col-sm-6">
            <div class="small-box" style="background: #fff; border-left: 4px solid #20c997;">
                <div class="inner">
                    <h3 style="color: #20c997;">{{ $personnelActif }}</h3>
                    <p class="text-muted mb-0">Personnel</p>
                    <small class="text-muted">Employés actifs</small>
                </div>
                <div class="icon" style="color: #20c997;">
                    <i class="fas fa-users"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- Graphique + Alertes --}}
    <div class="row">
        {{-- Évolution du CA --}}
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header border-0">
                    <h3 class="card-title"><i class="fas fa-chart-area mr-1"></i> Évolution du chiffre d'affaires</h3>
                </div>
                <div class="card-body">
                    <canvas id="caChart" style="height: 280px;"></canvas>
                </div>
            </div>
        </div>

        {{-- Alertes --}}
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header border-0">
                    <h3 class="card-title"><i class="fas fa-exclamation-triangle mr-1 text-warning"></i> Alertes importantes</h3>
                </div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        @forelse($alertes as $alerte)
                            <li class="list-group-item">
                                <div class="d-flex align-items-center">
                                    <span class="badge badge-danger mr-2"><i class="fas fa-exclamation"></i></span>
                                    <div>
                                        <strong>Stock faible</strong><br>
                                        <small class="text-muted">
                                            {{ $alerte->produit->nom ?? 'Produit' }} — Citerne #{{ $alerte->id }} :
                                            {{ number_format($alerte->stock_actuel, 0, ',', ' ') }}L / {{ number_format($alerte->capacite, 0, ',', ' ') }}L
                                        </small>
                                    </div>
                                </div>
                            </li>
                        @empty
                            <li class="list-group-item text-center text-success">
                                <i class="fas fa-check-circle"></i> Aucune alerte
                            </li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    </div>

    {{-- Tables --}}
    <div class="row">
        {{-- Dernières ventes --}}
        <div class="col-lg-7">
            <div class="card">
                <div class="card-header border-0 d-flex justify-content-between align-items-center">
                    <h3 class="card-title"><i class="fas fa-shopping-cart mr-1"></i> Dernières ventes</h3>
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

        {{-- Citernes --}}
        <div class="col-lg-5">
            <div class="card">
                <div class="card-header border-0 d-flex justify-content-between align-items-center">
                    <h3 class="card-title"><i class="fas fa-tint mr-1"></i> Citernes</h3>
                    <a href="{{ route('citernes.index') }}" class="btn btn-sm btn-primary">Voir tout</a>
                </div>
                <div class="card-body table-responsive p-0">
                    <table class="table table-striped table-hover mb-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Produit</th>
                                <th>Contenu</th>
                                <th>Capacité</th>
                                <th>Niveau</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($citernes as $citerne)
                                @php
                                    $pct = $citerne->capacite > 0 ? round($citerne->stock_actuel / $citerne->capacite * 100) : 0;
                                    $color = $pct > 50 ? 'success' : ($pct > 20 ? 'warning' : 'danger');
                                @endphp
                                <tr>
                                    <td>{{ $citerne->id }}</td>
                                    <td>{{ $citerne->produit->nom ?? '—' }}</td>
                                    <td>{{ number_format($citerne->stock_actuel, 0, ',', ' ') }} L</td>
                                    <td>{{ number_format($citerne->capacite, 0, ',', ' ') }} L</td>
                                    <td>
                                        <div class="progress progress-sm" style="min-width:60px;">
                                            <div class="progress-bar bg-{{ $color }}" style="width: {{ $pct }}%"></div>
                                        </div>
                                        <small class="text-{{ $color }}">{{ $pct }}%</small>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center text-muted py-3">Aucune citerne</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Actions rapides --}}
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header border-0">
                    <h3 class="card-title"><i class="fas fa-bolt mr-1"></i> Actions rapides</h3>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-lg-2 col-md-4 col-6 mb-3">
                            <a href="{{ route('ventes.create') }}" class="btn btn-outline-success btn-block py-3">
                                <i class="fas fa-cash-register fa-2x mb-2"></i><br>Nouvelle vente
                            </a>
                        </div>
                        @can('gestion')
                        <div class="col-lg-2 col-md-4 col-6 mb-3">
                            <a href="{{ route('approvisionnements.create') }}" class="btn btn-outline-primary btn-block py-3">
                                <i class="fas fa-truck-loading fa-2x mb-2"></i><br>Charger citerne
                            </a>
                        </div>
                        @endcan
                        @can('operations')
                        <div class="col-lg-2 col-md-4 col-6 mb-3">
                            <a href="{{ route('depenses.create') }}" class="btn btn-outline-danger btn-block py-3">
                                <i class="fas fa-money-bill-wave fa-2x mb-2"></i><br>Nouvelle dépense
                            </a>
                        </div>
                        <div class="col-lg-2 col-md-4 col-6 mb-3">
                            <a href="{{ route('documents.create') }}" class="btn btn-outline-warning btn-block py-3">
                                <i class="fas fa-file-invoice fa-2x mb-2"></i><br>Nouveau document
                            </a>
                        </div>
                        <div class="col-lg-2 col-md-4 col-6 mb-3">
                            <a href="{{ route('clients.create') }}" class="btn btn-outline-info btn-block py-3">
                                <i class="fas fa-user-tie fa-2x mb-2"></i><br>Nouveau client
                            </a>
                        </div>
                        @endcan
                        @can('gestion')
                        <div class="col-lg-2 col-md-4 col-6 mb-3">
                            <a href="{{ route('fournisseurs.create') }}" class="btn btn-outline-secondary btn-block py-3">
                                <i class="fas fa-truck fa-2x mb-2"></i><br>Nouveau fournisseur
                            </a>
                        </div>
                        @endcan
                    </div>
                </div>
            </div>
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
<script src="https://cdn.jsdelivr.net/npm/chart.js@4"></script>
<script>
    const ctx = document.getElementById('caChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: {!! json_encode($ventesParJour->pluck('date')->map(fn($d) => \Carbon\Carbon::parse($d)->format('d/m'))) !!},
            datasets: [{
                label: 'CA (FCFA)',
                data: {!! json_encode($ventesParJour->pluck('total')->map(fn($v) => (float) $v)) !!},
                borderColor: '#007bff',
                backgroundColor: 'rgba(0,123,255,0.1)',
                fill: true,
                tension: 0.3,
                pointRadius: 4,
                pointBackgroundColor: '#007bff',
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: function(ctx) {
                            return ctx.parsed.y.toLocaleString('fr-FR') + ' FCFA';
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(v) { return (v/1000000).toFixed(0) + 'M'; }
                    },
                    grid: { borderDash: [3, 3] }
                },
                x: { grid: { display: false } }
            }
        }
    });
</script>
@stop
