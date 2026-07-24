@extends('adminlte::page')

@section('title', 'Approvisionnements')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1><i class="fas fa-truck-loading mr-2"></i> Tableau de bord — Approvisionnements</h1>
        @can('operations')
        <a href="{{ route('approvisionnements.create') }}" class="btn btn-warning">
            <i class="fas fa-plus mr-1"></i> Demander un approvisionnement
        </a>
        @endcan
    </div>
@stop

@section('content')
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <button type="button" class="close" data-dismiss="alert">&times;</button>
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            <button type="button" class="close" data-dismiss="alert">&times;</button>
            {{ session('error') }}
        </div>
    @endif

    {{-- Filtres --}}
    <div class="card card-outline card-primary mb-3">
        <div class="card-body py-2">
            <form action="{{ route('approvisionnements.index') }}" method="GET" class="form-inline flex-wrap" style="gap:0.5rem;">
                <div class="form-group">
                    <input type="text" name="search" class="form-control form-control-sm" placeholder="Rechercher fournisseur, produit..."
                           value="{{ request('search') }}">
                </div>
                <div class="form-group">
                    <select name="statut" class="form-control form-control-sm ml-2">
                        <option value="">— Tous les statuts —</option>
                        <option value="en_attente" {{ request('statut') === 'en_attente' ? 'selected' : '' }}>En attente</option>
                        <option value="valide" {{ request('statut') === 'valide' ? 'selected' : '' }}>Validé</option>
                        <option value="rejete" {{ request('statut') === 'rejete' ? 'selected' : '' }}>Rejeté</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary btn-sm ml-2">
                    <i class="fas fa-filter mr-1"></i> Filtrer
                </button>
                <a href="{{ route('approvisionnements.index') }}" class="btn btn-link btn-sm">Réinitialiser</a>
            </form>
        </div>
    </div>

    {{-- KPIs --}}
    <div class="row">
        <div class="col-xl-3 col-lg-4 col-md-6">
            <div class="kpi-card">
                <div class="kpi-icon kpi-icon-blue"><i class="fas fa-truck-loading"></i></div>
                <p class="kpi-label">Approvisionnements</p>
                <h3>{{ $nombreAppro }}</h3>
                <small class="text-muted">Total sur la période</small>
            </div>
        </div>
        <div class="col-xl-3 col-lg-4 col-md-6">
            <div class="kpi-card">
                <div class="kpi-icon kpi-icon-orange"><i class="fas fa-hourglass-half"></i></div>
                <p class="kpi-label">En attente</p>
                <h3>{{ $enAttente }}</h3>
                <small class="text-warning">À valider</small>
            </div>
        </div>
        <div class="col-xl-3 col-lg-4 col-md-6">
            <div class="kpi-card">
                <div class="kpi-icon kpi-icon-green"><i class="fas fa-gas-pump"></i></div>
                <p class="kpi-label">Quantité totale</p>
                <h3>{{ number_format($quantiteTotale, 0, ',', ' ') }} <span class="kpi-unit">L</span></h3>
                <small class="text-muted">Tous statuts confondus</small>
            </div>
        </div>
        @can('view_prix_achat')
        <div class="col-xl-3 col-lg-4 col-md-6">
            <div class="kpi-card">
                <div class="kpi-icon kpi-icon-teal"><i class="fas fa-coins"></i></div>
                <p class="kpi-label">Montant validé</p>
                <h3>{{ number_format($montantTotal, 0, ',', ' ') }} <span class="kpi-unit">FCFA</span></h3>
                <small class="text-success">Approvisionnements validés</small>
            </div>
        </div>
        @endcan
    </div>

    {{-- Liste des approvisionnements --}}
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="card-title"><i class="fas fa-list mr-1"></i> Détail des approvisionnements</h3>
            <span class="badge badge-primary">{{ $nombreAppro }} approvisionnement(s)</span>
        </div>
        <div class="card-body table-responsive p-0">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Station</th>
                        <th>Citerne</th>
                        <th>Produit</th>
                        <th>Fournisseur</th>
                        <th class="text-right">Quantité (L)</th>
                        @can('view_prix_achat')
                        <th class="text-right">Prix unit.</th>
                        <th class="text-right">Montant (FCFA)</th>
                        @endcan
                        <th>Statut</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($approvisionnements as $appro)
                        <tr>
                            <td>{{ $appro->date_approvisionnement?->format('d/m/Y') }}</td>
                            <td>{{ $appro->station->nom ?? '—' }}</td>
                            <td>
                                @if($appro->citerne)
                                    <i class="fas fa-truck text-muted mr-1"></i>{{ $appro->citerne->libelle }}
                                @else
                                    —
                                @endif
                            </td>
                            <td>{{ $appro->produit->nom ?? ($appro->citerne?->produit?->nom ?? '—') }}</td>
                            <td>{{ $appro->fournisseur->nom ?? '—' }}</td>
                            <td class="text-right">{{ number_format($appro->quantite, 0, ',', ' ') }}</td>
                            @can('view_prix_achat')
                            <td class="text-right">{{ $appro->prix_unitaire ? number_format($appro->prix_unitaire, 0, ',', ' ') : '—' }}</td>
                            <td class="text-right">{{ $appro->prix_total ? number_format($appro->prix_total, 0, ',', ' ') : '—' }}</td>
                            @endcan
                            <td>
                                @if($appro->statut === 'en_attente')
                                    <span class="badge badge-warning">En attente</span>
                                @elseif($appro->statut === 'valide')
                                    <span class="badge badge-success">Validé</span>
                                @else
                                    <span class="badge badge-danger">Rejeté</span>
                                @endif
                            </td>
                            <td class="text-right text-nowrap">
                                <x-action-buttons
                                    :showRoute="route('approvisionnements.show', $appro)"
                                    :editRoute="$appro->statut === 'valide' ? route('approvisionnements.edit', $appro) : null"
                                    :deleteRoute="auth()->user()->isAdmin() || auth()->user()->isComptable() ? route('approvisionnements.destroy', $appro) : null"
                                    deleteConfirm="Supprimer cet approvisionnement ?" />
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="text-center text-muted py-4">
                                <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                                Aucun approvisionnement trouvé.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($approvisionnements->hasPages())
            <div class="card-footer">
                {{ $approvisionnements->links() }}
            </div>
        @endif
    </div>
@stop
