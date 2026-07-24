@extends('adminlte::page')

@section('title', 'Détails Fournisseur')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1>Détails du Fournisseur</h1>
        @if(auth()->user()->isAdmin())
        <a href="{{ route('documents.create', ['type' => \App\Models\Document::TYPE_BON_COMMANDE, 'fournisseur_id' => $fournisseur->id]) }}" class="btn btn-success">
            <i class="fas fa-file-alt"></i> Générer un bon de commande
        </a>
        @endif
    </div>
@stop

@section('content')
    <div class="row">
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-truck mr-1"></i> Informations</h3>
                </div>
                <div class="card-body">
                    <dl>
                        <dt>Nom</dt>
                        <dd>{{ $fournisseur->nom }}</dd>

                        <dt>Contact</dt>
                        <dd>{{ $fournisseur->contact ?? '—' }}</dd>

                        <dt>Téléphone</dt>
                        <dd>{{ $fournisseur->telephone ?? '—' }}</dd>

                        <dt>Volume total livré</dt>
                        <dd>{{ number_format($fournisseur->approvisionnements->sum('quantite'), 2, ',', ' ') }} L</dd>

                        <dt>Créé le</dt>
                        <dd>{{ $fournisseur->created_at->format('d/m/Y H:i') }}</dd>

                        <dt>Mis à jour le</dt>
                        <dd>{{ $fournisseur->updated_at->format('d/m/Y H:i') }}</dd>
                    </dl>
                </div>
                <div class="card-footer">
                    <a href="{{ route('fournisseurs.index') }}" class="btn btn-default btn-sm">
                        <i class="fas fa-arrow-left"></i> Retour
                    </a>
                    <a href="{{ route('fournisseurs.edit', $fournisseur) }}" class="btn btn-info btn-sm">
                        <i class="fas fa-edit"></i> Modifier
                    </a>
                    <form action="{{ route('fournisseurs.destroy', $fournisseur) }}" method="POST" class="d-inline delete-form">
                        @csrf
                        @method('DELETE')
                        <button type="button" class="btn btn-danger btn-sm btn-delete" data-message="Supprimer ce fournisseur ?">
                            <i class="fas fa-trash"></i> Supprimer
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="row">
                <div class="col-md-6">
                    <div class="small-box bg-success">
                        <div class="inner">
                            <h3>{{ number_format($fournisseur->approvisionnements->where('statut', 'valide')->sum('prix_total'), 0, ',', ' ') }}</h3>
                            <p>Montant approvisionné (FCFA)</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-coins"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="small-box bg-info">
                        <div class="inner">
                            <h3>{{ $fournisseur->approvisionnements->count() }}</h3>
                            <p>Total livraisons</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-truck-loading"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Historique des livraisons -->
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title"><i class="fas fa-history mr-1"></i> Historique des livraisons</h3>
                </div>
                <div class="card-body table-responsive p-0">
                    <table class="table table-striped table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Produit</th>
                                <th>Citerne</th>
                                <th class="text-right">Quantité (L)</th>
                                @can('view_prix_achat')
                                <th class="text-right">Prix unitaire</th>
                                <th class="text-right">Montant (FCFA)</th>
                                @endcan
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($fournisseur->approvisionnements->sortByDesc('date_approvisionnement') as $approvisionnement)
                                <tr>
                                    <td>{{ $approvisionnement->date_approvisionnement?->format('d/m/Y') ?? $approvisionnement->created_at->format('d/m/Y') }}</td>
                                    <td>{{ $approvisionnement->produit->nom ?? '—' }}</td>
                                    <td>{{ $approvisionnement->citerne->libelle ?? '—' }}</td>
                                    <td class="text-right">{{ number_format($approvisionnement->quantite, 2, ',', ' ') }}</td>
                                    @can('view_prix_achat')
                                    <td class="text-right">{{ number_format($approvisionnement->prix_unitaire, 2, ',', ' ') }}</td>
                                    <td class="text-right font-weight-bold">{{ number_format($approvisionnement->prix_total, 0, ',', ' ') }}</td>
                                    @endcan
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">Aucune livraison enregistrée</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@stop
