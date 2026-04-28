@extends('adminlte::page')

@section('title', 'Détails de l’Approvisionnement')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1>Détails de l’Approvisionnement</h1>
        <div>
            <a href="{{ route('approvisionnements.edit', $approvisionnement) }}" class="btn btn-info">
                <i class="fas fa-edit"></i> Modifier
            </a>
            <form action="{{ route('approvisionnements.destroy', $approvisionnement) }}" method="POST" class="d-inline"
                  onsubmit="return confirm('Supprimer cet approvisionnement ?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">
                    <i class="fas fa-trash"></i> Supprimer
                </button>
            </form>
        </div>
    </div>
@stop

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-body">
                    <dl class="row">
                        <dt class="col-sm-4">Fournisseur</dt>
                        <dd class="col-sm-8">{{ $approvisionnement->fournisseur->nom ?? '—' }}</dd>

                        <dt class="col-sm-4">Citerne</dt>
                        <dd class="col-sm-8">#{{ $approvisionnement->citerne->id ?? '—' }}</dd>

                        <dt class="col-sm-4">Produit</dt>
                        <dd class="col-sm-8">{{ $approvisionnement->citerne->produit->nom ?? '—' }}</dd>

                        <dt class="col-sm-4">Quantité livrée</dt>
                        <dd class="col-sm-8">{{ number_format($approvisionnement->quantite, 2, ',', ' ') }} L</dd>

                        <dt class="col-sm-4">Prix unitaire</dt>
                        <dd class="col-sm-8">{{ number_format($approvisionnement->prix_unitaire, 2, ',', ' ') }} FCFA</dd>

                        <dt class="col-sm-4">Montant</dt>
                        <dd class="col-sm-8">{{ number_format($approvisionnement->montant, 2, ',', ' ') }} FCFA</dd>

                        <dt class="col-sm-4">Référence</dt>
                        <dd class="col-sm-8">{{ $approvisionnement->reference ?? '—' }}</dd>

                        <dt class="col-sm-4">Date de livraison</dt>
                        <dd class="col-sm-8">{{ optional($approvisionnement->date_livraison)->format('d/m/Y') }}</dd>
                    </dl>
                </div>
                <div class="card-footer">
                    <a href="{{ route('approvisionnements.index') }}" class="btn btn-default">Retour à la liste</a>
                </div>
            </div>
        </div>
    </div>
@stop
