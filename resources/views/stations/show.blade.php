@extends('adminlte::page')

@section('title', $station->nom)

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1><i class="fas fa-building mr-2"></i> {{ $station->nom }}
            @if($station->is_active)
                <span class="badge badge-status badge-disponible">Active</span>
            @else
                <span class="badge badge-status badge-en-entretien">Inactive</span>
            @endif
        </h1>
        <div>
            <a href="{{ route('stations.index') }}" class="btn btn-default"><i class="fas fa-arrow-left"></i> Retour</a>
            <a href="{{ route('stations.edit', $station) }}" class="btn btn-info"><i class="fas fa-edit"></i> Modifier</a>
        </div>
    </div>
@stop

@section('content')
    @php $user = auth()->user(); @endphp

    {{-- KPIs --}}
    <div class="row">
        <div class="col-xl-3 col-lg-4 col-md-6">
            <div class="kpi-card">
                <div class="kpi-icon kpi-icon-green"><i class="fas fa-cash-register"></i></div>
                <p class="kpi-label">Ventes</p>
                <h3>{{ number_format($totalVentes, 0, ',', ' ') }} <span class="kpi-unit">FCFA</span></h3>
                <small class="text-success">Total des ventes</small>
            </div>
        </div>
        @if(!$user->isGerant())
        <div class="col-xl-3 col-lg-4 col-md-6">
            <div class="kpi-card">
                <div class="kpi-icon kpi-icon-red"><i class="fas fa-money-bill-wave"></i></div>
                <p class="kpi-label">Dépenses</p>
                <h3>{{ number_format($totalDepenses, 0, ',', ' ') }} <span class="kpi-unit">FCFA</span></h3>
                <small class="text-danger">Total des frais</small>
            </div>
        </div>
        @endif
        @cannot('view_prix_achat')
        <div class="col-xl-3 col-lg-4 col-md-6">
            <div class="kpi-card">
                <div class="kpi-icon kpi-icon-orange"><i class="fas fa-truck"></i></div>
                <p class="kpi-label">Approvisionnements</p>
                <h3>{{ number_format($totalLitresAppros, 0, ',', ' ') }} <span class="kpi-unit">L</span></h3>
                <small class="text-muted">Volume approvisionné</small>
            </div>
        </div>
        @endcannot
        @can('view_prix_achat')
        <div class="col-xl-3 col-lg-4 col-md-6">
            <div class="kpi-card">
                <div class="kpi-icon kpi-icon-orange"><i class="fas fa-truck"></i></div>
                <p class="kpi-label">Approvisionnements</p>
                <h3>{{ number_format($totalAppros, 0, ',', ' ') }} <span class="kpi-unit">FCFA</span></h3>
                <small class="text-muted">Coût total appros</small>
            </div>
        </div>
        <div class="col-xl-3 col-lg-4 col-md-6">
            <div class="kpi-card">
                <div class="kpi-icon kpi-icon-teal"><i class="fas fa-chart-line"></i></div>
                <p class="kpi-label">Bénéfice</p>
                <h3 class="{{ $benefice >= 0 ? 'text-success' : 'text-danger' }}">{{ number_format($benefice, 0, ',', ' ') }} <span class="kpi-unit">FCFA</span></h3>
                <small class="text-muted">Ventes − Dépenses</small>
            </div>
        </div>
        @endcan
    </div>

    {{-- Index journalier + Stock --}}
    <div class="row">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title"><i class="fas fa-chart-bar mr-1"></i> Index journalier</h3>
                    <form action="{{ route('stations.show', $station) }}" method="GET" class="form-inline">
                        <input type="date" name="date" class="form-control form-control-sm mr-2" value="{{ $date }}">
                        <button type="submit" class="btn btn-sm btn-primary"><i class="fas fa-filter"></i></button>
                    </form>
                </div>
                <div class="card-body p-0">
                    <table class="table table-hover mb-0">
                        <thead><tr><th>Produit</th><th class="text-right">Quantité (L)</th><th class="text-right">Montant (FCFA)</th></tr></thead>
                        <tbody>
                            @forelse($indexJournalier as $idx)
                                <tr>
                                    <td><i class="fas fa-gas-pump text-primary mr-1"></i> {{ $idx->produit->nom ?? '—' }}</td>
                                    <td class="text-right">{{ number_format($idx->total_quantite, 2, ',', ' ') }}</td>
                                    <td class="text-right font-weight-bold">{{ number_format($idx->total_montant, 0, ',', ' ') }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="text-center text-muted py-3">Aucune vente ce jour</td></tr>
                            @endforelse
                        </tbody>
                        <tfoot class="bg-light">
                            <tr>
                                <th>Total</th>
                                <th class="text-right">{{ number_format($totalLitresJour, 2, ',', ' ') }} L</th>
                                <th class="text-right text-success">{{ number_format($totalJournalier, 0, ',', ' ') }} FCFA</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-boxes mr-1"></i> Stock disponible</h3>
                </div>
                <div class="card-body p-0">
                    <table class="table table-hover mb-0">
                        <thead><tr><th>Produit</th><th class="text-right">Stock (L)</th><th>Niveau</th></tr></thead>
                        <tbody>
                            @forelse($stockParProduit as $sp)
                                @php $niv = $sp->stock > 1000 ? 'success' : ($sp->stock > 500 ? 'warning' : 'danger'); @endphp
                                <tr>
                                    <td><i class="fas fa-gas-pump text-primary mr-1"></i> {{ $sp->produit->nom ?? '—' }}</td>
                                    <td class="text-right font-weight-bold">{{ number_format($sp->stock, 0, ',', ' ') }}</td>
                                    <td>
                                        @if($sp->stock > 1000)
                                            <span class="badge badge-status badge-disponible">OK</span>
                                        @elseif($sp->stock > 500)
                                            <span class="badge badge-status badge-en-charge">Moyen</span>
                                        @else
                                            <span class="badge badge-status badge-en-entretien">Faible</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="text-center text-muted py-3">Aucun stock</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Historique approvisionnements --}}
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="card-title"><i class="fas fa-history mr-1"></i> Derniers approvisionnements</h3>
            <span class="badge badge-primary">{{ $approsRecents->count() }} récent(s)</span>
        </div>
        <div class="card-body table-responsive p-0">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Produit</th>
                        <th>Citerne</th>
                        <th class="text-right">Quantité (L)</th>
                        <th>Statut</th>
                        <th class="text-right"></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($approsRecents as $a)
                        <tr>
                            <td>{{ $a->date_approvisionnement->format('d/m/Y') }}</td>
                            <td>{{ $a->produit->nom ?? '—' }}</td>
                            <td>{{ $a->citerne?->libelle ?? '—' }}</td>
                            <td class="text-right">{{ number_format($a->quantite, 0, ',', ' ') }}</td>
                            <td>
                                @if($a->statut === 'valide')
                                    <span class="badge badge-status badge-disponible">Validé</span>
                                @elseif($a->statut === 'en_attente')
                                    <span class="badge badge-status badge-en-charge">En attente</span>
                                @else
                                    <span class="badge badge-status badge-en-entretien">Rejeté</span>
                                @endif
                            </td>
                            <td class="text-right">
                                <a href="{{ route('approvisionnements.show', $a) }}" class="btn btn-xs btn-info"><i class="fas fa-eye"></i></a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                <i class="fas fa-truck fa-2x mb-2 d-block"></i>
                                Aucun approvisionnement enregistré.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Ventes + Personnel --}}
    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title"><i class="fas fa-shopping-cart mr-1"></i> Dernières Ventes</h3>
                    <a href="{{ route('ventes.index') }}" class="btn btn-primary btn-sm">Voir tout</a>
                </div>
                <div class="card-body table-responsive p-0">
                    <table class="table table-hover mb-0">
                        <thead><tr><th>Date</th><th>Produit</th><th>Pompiste</th><th class="text-right">Quantité</th><th class="text-right">Montant</th></tr></thead>
                        <tbody>
                            @forelse($ventes as $v)
                                <tr>
                                    <td>{{ $v->date_vente->format('d/m/Y') }}</td>
                                    <td>{{ $v->produit->nom ?? '—' }}</td>
                                    <td>{{ $v->user->name ?? '—' }}</td>
                                    <td class="text-right">{{ number_format($v->quantite, 2, ',', ' ') }} L</td>
                                    <td class="text-right text-success font-weight-bold">{{ number_format($v->prix_total, 0, ',', ' ') }}</td>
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
                    <h3 class="card-title"><i class="fas fa-users mr-1"></i> Personnel</h3>
                    <span class="badge badge-primary">{{ $station->users->count() }}</span>
                </div>
                <div class="card-body p-0">
                    <table class="table table-hover mb-0">
                        <tbody>
                            @forelse($station->users as $u)
                                <tr>
                                    <td><i class="fas fa-user-circle text-muted mr-1"></i> {{ $u->name }}</td>
                                    <td class="text-right"><span class="badge badge-status badge-en-route">{{ ucfirst($u->role) }}</span></td>
                                </tr>
                            @empty
                                <tr><td class="text-center text-muted py-3">Aucun personnel</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@stop
