@extends('adminlte::page')

@section('title', 'Dashboard Comptable')

@section('css')
@vite('resources/css/dashboard.css')
@stop

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1><i class="fas fa-calculator"></i> Dashboard Comptable</h1>
        <form action="{{ route('dashboard') }}" method="GET" class="d-flex align-items-center">
            <i class="fas fa-calendar-alt mr-2 text-muted"></i>
            <input type="date" name="start_date" class="form-control form-control-sm mr-2" value="{{ $startDate }}">
            <input type="date" name="end_date" class="form-control form-control-sm mr-2" value="{{ $endDate }}">
            <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-filter mr-1"></i> Filtrer</button>
        </form>
    </div>
@stop

@section('content')
    {{-- KPI Cards --}}
    <div class="row">
        <div class="col-xl-3 col-lg-3 col-md-6">
            <div class="kpi-card">
                <div class="kpi-icon kpi-icon-green"><i class="fas fa-dollar-sign"></i></div>
                <p class="kpi-label">Recettes totales</p>
                <h3>{{ number_format($recettesTotales, 0, ',', ' ') }} <span class="kpi-unit">FCFA</span></h3>
                <small class="text-muted">Ventes sur la période</small>
            </div>
        </div>
        <div class="col-xl-3 col-lg-3 col-md-6">
            <div class="kpi-card">
                <div class="kpi-icon kpi-icon-red"><i class="fas fa-chart-line"></i></div>
                <p class="kpi-label">Dépenses totales</p>
                <h3>{{ number_format($depensesTotales, 0, ',', ' ') }} <span class="kpi-unit">FCFA</span></h3>
                <small class="text-muted">Charges sur la période</small>
            </div>
        </div>
        <div class="col-xl-3 col-lg-3 col-md-6">
            <div class="kpi-card">
                <div class="kpi-icon kpi-icon-orange"><i class="fas fa-truck-loading"></i></div>
                <p class="kpi-label">Achats (Appros)</p>
                <h3>{{ number_format($achatsTotaux, 0, ',', ' ') }} <span class="kpi-unit">FCFA</span></h3>
                <small class="text-muted">Approvisionnements</small>
            </div>
        </div>
        <div class="col-xl-3 col-lg-3 col-md-6">
            <div class="kpi-card">
                <div class="kpi-icon kpi-icon-blue"><i class="fas fa-gas-pump"></i></div>
                <p class="kpi-label">Quantité vendue</p>
                <h3>{{ number_format($quantiteVendue ?? 0, 0, ',', ' ') }} <span class="kpi-unit">L</span></h3>
                <small class="text-muted">Litres sur la période</small>
            </div>
        </div>
    </div>

    {{-- Stock --}}
    <div class="row">
        <div class="col-xl-4 col-lg-4 col-md-6">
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
    </div>

    {{-- Graphique CA + Dépenses par catégorie --}}
    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title"><i class="fas fa-chart-area mr-1"></i> Évolution du chiffre d'affaires</h3>
                    <span class="badge badge-primary">Journalier</span>
                </div>
                <div class="card-body">
                    <canvas id="caChart" style="height: 280px;"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-chart-pie mr-1"></i> Dépenses par catégorie</h3>
                </div>
                <div class="card-body">
                    <canvas id="depensesChart" style="height: 250px;"></canvas>
                </div>
            </div>
        </div>
    </div>

    {{-- Alertes stock --}}
    <div class="row">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-exclamation-triangle text-warning mr-1"></i> Alertes stock</h3>
                </div>
                <div class="card-body p-0">
                    @forelse($alertes as $alerte)
                        <div class="alert-item">
                            <div class="alert-icon {{ $alerte->type === 'appro_en_attente' ? 'alert-icon-warning' : 'alert-icon-danger' }}">
                                <i class="fas fa-{{ $alerte->type === 'appro_en_attente' ? 'clock' : 'exclamation-triangle' }}"></i>
                            </div>
                            <div class="alert-content">
                                <strong>{{ $alerte->type === 'appro_en_attente' ? 'Appro. en attente' : 'Stock faible' }}</strong>
                                <p>{{ $alerte->message }}</p>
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
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-link mr-1"></i> Accès rapides</h3>
                </div>
                <div class="card-body">
                    <a href="{{ route('rapports.index') }}" class="btn btn-primary btn-block mb-2">
                        <i class="fas fa-chart-bar mr-1"></i> Voir les rapports détaillés
                    </a>
                    <a href="{{ route('approvisionnements.index') }}" class="btn btn-info btn-block">
                        <i class="fas fa-boxes mr-1"></i> Consulter les stocks
                    </a>
                </div>
            </div>
        </div>
    </div>
@stop

@section('footer')
    <div class="d-flex justify-content-between w-100">
        <span>&copy; {{ date('Y') }} Gestion Stations. Tous droits réservés.</span>
        <span>Version 1.0.0</span>
    </div>
@stop

@section('js')
<script type="application/json" id="dashboard-data">
    {!! json_encode([
        'ventesLabels' => $ventesParJour->pluck('date')->map(fn($d) => \Carbon\Carbon::parse($d)->format('d/m')),
        'ventesData' => $ventesParJour->pluck('total')->map(fn($v) => (float) $v),
        'depensesLabels' => $depensesParCategorie->pluck('category')->map(fn($c) => $depensesCategoryLabels[$c] ?? $c),
        'depensesData' => $depensesParCategorie->pluck('total')->map(fn($v) => (float) $v),
    ]) !!}
</script>
@vite('resources/js/dashboard-main.js')
@stop
