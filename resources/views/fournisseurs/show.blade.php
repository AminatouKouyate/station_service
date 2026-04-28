@extends('adminlte::page')

@section('title', 'Détails Fournisseur')

@section('content_header')
    <h1>Détails du Fournisseur</h1>
@stop

@section('content')
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-body">
                    <dl class="row">
                        <dt class="col-sm-4">Nom</dt>
                        <dd class="col-sm-8">{{ $fournisseur->nom }}</dd>

                        <dt class="col-sm-4">Contact</dt>
                        <dd class="col-sm-8">{{ $fournisseur->contact ?? '—' }}</dd>

                        <dt class="col-sm-4">Téléphone</dt>
                        <dd class="col-sm-8">{{ $fournisseur->telephone ?? '—' }}</dd>

                        <dt class="col-sm-4">Total livraisons</dt>
                        <dd class="col-sm-8">{{ $fournisseur->approvisionnements->count() }}</dd>

                        <dt class="col-sm-4">Volume total livré</dt>
                        <dd class="col-sm-8">{{ number_format($fournisseur->approvisionnements->sum('quantite'), 2, ',', ' ') }} L</dd>

                        <dt class="col-sm-4">Montant total</dt>
                        <dd class="col-sm-8">{{ number_format($fournisseur->approvisionnements->sum('montant'), 0, ',', ' ') }} FCFA</dd>

                        <dt class="col-sm-4">Créé le</dt>
                        <dd class="col-sm-8">{{ $fournisseur->created_at->format('d/m/Y H:i') }}</dd>

                        <dt class="col-sm-4">Mis à jour le</dt>
                        <dd class="col-sm-8">{{ $fournisseur->updated_at->format('d/m/Y H:i') }}</dd>
                    </dl>
                </div>
                <div class="card-footer d-flex justify-content-between">
                    <a href="{{ route('fournisseurs.index') }}" class="btn btn-default">Retour</a>
                    <div>
                        <a href="{{ route('fournisseurs.edit', $fournisseur) }}" class="btn btn-info">Modifier</a>
                        <form action="{{ route('fournisseurs.destroy', $fournisseur) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Supprimer ce fournisseur ?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Supprimer</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Historique des livraisons -->
    <div class="row mt-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Historique des livraisons</h3>
                </div>
                <div class="card-body table-responsive p-0">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Référence</th>
                                <th>Produit</th>
                                <th>Citerne</th>
                                <th>Quantité (L)</th>
                                <th>Prix unitaire</th>
                                <th>Montant</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($fournisseur->approvisionnements()->with(['produit', 'citerne'])->latest()->get() as $approvisionnement)
                                <tr>
                                    <td>{{ $approvisionnement->date_livraison?->format('d/m/Y') ?? $approvisionnement->created_at->format('d/m/Y') }}</td>
                                    <td>{{ $approvisionnement->reference ?? '—' }}</td>
                                    <td>{{ $approvisionnement->produit->nom ?? '—' }}</td>
                                    <td>{{ $approvisionnement->citerne->id ?? '—' }}</td>
                                    <td>{{ number_format($approvisionnement->quantite, 2, ',', ' ') }}</td>
                                    <td>{{ number_format($approvisionnement->prix_unitaire, 2, ',', ' ') }} FCFA</td>
                                    <td>{{ number_format($approvisionnement->montant, 0, ',', ' ') }} FCFA</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted">Aucune livraison enregistrée</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@stop
