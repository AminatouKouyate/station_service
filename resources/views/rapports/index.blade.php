@extends('adminlte::page')

@section('title', 'Rapports et Statistiques')

@section('content_header')
    <h1>Rapports et Statistiques</h1>
@stop

@section('content')
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Filtrer par période</h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('rapports.index') }}" method="GET" class="form-inline">
                        <div class="form-group mr-3">
                            <label for="start_date" class="mr-2">Date début:</label>
                            <input type="date" name="start_date" id="start_date" class="form-control"
                                   value="{{ $startDate }}">
                        </div>
                        <div class="form-group mr-3">
                            <label for="end_date" class="mr-2">Date fin:</label>
                            <input type="date" name="end_date" id="end_date" class="form-control"
                                   value="{{ $endDate }}">
                        </div>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-search"></i> Filtrer
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistiques principales -->
    <div class="row">
        <div class="col-lg-3 col-6">
            <div class="small-box bg-success">
                <div class="inner">
                    <h3>{{ number_format($ventesTotales, 0, ',', ' ') }}</h3>
                    <p>Ventes Totales (FCFA)</p>
                </div>
                <div class="icon">
                    <i class="fas fa-cash-register"></i>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box bg-info">
                <div class="inner">
                    <h3>{{ number_format($benefice, 0, ',', ' ') }}</h3>
                    <p>Bénéfice (FCFA)</p>
                </div>
                <div class="icon">
                    <i class="fas fa-chart-line"></i>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box bg-warning">
                <div class="inner">
                    <h3>{{ number_format($stockRestant, 2, ',', ' ') }}</h3>
                    <p>Stock Restant (L)</p>
                </div>
                <div class="icon">
                    <i class="fas fa-gas-pump"></i>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box bg-danger">
                <div class="inner">
                    <h3>{{ number_format($depensesTotales, 0, ',', ' ') }}</h3>
                    <p>Dépenses (FCFA)</p>
                </div>
                <div class="icon">
                    <i class="fas fa-money-bill-wave"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Produit le plus vendu -->
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Produit le plus vendu</h3>
                </div>
                <div class="card-body">
                    @if($produitPlusVendu)
                        <div class="text-center">
                            <h4>{{ $produitPlusVendu->produit->nom ?? 'N/A' }}</h4>
                            <p class="text-muted">Quantité vendue: {{ number_format($produitPlusVendu->total_quantite, 2, ',', ' ') }} L</p>
                        </div>
                    @else
                        <p class="text-center text-muted">Aucune vente enregistrée</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Statistiques détaillées -->
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Résumé période</h3>
                </div>
                <div class="card-body">
                    <dl class="row">
                        <dt class="col-sm-8">Ventes totales:</dt>
                        <dd class="col-sm-4">{{ number_format($ventesTotales, 0, ',', ' ') }} FCFA</dd>

                        <dt class="col-sm-8">Quantité vendue:</dt>
                        <dd class="col-sm-4">{{ number_format($quantiteVendue, 2, ',', ' ') }} L</dd>

                        <dt class="col-sm-8">Achats (approvisionnements):</dt>
                        <dd class="col-sm-4">{{ number_format($achatsTotaux, 0, ',', ' ') }} FCFA</dd>

                        <dt class="col-sm-8">Dépenses:</dt>
                        <dd class="col-sm-4">{{ number_format($depensesTotales, 0, ',', ' ') }} FCFA</dd>

                        <dt class="col-sm-8"><strong>Bénéfice:</strong></dt>
                        <dd class="col-sm-4"><strong>{{ number_format($benefice, 0, ',', ' ') }} FCFA</strong></dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>

    <!-- Ventes journalières -->
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Ventes journalières (30 derniers jours)</h3>
                </div>
                <div class="card-body table-responsive p-0">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Quantité (L)</th>
                                <th>Montant (FCFA)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($ventesJournalieres as $vente)
                                <tr>
                                    <td>{{ \Carbon\Carbon::parse($vente->date)->format('d/m/Y') }}</td>
                                    <td>{{ number_format($vente->total_quantite, 2, ',', ' ') }}</td>
                                    <td>{{ number_format($vente->total_montant, 0, ',', ' ') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted">Aucune vente</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Ventes mensuelles -->
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Ventes mensuelles (12 derniers mois)</h3>
                </div>
                <div class="card-body table-responsive p-0">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Mois</th>
                                <th>Quantité (L)</th>
                                <th>Montant (FCFA)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($ventesMensuelles as $vente)
                                <tr>
                                    <td>{{ str_pad($vente->mois, 2, '0', STR_PAD_LEFT) }}/{{ $vente->annee }}</td>
                                    <td>{{ number_format($vente->total_quantite, 2, ',', ' ') }}</td>
                                    <td>{{ number_format($vente->total_montant, 0, ',', ' ') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted">Aucune vente</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistiques par produit -->
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Statistiques par produit (période sélectionnée)</h3>
                </div>
                <div class="card-body table-responsive p-0">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Produit</th>
                                <th>Stock actuel (L)</th>
                                <th>Quantité vendue (L)</th>
                                <th>Montant ventes (FCFA)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($statsProduits as $stat)
                                <tr>
                                    <td>{{ $stat['nom'] }}</td>
                                    <td>{{ number_format($stat['stock'], 2, ',', ' ') }}</td>
                                    <td>{{ number_format($stat['ventes_quantite'], 2, ',', ' ') }}</td>
                                    <td>{{ number_format($stat['ventes_montant'], 0, ',', ' ') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted">Aucun produit</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@stop
