@extends('adminlte::page')

@section('title', 'Détail voyage #' . $voyage->id)

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1>
            <i class="fas fa-route mr-2"></i> Voyage #{{ $voyage->id }}
            <span class="badge badge-warning ml-2">Citerne</span>
        </h1>
        <div>
            <a href="{{ route('voyages.index') }}" class="btn btn-default"><i class="fas fa-arrow-left"></i> Retour</a>
            <a href="{{ route('voyages.depenses.create', $voyage) }}" class="btn btn-warning">
                <i class="fas fa-plus mr-1"></i> Ajouter une dépense
            </a>
            @if($voyage->estEnVoyage())
                <form action="{{ route('voyages.retour', $voyage) }}" method="POST" class="form-inline d-inline-block ml-1">
                    @csrf
                    @method('PATCH')
                    <input type="date" name="date_arrivee" class="form-control form-control-sm @error('date_arrivee') is-invalid @enderror"
                           value="{{ old('date_arrivee', now()->format('Y-m-d')) }}" required>
                    <button type="submit" class="btn btn-success btn-sm ml-1">
                        <i class="fas fa-check mr-1"></i> Marquer le retour
                    </button>
                    @error('date_arrivee')<span class="invalid-feedback d-block">{{ $message }}</span>@enderror
                </form>
            @endif
        </div>
    </div>
@stop

@section('content')
    {{-- KPIs du voyage --}}
    <div class="row">
        <div class="col-lg-3 col-6">
            <div class="small-box bg-success">
                <div class="inner">
                    <h3>{{ number_format($voyage->prix_total, 0, ',', ' ') }}</h3>
                    <p>Recette (FCFA)</p>
                </div>
                <div class="icon"><i class="fas fa-cash-register"></i></div>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box bg-danger">
                <div class="inner">
                    <h3>{{ number_format($totalDepenses, 0, ',', ' ') }}</h3>
                    <p>Dépenses (FCFA)</p>
                </div>
                <div class="icon"><i class="fas fa-money-bill-wave"></i></div>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box {{ $beneficeNet >= 0 ? 'bg-primary' : 'bg-danger' }}">
                <div class="inner">
                    <h3>{{ number_format($beneficeNet, 0, ',', ' ') }}</h3>
                    <p>Bénéfice net (FCFA)</p>
                </div>
                <div class="icon"><i class="fas fa-coins"></i></div>
            </div>
        </div>
    </div>

    <div class="row">
        {{-- Infos du voyage --}}
        <div class="col-md-6">
            <div class="card card-outline card-primary">
                <div class="card-header"><h3 class="card-title"><i class="fas fa-info-circle mr-1"></i> Informations du voyage</h3></div>
                <div class="card-body p-0">
                    <table class="table table-striped mb-0">
                        <tr>
                            <th style="width:180px">Date de depart</th>
                            <td>{{ ($voyage->date_depart ?? $voyage->date_vente)?->format('d/m/Y') ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Date d'arrivee</th>
                            <td>
                                @if($voyage->date_arrivee)
                                    {{ $voyage->date_arrivee->format('d/m/Y') }}
                                @else
                                    <span class="badge badge-warning"><i class="fas fa-truck-moving mr-1"></i> En voyage</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Citerne</th>
                            <td>{{ $voyage->citerne?->libelle ?? '—' }}</td>
                        </tr>
                        <tr>
                            <th>Capacité</th>
                            <td>{{ number_format($voyage->quantite, 2, ',', ' ') }} L</td>
                        </tr>
                        <tr>
                            <th>Prix par litre voyage</th>
                            <td>{{ number_format($voyage->prix_unitaire, 0, ',', ' ') }} FCFA/L</td>
                        </tr>
                        <tr>
                            <th>Recette</th>
                            <td class="text-success font-weight-bold">{{ number_format($voyage->prix_total, 0, ',', ' ') }} FCFA</td>
                        </tr>
                        <tr>
                            <th>Enregistré par</th>
                            <td>{{ $voyage->user->name ?? '—' }}</td>
                        </tr>
                    </table>
                </div>
                <div class="card-footer">
                    <a href="{{ route('ventes.facture', $voyage) }}" class="btn btn-success btn-sm" target="_blank">
                        <i class="fas fa-print mr-1"></i> Imprimer facture
                    </a>
                </div>
            </div>
        </div>

        {{-- Répartition des dépenses par catégorie --}}
        <div class="col-md-6">
            <div class="card card-outline card-danger">
                <div class="card-header"><h3 class="card-title"><i class="fas fa-chart-pie mr-1"></i> Dépenses par catégorie</h3></div>
                <div class="card-body p-0">
                    @if($depensesParCategorie->count() > 0)
                        <table class="table table-striped mb-0">
                            <thead>
                                <tr>
                                    <th>Catégorie</th>
                                    <th class="text-center">Nb</th>
                                    <th class="text-right">Montant (FCFA)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($depensesParCategorie as $cat)
                                    <tr>
                                        <td>{{ $cat['label'] }}</td>
                                        <td class="text-center">{{ $cat['count'] }}</td>
                                        <td class="text-right font-weight-bold text-danger">{{ number_format($cat['total'], 0, ',', ' ') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr class="bg-light">
                                    <th>Total</th>
                                    <th class="text-center">{{ $depenses->count() }}</th>
                                    <th class="text-right text-danger">{{ number_format($totalDepenses, 0, ',', ' ') }}</th>
                                </tr>
                            </tfoot>
                        </table>
                    @else
                        <div class="text-center py-4 text-muted">
                            <i class="fas fa-check-circle fa-2x mb-2 text-success"></i>
                            <p>Aucune dépense enregistrée pour ce voyage.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Historique des actions --}}
    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-history mr-1"></i> Historique des actions</h3>
        </div>
        <div class="card-body p-0">
            <table class="table table-sm table-hover mb-0">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Utilisateur</th>
                        <th>Action</th>
                        <th>Description</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                        <tr>
                            <td class="text-nowrap">{{ $log->created_at->format('d/m/Y H:i') }}</td>
                            <td>{{ $log->user->name ?? '—' }}</td>
                            <td>
                                @switch($log->action)
                                    @case('voyage_cree')
                                    @case('create')
                                        <span class="badge badge-success"><i class="fas fa-plus mr-1"></i>Création</span>
                                        @break
                                    @case('voyage_depense_ajoutee')
                                    @case('depense_ajoutee')
                                        <span class="badge badge-warning"><i class="fas fa-money-bill-wave mr-1"></i>Dépense ajoutée</span>
                                        @break
                                    @case('depense_modifiee')
                                        <span class="badge badge-info"><i class="fas fa-edit mr-1"></i>Dépense modifiée</span>
                                        @break
                                    @case('depense_supprimee')
                                        <span class="badge badge-danger"><i class="fas fa-trash mr-1"></i>Dépense supprimée</span>
                                        @break
                                    @case('voyage_facture')
                                        <span class="badge badge-primary"><i class="fas fa-file-invoice mr-1"></i>Facture</span>
                                        @break
                                    @case('voyage_consulte')
                                        <span class="badge badge-light text-dark"><i class="fas fa-eye mr-1"></i>Consultation</span>
                                        @break
                                    @case('vente_modifiee')
                                        <span class="badge badge-info"><i class="fas fa-edit mr-1"></i>Modification</span>
                                        @break
                                    @case('vente_supprimee')
                                        <span class="badge badge-danger"><i class="fas fa-trash mr-1"></i>Suppression</span>
                                        @break
                                    @default
                                        <span class="badge badge-secondary">{{ $log->action }}</span>
                                @endswitch
                            </td>
                            <td>{{ $log->description }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-3">Aucune action enregistrée.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Liste détaillée des dépenses --}}
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="card-title"><i class="fas fa-list mr-1"></i> Dépenses du voyage</h3>
            <a href="{{ route('voyages.depenses.create', $voyage) }}" class="btn btn-warning btn-sm">
                <i class="fas fa-plus mr-1"></i> Ajouter
            </a>
        </div>
        <div class="card-body p-0">
            <table class="table table-striped table-hover mb-0">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Catégorie</th>
                        <th>Description</th>
                        <th>Source</th>
                        <th class="text-right">Montant (FCFA)</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($depenses as $dep)
                        <tr>
                            <td>{{ $dep->date_depense?->format('d/m/Y') }}</td>
                            <td><span class="badge badge-light">{{ $dep->category_label }}</span></td>
                            <td>{{ $dep->description ?? '—' }}</td>
                            <td>
                                <span class="badge badge-{{ $dep->source_argent === 'station' ? 'warning' : 'info' }}">
                                    {{ $dep->source_label }}
                                </span>
                            </td>
                            <td class="text-right font-weight-bold text-danger">{{ number_format($dep->montant, 0, ',', ' ') }}</td>
                            <td class="text-right text-nowrap">
                                <a href="{{ route('depenses.show', $dep) }}" class="btn btn-xs btn-info"><i class="fas fa-eye"></i></a>
                                <a href="{{ route('depenses.edit', $dep) }}" class="btn btn-xs btn-warning"><i class="fas fa-edit"></i></a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">Aucune dépense pour ce voyage.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@stop
