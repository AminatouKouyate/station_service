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

                        <dt class="col-sm-4">Pompiste</dt>
                        <dd class="col-sm-8">{{ $vente->user->name ?? '—' }}</dd>

                        <dt class="col-sm-4">Date</dt>
                        <dd class="col-sm-8">{{ $vente->created_at->format('d/m/Y H:i') }}</dd>
                    </dl>
                </div>
                <div class="card-footer d-flex justify-content-between">
                    <a href="{{ route('ventes.index') }}" class="btn btn-default">Retour</a>
                    <a href="{{ route('ventes.facture', $vente) }}" class="btn btn-success" target="_blank">
                        <i class="fas fa-print"></i> Imprimer facture
                    </a>
                </div>
            </div>
        </div>
    </div>
@stop
