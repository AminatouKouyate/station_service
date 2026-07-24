@extends('adminlte::page')

@section('title', 'Rapports et Statistiques')

@section('css')
    @vite('resources/css/dashboard.css')
@stop

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1><i class="fas fa-chart-bar mr-1"></i> Rapports et Statistiques
            @if($isAdmin && $selectedStationId)
                <small class="text-muted">— {{ $stations->firstWhere('id', $selectedStationId)->nom ?? '' }}</small>
            @endif
        </h1>
    </div>
@stop

@section('content')
    @php $user = auth()->user(); @endphp

    {{-- Filtres --}}
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-filter mr-1"></i> Filtrer par période @if($isAdmin) et par station @endif</h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('rapports.index') }}" method="GET" class="form-inline">
                        @if($isAdmin)
                        <div class="form-group mr-3 mb-2">
                            <label for="station_id" class="mr-2">Station :</label>
                            <select name="station_id" id="station_id" class="form-control form-control-sm">
                                <option value="">— Toutes les stations —</option>
                                @foreach($stations as $station)
                                    <option value="{{ $station->id }}" {{ $selectedStationId == $station->id ? 'selected' : '' }}>
                                        {{ $station->nom }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        @endif
                        <div class="form-group mr-3 mb-2">
                            <label for="start_date" class="mr-2">Date début :</label>
                            <input type="date" name="start_date" id="start_date" class="form-control form-control-sm"
                                   value="{{ $startDate }}">
                        </div>
                        <div class="form-group mr-3 mb-2">
                            <label for="end_date" class="mr-2">Date fin :</label>
                            <input type="date" name="end_date" id="end_date" class="form-control form-control-sm"
                                   value="{{ $endDate }}">
                        </div>
                        <button type="submit" class="btn btn-primary btn-sm mb-2">
                            <i class="fas fa-search mr-1"></i> Filtrer
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- KPI Cards --}}
    <div class="row">
        @if($user->isAdmin())
        <div class="col-xl-3 col-lg-4 col-md-6">
            <div class="kpi-card">
                <div class="kpi-icon kpi-icon-green"><i class="fas fa-cash-register"></i></div>
                <p class="kpi-label">Ventes Totales</p>
                <h3>{{ number_format($ventesTotales, 0, ',', ' ') }} <span class="kpi-unit">FCFA</span></h3>
                <small class="text-muted">Sur la période</small>
            </div>
        </div>
        <div class="col-xl-3 col-lg-4 col-md-6">
            <div class="kpi-card">
                <div class="kpi-icon kpi-icon-teal"><i class="fas fa-chart-line"></i></div>
                <p class="kpi-label">Bénéfice</p>
                <h3 class="{{ $benefice >= 0 ? 'text-success' : 'text-danger' }}">{{ number_format($benefice, 0, ',', ' ') }} <span class="kpi-unit">FCFA</span></h3>
                <small class="text-muted">Ventes - achats - dépenses</small>
            </div>
        </div>
        @endif
        <div class="col-xl-3 col-lg-4 col-md-6">
            <div class="kpi-card">
                <div class="kpi-icon kpi-icon-orange"><i class="fas fa-gas-pump"></i></div>
                <p class="kpi-label">Stock Restant</p>
                <h3>{{ number_format($stockRestant, 2, ',', ' ') }} <span class="kpi-unit">L</span></h3>
                <small class="text-muted">Stock disponible</small>
            </div>
        </div>
        @if(!$user->isGerant())
        <div class="col-xl-3 col-lg-4 col-md-6">
            <div class="kpi-card">
                <div class="kpi-icon kpi-icon-red"><i class="fas fa-money-bill-wave"></i></div>
                <p class="kpi-label">Dépenses</p>
                <h3>{{ number_format($depensesTotales, 0, ',', ' ') }} <span class="kpi-unit">FCFA</span></h3>
                <small class="text-muted">Sur la période</small>
            </div>
        </div>
        @endif
    </div>

    <div class="row">
        {{-- Produit le plus vendu --}}
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-trophy mr-1"></i> Produit le plus vendu</h3>
                </div>
                <div class="card-body">
                    @if($produitPlusVendu)
                        <div class="text-center">
                            <h4 class="font-weight-bold">{{ $produitPlusVendu->produit->nom ?? 'N/A' }}</h4>
                            <p class="text-muted mb-0">Quantité vendue : {{ number_format($produitPlusVendu->total_quantite, 2, ',', ' ') }} L</p>
                        </div>
                    @else
                        <p class="text-center text-muted mb-0">Aucune vente enregistrée</p>
                    @endif
                </div>
            </div>
        </div>

        {{-- Résumé période --}}
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-clipboard-list mr-1"></i> Résumé période</h3>
                </div>
                <div class="card-body">
                    <dl class="row mb-0">
                        @if(!$user->isGerant())
                        <dt class="col-sm-8">Ventes totales :</dt>
                        <dd class="col-sm-4">{{ number_format($ventesTotales, 0, ',', ' ') }} FCFA</dd>
                        @endif

                        <dt class="col-sm-8">Quantité vendue :</dt>
                        <dd class="col-sm-4">{{ number_format($quantiteVendue, 2, ',', ' ') }} L</dd>

                        @if($user->isAdmin())
                        <dt class="col-sm-8">Achats (approvisionnements) :</dt>
                        <dd class="col-sm-4">{{ number_format($achatsTotaux, 0, ',', ' ') }} FCFA</dd>

                        <dt class="col-sm-8">Dépenses :</dt>
                        <dd class="col-sm-4">{{ number_format($depensesTotales, 0, ',', ' ') }} FCFA</dd>

                        <dt class="col-sm-8"><strong>Bénéfice :</strong></dt>
                        <dd class="col-sm-4"><strong class="{{ $benefice >= 0 ? 'text-success' : 'text-danger' }}">{{ number_format($benefice, 0, ',', ' ') }} FCFA</strong></dd>
                        @endif
                    </dl>
                </div>
            </div>
        </div>
    </div>

    {{-- Ventes journalières --}}
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-calendar-day mr-1"></i> Ventes journalières (30 derniers jours)</h3>
                </div>
                <div class="card-body table-responsive p-0">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Quantité (L)</th>
                                @if(!$user->isGerant())
                                <th>Montant (FCFA)</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($ventesJournalieres as $vente)
                                <tr>
                                    <td>{{ \Carbon\Carbon::parse($vente->date)->format('d/m/Y') }}</td>
                                    <td>{{ number_format($vente->total_quantite, 2, ',', ' ') }}</td>
                                    @if(!$user->isGerant())
                                    <td>{{ number_format($vente->total_montant, 0, ',', ' ') }}</td>
                                    @endif
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted py-3">Aucune vente</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Ventes mensuelles --}}
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-calendar-alt mr-1"></i> Ventes mensuelles (12 derniers mois)</h3>
                </div>
                <div class="card-body table-responsive p-0">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Mois</th>
                                <th>Quantité (L)</th>
                                @if(!$user->isGerant())
                                <th>Montant (FCFA)</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($ventesMensuelles as $vente)
                                <tr>
                                    <td>{{ str_pad($vente->mois, 2, '0', STR_PAD_LEFT) }}/{{ $vente->annee }}</td>
                                    <td>{{ number_format($vente->total_quantite, 2, ',', ' ') }}</td>
                                    @if(!$user->isGerant())
                                    <td>{{ number_format($vente->total_montant, 0, ',', ' ') }}</td>
                                    @endif
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted py-3">Aucune vente</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Statistiques par produit --}}
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-boxes mr-1"></i> Statistiques par produit (période sélectionnée)</h3>
                </div>
                <div class="card-body table-responsive p-0">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Produit</th>
                                <th>Stock actuel (L)</th>
                                <th>Quantité vendue (L)</th>
                                @if($user->isAdmin())
                                <th>Montant ventes (FCFA)</th>
                                <th>Coût d'achat (FCFA)</th>
                                <th>Bénéfice (FCFA)</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($statsProduits as $stat)
                                <tr>
                                    <td>{{ $stat['nom'] }}</td>
                                    <td>{{ number_format($stat['stock'], 2, ',', ' ') }}</td>
                                    <td>{{ number_format($stat['ventes_quantite'], 2, ',', ' ') }}</td>
                                    @if($user->isAdmin())
                                    <td>{{ number_format($stat['ventes_montant'], 0, ',', ' ') }}</td>
                                    <td>{{ number_format($stat['ventes_cout_achat'], 0, ',', ' ') }}</td>
                                    <td class="{{ ($stat['ventes_benefice'] ?? 0) >= 0 ? 'text-success font-weight-bold' : 'text-danger font-weight-bold' }}">
                                        {{ number_format($stat['ventes_benefice'] ?? 0, 0, ',', ' ') }}
                                    </td>
                                    @endif
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-3">Aucun produit</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@stop
