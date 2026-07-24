@extends('adminlte::page')
@section('title', $citerne->nom)
@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1><i class="fas fa-truck mr-1"></i> {{ $citerne->nom }}
            @php $pct = $citerne->capacite_max > 0 ? round($citerne->stock_actuel / $citerne->capacite_max * 100) : 0; @endphp
            <span class="badge badge-{{ $pct > 50 ? 'success' : ($pct > 20 ? 'warning' : 'danger') }}">{{ $pct }}%</span>
        </h1>
        <div>
            <a href="{{ route('citernes.index') }}" class="btn btn-default"><i class="fas fa-arrow-left"></i> Retour</a>
            <a href="{{ route('citernes.edit', $citerne) }}" class="btn btn-info"><i class="fas fa-edit"></i> Modifier</a>
            <a href="{{ route('citernes.approvisionner', $citerne) }}" class="btn btn-success ml-2">
                <i class="fas fa-truck-loading mr-1"></i> Approvisionner
            </a>
        </div>
    </div>
@stop
@section('content')
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <button type="button" class="close" data-dismiss="alert">&times;</button>
            {{ session('success') }}
        </div>
    @endif

    {{-- Infos citerne --}}
    <div class="row">
        <div class="col-md-12">
            <div class="card card-outline card-primary">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3"><strong>Identifiant :</strong> {{ $citerne->libelle }}</div>
                        <div class="col-md-2"><strong>Produit actuel :</strong> {{ $citerne->produit_actuel_label }}</div>
                        <div class="col-md-2"><strong>Capacité :</strong> {{ number_format($citerne->capacite_max, 0, ',', ' ') }} L</div>
                        <div class="col-md-2"><strong>Stock actuel :</strong> {{ number_format($citerne->stock_actuel, 0, ',', ' ') }} L</div>
                        <div class="col-md-2"><strong>Disponible :</strong> {{ number_format($citerne->disponible, 0, ',', ' ') }} L</div>
                        <div class="col-md-2"><strong>Plaque AV :</strong> {{ $citerne->plaque_avant ?? '—' }}</div>
                        <div class="col-md-2"><strong>Plaque AR :</strong> {{ $citerne->plaque_arriere ?? '—' }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- KPIs --}}
    <div class="row">
        <div class="col-lg-3 col-6">
            <div class="small-box bg-success"><div class="inner"><h3>{{ number_format($totalVentes, 0, ',', ' ') }}</h3><p>Ventes (FCFA)</p></div><div class="icon"><i class="fas fa-cash-register"></i></div></div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box bg-info"><div class="inner"><h3>{{ number_format($totalLitresJour, 0, ',', ' ') }} L</h3><p>Litres vendus</p></div><div class="icon"><i class="fas fa-gas-pump"></i></div></div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box bg-danger"><div class="inner"><h3>{{ number_format($totalDepenses, 0, ',', ' ') }}</h3><p>Dépenses (FCFA)</p></div><div class="icon"><i class="fas fa-money-bill-wave"></i></div></div>
        </div>
        @can('view_prix_achat')
        <div class="col-lg-3 col-6">
            <div class="small-box {{ ($benefice - $totalDepenses) >= 0 ? 'bg-primary' : 'bg-danger' }}"><div class="inner"><h3>{{ number_format($benefice - $totalDepenses, 0, ',', ' ') }}</h3><p>Bénéfice net (FCFA)</p></div><div class="icon"><i class="fas fa-chart-line"></i></div></div>
        </div>
        @endcan
    </div>

    {{-- Stock visuel + filtre date --}}
    <div class="row">
        <div class="col-lg-6">
            <div class="card card-primary card-outline">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title"><i class="fas fa-tachometer-alt mr-1"></i> Niveau de stock</h3>
                    <form action="{{ route('citernes.show', $citerne) }}" method="GET" class="form-inline">
                        <input type="date" name="date" class="form-control form-control-sm mr-2" value="{{ $date }}">
                        <button type="submit" class="btn btn-sm btn-primary"><i class="fas fa-filter"></i></button>
                    </form>
                </div>
                <div class="card-body">
                    <div class="d-flex align-items-center mb-2">
                        <strong class="mr-3">{{ $citerne->produit_actuel_label }}</strong>
                        <div class="progress flex-grow-1" style="height: 25px;">
                            <div class="progress-bar {{ $pct > 50 ? 'bg-success' : ($pct > 20 ? 'bg-warning' : 'bg-danger') }}" style="width: {{ $pct }}%;">
                                {{ $pct }}%
                            </div>
                        </div>
                    </div>
                    <p class="text-muted mb-0">
                        {{ number_format($citerne->stock_actuel, 0, ',', ' ') }} L / {{ number_format($citerne->capacite_max, 0, ',', ' ') }} L
                        — <strong>{{ number_format($citerne->disponible, 0, ',', ' ') }} L disponibles</strong>
                    </p>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card card-warning card-outline">
                <div class="card-header"><h3 class="card-title"><i class="fas fa-truck-loading mr-1"></i> Derniers approvisionnements</h3></div>
                <div class="card-body table-responsive p-0">
                    <table class="table table-striped table-sm mb-0">
                        <thead><tr><th>Date</th><th>Produit</th><th>Fournisseur</th><th>Quantité</th><th>Montant</th><th>Statut</th></tr></thead>
                        <tbody>
                            @forelse($appros as $a)
                                <tr>
                                    <td>{{ $a->date_approvisionnement->format('d/m/Y') }}</td>
                                    <td>{{ $a->produit->nom ?? $citerne->produit_actuel_label ?? '—' }}</td>
                                    <td>{{ $a->fournisseur->nom ?? '—' }}</td>
                                    <td>{{ number_format($a->quantite, 0, ',', ' ') }} L</td>
                                    <td class="font-weight-bold">{{ number_format($a->prix_total, 0, ',', ' ') }}</td>
                                    <td>
                                        @if($a->statut === 'valide')
                                            <span class="badge badge-success">Validé</span>
                                        @elseif($a->statut === 'en_attente')
                                            <span class="badge badge-warning">En attente</span>
                                        @else
                                            <span class="badge badge-danger">Rejeté</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center text-muted py-3">Aucun approvisionnement</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Ventes + Dépenses --}}
    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header"><h3 class="card-title"><i class="fas fa-shopping-cart mr-1"></i> Dernières ventes</h3></div>
                <div class="card-body table-responsive p-0">
                    <table class="table table-striped table-sm mb-0">
                        <thead><tr><th>Date</th><th>Client</th><th>Produit</th><th class="text-right">Quantité</th><th class="text-right">Montant</th>@can('view_prix_achat')<th class="text-right">Dépenses</th><th class="text-right">Bénéf. net</th>@endcan<th></th></tr></thead>
                        <tbody>
                            @forelse($ventes as $v)
                                @php
                                    $vDepenses = $v->depenses->sum('montant');
                                    $vBenefNet = (float)$v->prix_total - (float)($v->cout_achat ?? 0) - $vDepenses;
                                @endphp
                                <tr>
                                    <td>{{ $v->date_vente->format('d/m/Y') }}</td>
                                    <td>{{ $v->client->nom ?? ($v->user->name ?? '—') }}</td>
                                    <td>{{ $v->produit->nom ?? '—' }}</td>
                                    <td class="text-right">{{ number_format($v->quantite, 2, ',', ' ') }} L</td>
                                    <td class="text-right text-success font-weight-bold">{{ number_format($v->prix_total, 0, ',', ' ') }}</td>
                                    @can('view_prix_achat')
                                    <td class="text-right text-danger">{{ number_format($vDepenses, 0, ',', ' ') }}</td>
                                    <td class="text-right font-weight-bold {{ $vBenefNet >= 0 ? 'text-success' : 'text-danger' }}">{{ number_format($vBenefNet, 0, ',', ' ') }}</td>
                                    @endcan
                                    <td class="text-right">@can('admin')<a href="{{ route('voyages.show', $v) }}" class="btn btn-xs btn-info" title="Détail"><i class="fas fa-eye"></i></a>@endcan</td>
                                </tr>
                            @empty
                                <tr><td colspan="{{ auth()->user()->isAdmin() ? 8 : 6 }}" class="text-center text-muted py-3">Aucune vente</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header"><h3 class="card-title"><i class="fas fa-money-bill-wave mr-1"></i> Dernières dépenses</h3></div>
                <div class="card-body table-responsive p-0">
                    <table class="table table-striped table-sm mb-0">
                        <thead><tr><th>Date</th><th>Catégorie</th><th>Voyage</th><th>Montant</th></tr></thead>
                        <tbody>
                            @forelse($depenses as $d)
                                <tr>
                                    <td>{{ $d->date_depense->format('d/m/Y') }}</td>
                                    <td>{{ $d->category_label }}</td>
                                    <td>
                                        @if($d->vente_id)
                                            @can('admin')
                                                <a href="{{ route('voyages.show', $d->vente_id) }}" class="badge badge-info">V#{{ $d->vente_id }}</a>
                                            @else
                                                <span class="badge badge-info">V#{{ $d->vente_id }}</span>
                                            @endcan
                                        @else
                                            <span class="badge badge-light">Général</span>
                                        @endif
                                    </td>
                                    <td class="text-right text-danger font-weight-bold">{{ number_format($d->montant, 0, ',', ' ') }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center text-muted py-3">Aucune dépense</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@stop
