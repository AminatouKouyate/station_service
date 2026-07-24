@extends('adminlte::page')

@section('title', 'Détails Approvisionnement')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1><i class="fas fa-truck-loading mr-2"></i>Approvisionnement #{{ $approvisionnement->id }}</h1>
        <a href="{{ route('approvisionnements.index') }}" class="btn btn-default">
            <i class="fas fa-arrow-left mr-1"></i> Retour à la liste
        </a>
    </div>
@stop

@section('content')
    <div class="row">
        {{-- Infos principales --}}
        <div class="col-lg-8">
            <div class="card card-outline card-primary">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-info-circle mr-1"></i> Informations</h3>
                </div>
                <div class="card-body p-0">
                    <table class="table table-striped mb-0">
                        <tr>
                            <th style="width: 200px"><i class="fas fa-gas-pump text-primary mr-1"></i> Station</th>
                            <td>{{ $approvisionnement->station->nom ?? '—' }}</td>
                        </tr>
                        <tr>
                            <th><i class="fas fa-truck mr-1"></i> Citerne</th>
                            <td>
                                @if($approvisionnement->citerne)
                                    {{ $approvisionnement->citerne->libelle }}
                                @else
                                    —
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th><i class="fas fa-tint mr-1"></i> Produit</th>
                            <td>
                                @php $produitNom = $approvisionnement->produit->nom ?? ($approvisionnement->citerne?->produit?->nom ?? '—'); @endphp
                                <span class="badge badge-light" style="font-size: 0.95em;">{{ $produitNom }}</span>
                            </td>
                        </tr>
                        <tr>
                            <th><i class="fas fa-user-tie mr-1"></i> Fournisseur</th>
                            <td>{{ $approvisionnement->fournisseur->nom ?? '—' }}</td>
                        </tr>
                        <tr>
                            <th><i class="fas fa-cubes mr-1"></i> Quantité</th>
                            <td class="font-weight-bold">{{ number_format($approvisionnement->quantite, 0, ',', ' ') }} L</td>
                        </tr>
                        @can('view_prix_achat')
                        <tr>
                            <th><i class="fas fa-tag mr-1"></i> Prix unitaire</th>
                            <td>{{ $approvisionnement->prix_unitaire ? number_format($approvisionnement->prix_unitaire, 0, ',', ' ').' FCFA' : '—' }}</td>
                        </tr>
                        <tr>
                            <th><i class="fas fa-coins mr-1"></i> Montant total</th>
                            <td class="font-weight-bold text-success" style="font-size: 1.1em;">
                                {{ $approvisionnement->prix_total ? number_format($approvisionnement->prix_total, 0, ',', ' ').' FCFA' : '—' }}
                            </td>
                        </tr>
                        @endcan
                        <tr>
                            <th><i class="fas fa-calendar-alt mr-1"></i> Date</th>
                            <td>{{ $approvisionnement->date_approvisionnement?->format('d/m/Y') }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        {{-- Colonne latérale : statut + actions --}}
        <div class="col-lg-4">
            {{-- Statut --}}
            <div class="card card-outline {{ $approvisionnement->statut === 'valide' ? 'card-success' : ($approvisionnement->statut === 'en_attente' ? 'card-warning' : 'card-danger') }}">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-flag mr-1"></i> Statut</h3>
                </div>
                <div class="card-body text-center">
                    @if($approvisionnement->statut === 'en_attente')
                        <span class="badge badge-warning px-4 py-2" style="font-size: 1.1em;">
                            <i class="fas fa-clock mr-1"></i> En attente de validation
                        </span>
                    @elseif($approvisionnement->statut === 'valide')
                        <span class="badge badge-success px-4 py-2" style="font-size: 1.1em;">
                            <i class="fas fa-check-circle mr-1"></i> Validé
                        </span>
                    @else
                        <span class="badge badge-danger px-4 py-2" style="font-size: 1.1em;">
                            <i class="fas fa-times-circle mr-1"></i> Rejeté
                        </span>
                    @endif
                </div>
            </div>

            {{-- Actions --}}
            @can('valider_approvisionnement')
            <div class="card card-outline card-secondary">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-cogs mr-1"></i> Actions</h3>
                </div>
                <div class="card-body">
                    <div class="d-flex flex-column">
                        @if($approvisionnement->statut === 'en_attente')
                            @can('view_prix_achat')
                            <a href="{{ route('approvisionnements.valider', $approvisionnement) }}" class="btn btn-success btn-block mb-2">
                                <i class="fas fa-check mr-1"></i> Valider
                            </a>
                            @endcan
                            <form action="{{ route('approvisionnements.rejeter', $approvisionnement) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <button type="submit" class="btn btn-outline-danger btn-block mb-2"
                                        onclick="return confirm('Rejeter cet approvisionnement ?')">
                                    <i class="fas fa-times mr-1"></i> Rejeter
                                </button>
                            </form>
                        @endif
                        @if($approvisionnement->statut === 'valide')
                            <a href="{{ route('approvisionnements.edit', $approvisionnement) }}" class="btn btn-info btn-block mb-2">
                                <i class="fas fa-edit mr-1"></i> Modifier
                            </a>
                        @endif
                        <form action="{{ route('approvisionnements.destroy', $approvisionnement) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="button" class="btn btn-outline-danger btn-block btn-delete"
                                    data-message="Supprimer cet approvisionnement ?">
                                <i class="fas fa-trash mr-1"></i> Supprimer
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @endcan
        </div>
    </div>
@stop
