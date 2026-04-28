@extends('adminlte::page')

@section('title', 'Détails de la vente')

@section('content_header')
    <h1>Détails de la vente</h1>
@stop

@section('content')
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-body">
                    <dl class="row">
                        <dt class="col-sm-4">Pompe</dt>
                        <dd class="col-sm-8">{{ $vente->pompe->nom ?? '—' }}</dd>

                        <dt class="col-sm-4">Produit</dt>
                        <dd class="col-sm-8">{{ $vente->produit->nom ?? '—' }}</dd>

                        <dt class="col-sm-4">Quantité</dt>
                        <dd class="col-sm-8">{{ number_format($vente->quantite, 2, ',', ' ') }} L</dd>

                        <dt class="col-sm-4">Prix unitaire</dt>
                        <dd class="col-sm-8">{{ number_format($vente->prix_unitaire, 2, ',', ' ') }} FCFA</dd>

                        <dt class="col-sm-4">Montant</dt>
                        <dd class="col-sm-8">{{ number_format($vente->montant, 2, ',', ' ') }} FCFA</dd>

                        <dt class="col-sm-4">Caissier</dt>
                        <dd class="col-sm-8">{{ $vente->user->name ?? '—' }}</dd>

                        <dt class="col-sm-4">Date</dt>
                        <dd class="col-sm-8">{{ $vente->created_at->format('d/m/Y H:i') }}</dd>
                    </dl>
                </div>
                <div class="card-footer d-flex justify-content-between">
                    <a href="{{ route('ventes.index') }}" class="btn btn-default">Retour</a>
                    <div>
                        <a href="{{ route('ventes.edit', $vente) }}" class="btn btn-info">Modifier</a>
                        <form action="{{ route('ventes.destroy', $vente) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Supprimer cette vente ?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Supprimer</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop
