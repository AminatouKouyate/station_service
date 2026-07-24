@extends('adminlte::page')

@section('title', 'Tableau de bord')

@section('css')
    @vite('resources/css/dashboard.css')
@stop

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1><i class="fas fa-th-large"></i> Tableau de bord</h1>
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
        <div class="col-xl-3 col-lg-4 col-md-6">
            <div class="kpi-card">
                <div class="kpi-icon kpi-icon-green"><i class="fas fa-dollar-sign"></i></div>
                <p class="kpi-label">Chiffre d'affaires</p>
                <h3>{{ number_format($chiffreAffaires, 0, ',', ' ') }} <span class="kpi-unit">FCFA</span></h3>
                <small class="text-success"><i class="fas fa-arrow-up"></i> Aujourd'hui : {{ number_format($ventesAujourdhui, 0, ',', ' ') }} FCFA</small>
            </div>
        </div>
        <div class="col-xl-3 col-lg-4 col-md-6">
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
        @if(!$user->isGerant())
        <div class="col-xl-3 col-lg-4 col-md-6">
            <div class="kpi-card">
                <div class="kpi-icon kpi-icon-orange"><i class="fas fa-truck"></i></div>
                <p class="kpi-label">Citernes actives</p>
                <h3>{{ $citernesTotal }}</h3>
                <small class="text-muted">Citernes enregistrées</small>
            </div>
        </div>
        @endif
        @if($user->isAdmin())
        <div class="col-xl-3 col-lg-4 col-md-6">
            <div class="kpi-card">
                <div class="kpi-icon kpi-icon-blue"><i class="fas fa-route"></i></div>
                <p class="kpi-label">Voyages citerne</p>
                <h3>{{ $voyagesTotal }}</h3>
                <small class="text-success">Bénéf. net : {{ number_format($voyagesBenefice, 0, ',', ' ') }} FCFA</small>
            </div>
        </div>
        @endif
        @if(!$user->isGerant() || !$user->station_id)
        <div class="col-xl-3 col-lg-4 col-md-6">
            <div class="kpi-card">
                <div class="kpi-icon kpi-icon-purple"><i class="fas fa-building"></i></div>
                <p class="kpi-label">Stations</p>
                <h3>{{ $stationsActives }}</h3>
                <small class="text-muted">Stations actives</small>
            </div>
        </div>
        @endif
        @can('view_prix_achat')
        <div class="col-xl-3 col-lg-4 col-md-6">
            <div class="kpi-card">
                <div class="kpi-icon kpi-icon-teal"><i class="fas fa-coins"></i></div>
                <p class="kpi-label">Bénéfice</p>
                <h3 class="{{ $benefice >= 0 ? 'text-success' : 'text-danger' }}">{{ number_format($benefice, 0, ',', ' ') }} <span class="kpi-unit">FCFA</span></h3>
                <small class="text-muted">CA - Coût d'achat - Dépenses station</small>
            </div>
        </div>
        @endcan
        <div class="col-xl-3 col-lg-4 col-md-6">
            <div class="kpi-card">
                <div class="kpi-icon kpi-icon-red"><i class="fas fa-chart-line"></i></div>
                <p class="kpi-label">Dépenses</p>
                <h3>{{ number_format($depensesMois, 0, ',', ' ') }} <span class="kpi-unit">FCFA</span></h3>
                <small class="text-muted">Mois en cours</small>
            </div>
        </div>
        <div class="col-xl-3 col-lg-4 col-md-6">
            <div class="kpi-card">
                <div class="kpi-icon kpi-icon-teal"><i class="fas fa-users"></i></div>
                <p class="kpi-label">Personnel</p>
                <h3>{{ $personnelActif }}</h3>
                <small class="text-muted">Employés actifs</small>
            </div>
        </div>
    </div>

    {{-- Graphique + Alertes --}}
    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title"><i class="fas fa-chart-area mr-1"></i> Évolution du chiffre d'affaires</h3>
                    <span class="badge badge-primary">Mensuel</span>
                </div>
                <div class="card-body">
                    <canvas id="caChart" style="height: 280px;"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-exclamation-triangle text-warning mr-1"></i> Alertes importantes</h3>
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
                <div class="card-footer text-center">
                    <a href="#" class="text-primary">Voir toutes les alertes →</a>
                </div>
            </div>
        </div>
    </div>

    {{-- Tables --}}
    <div class="row">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title"><i class="fas fa-shopping-cart mr-1"></i> Dernières ventes</h3>
                    <a href="{{ route('ventes.index') }}" class="btn btn-primary btn-sm">Voir tout</a>
                </div>
                <div class="card-body table-responsive p-0">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Date</th>
                                @if(!$user->isGerant() || !$user->station_id)
                                <th>Station</th>
                                @endif
                                <th>Pompiste</th>
                                <th>Quantité (L)</th>
                                <th>Montant (FCFA)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($dernieresVentes as $vente)
                                <tr>
                                    <td>{{ $vente->created_at->format('d/m/Y H:i') }}</td>
                                    @if(!$user->isGerant() || !$user->station_id)
                                    <td>{{ $vente->pompe->station->nom ?? '—' }}</td>
                                    @endif
                                    <td>{{ $vente->user->name ?? '—' }}</td>
                                    <td>{{ number_format($vente->quantite, 2, ',', ' ') }}</td>
                                    <td class="text-success font-weight-bold">{{ number_format($vente->prix_total, 0, ',', ' ') }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center text-muted py-3">Aucune vente</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        @can('view_citernes')
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title"><i class="fas fa-truck mr-1"></i> Citernes en activité</h3>
                    <a href="{{ route('citernes.index') }}" class="btn btn-primary btn-sm">Voir tout</a>
                </div>
                <div class="card-body table-responsive p-0">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>N° Série</th>
                                <th>Produit</th>
                                <th>Capacité (L)</th>
                                <th>Contenu (L)</th>
                                <th>Statut</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($citernes as $citerne)
                                @php $pct = $citerne->capacite_max > 0 ? round($citerne->stock_actuel / $citerne->capacite_max * 100) : 0; @endphp
                                <tr>
                                    <td>{{ $citerne->numero_serie ?? $citerne->id }}</td>
                                    <td>{{ $citerne->produit_actuel_label }}</td>
                                    <td>{{ number_format($citerne->capacite_max, 0, ',', ' ') }}</td>
                                    <td>{{ number_format($citerne->stock_actuel, 0, ',', ' ') }}</td>
                                    <td>
                                        @if($pct > 70)
                                            <span class="badge badge-status badge-disponible">Disponible</span>
                                        @elseif($pct > 30)
                                            <span class="badge badge-status badge-en-charge">En charge</span>
                                        @elseif($pct > 10)
                                            <span class="badge badge-status badge-en-route">En route</span>
                                        @else
                                            <span class="badge badge-status badge-en-entretien">En entretien</span>
                                        @endif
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
        @endcan
    </div>

    {{-- Voyages citerne récents --}}
    @if($user->isAdmin())
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title"><i class="fas fa-route mr-1"></i> Voyages citerne récents</h3>
                    <a href="{{ route('voyages.index') }}" class="btn btn-primary btn-sm">Voir tout</a>
                </div>
                <div class="card-body table-responsive p-0">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Départ</th>
                                <th>Arrivée</th>
                                <th>Citerne</th>
                                <th class="text-right">Capacité (L)</th>
                                <th class="text-right">Recette (FCFA)</th>
                                <th class="text-right">Dépenses (FCFA)</th>
                                <th class="text-right">Bénéf. net (FCFA)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($voyages->take(5) as $v)
                                <tr>
                                    <td>{{ ($v->date_depart ?? $v->date_vente)?->format('d/m/Y') ?? '—' }}</td>
                                    <td>
                                        @if($v->date_arrivee)
                                            {{ $v->date_arrivee->format('d/m/Y') }}
                                        @else
                                            <span class="badge badge-warning">En voyage</span>
                                        @endif
                                    </td>
                                    <td>{{ $v->citerne?->libelle ?? '—' }}</td>
                                    <td class="text-right">{{ number_format($v->quantite, 0, ',', ' ') }}</td>
                                    <td class="text-right text-success font-weight-bold">{{ number_format($v->prix_total, 0, ',', ' ') }}</td>
                                    <td class="text-right text-danger">{{ number_format($v->total_depenses, 0, ',', ' ') }}</td>
                                    <td class="text-right font-weight-bold {{ $v->benefice_net >= 0 ? 'text-success' : 'text-danger' }}">{{ number_format($v->benefice_net, 0, ',', ' ') }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="7" class="text-center text-muted py-3">Aucun voyage citerne</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    @endif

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
        @can('gestion')
        <div class="col-xl-4 col-lg-4 col-md-6 col-6 mb-3">
            <a href="{{ route('approvisionnements.create') }}" class="quick-action">
                <div class="quick-action-icon" style="background:#007bff;"><i class="fas fa-truck-loading"></i></div>
                <div class="quick-action-text">
                    <strong>Charger citerne</strong>
                    <small>Ajouter un chargement</small>
                </div>
            </a>
        </div>
        @endcan
        @can('operations')
        <div class="col-xl-4 col-lg-4 col-md-6 col-6 mb-3">
            <a href="{{ route('depenses.create') }}" class="quick-action">
                <div class="quick-action-icon" style="background:#6f42c1;"><i class="fas fa-wallet"></i></div>
                <div class="quick-action-text">
                    <strong>Nouvelle dépense</strong>
                    <small>Enregistrer une dépense</small>
                </div>
            </a>
        </div>
        <div class="col-xl-4 col-lg-4 col-md-6 col-6 mb-3">
            <a href="{{ route('documents.create') }}" class="quick-action">
                <div class="quick-action-icon" style="background:#fd7e14;"><i class="fas fa-file-alt"></i></div>
                <div class="quick-action-text">
                    <strong>Nouveau document</strong>
                    <small>Créer un document</small>
                </div>
            </a>
        </div>
        @if(!$user->isGerant())
        <div class="col-xl-4 col-lg-4 col-md-6 col-6 mb-3">
            <a href="{{ route('clients.create') }}" class="quick-action">
                <div class="quick-action-icon" style="background:#17a2b8;"><i class="fas fa-user-plus"></i></div>
                <div class="quick-action-text">
                    <strong>Nouveau client</strong>
                    <small>Ajouter un client</small>
                </div>
            </a>
        </div>
        @endif
        @endcan
        @if(!$user->isGerant())
        @can('gestion')
        <div class="col-xl-4 col-lg-4 col-md-6 col-6 mb-3">
            <a href="{{ route('fournisseurs.create') }}" class="quick-action">
                <div class="quick-action-icon" style="background:#dc3545;"><i class="fas fa-truck"></i></div>
                <div class="quick-action-text">
                    <strong>Nouveau fournisseur</strong>
                    <small>Ajouter un fournisseur</small>
                </div>
            </a>
        </div>
        @endcan
        @endif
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
