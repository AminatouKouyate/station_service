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

@section('content')
    {{-- KPI Cards --}}
    <div class="row">
        <div class="col-lg-4 col-md-6">
            <div class="small-box" style="background: #fff; border-left: 4px solid #28a745;">
                <div class="inner">
                    <h3 style="color: #28a745;">{{ number_format($chiffreAffaires, 0, ',', ' ') }}</h3>
                    <p class="text-muted mb-0">Mes ventes (FCFA)</p>
                    <small class="text-success"><i class="fas fa-calendar-day"></i> Aujourd'hui : {{ number_format($ventesAujourdhui, 0, ',', ' ') }} FCFA</small>
                </div>
                <div class="icon" style="color: #28a745;">
                    <i class="fas fa-dollar-sign"></i>
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-md-6">
            <div class="small-box" style="background: #fff; border-left: 4px solid #007bff;">
                <div class="inner">
                    <h3 style="color: #007bff;">{{ $nombreVentes }}</h3>
                    <p class="text-muted mb-0">Nombre de ventes</p>
                    <small class="text-muted">Période sélectionnée</small>
                </div>
                <div class="icon" style="color: #007bff;">
                    <i class="fas fa-shopping-cart"></i>
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-md-6">
            <div class="small-box" style="background: #fff; border-left: 4px solid #fd7e14;">
                <div class="inner">
                    <a href="{{ route('ventes.create') }}" class="btn btn-success btn-lg">
                        <i class="fas fa-cash-register mr-2"></i> Nouvelle vente
                    </a>
                </div>
                <div class="icon" style="color: #fd7e14;">
                    <i class="fas fa-plus-circle"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- Graphique --}}
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header border-0">
                    <h3 class="card-title"><i class="fas fa-chart-area mr-1"></i> Évolution de mes ventes</h3>
                </div>
                <div class="card-body">
                    <canvas id="caChart" style="height: 280px;"></canvas>
                </div>
            </div>
        </div>
    </div>

    {{-- Mes dernières ventes --}}
    <div class="row">
        <div class="col-12">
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
                label: 'Mes ventes (FCFA)',
                data: {!! json_encode($ventesParJour->pluck('total')->map(fn($v) => (float) $v)) !!},
                borderColor: '#28a745',
                backgroundColor: 'rgba(40,167,69,0.1)',
                fill: true,
                tension: 0.3,
                pointRadius: 4,
                pointBackgroundColor: '#28a745',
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
                        callback: function(v) { return v.toLocaleString('fr-FR'); }
                    },
                    grid: { borderDash: [3, 3] }
                },
                x: { grid: { display: false } }
            }
        }
    });
</script>
@stop
