@extends('adminlte::page')

@section('title', $document->type_label . ' ' . $document->numero)

@section('content_header')
    <h1>{{ $document->type_label }} — {{ $document->numero }}</h1>
@stop

@section('content')
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <button type="button" class="close" data-dismiss="alert">&times;</button>
            {{ session('success') }}
        </div>
    @endif

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-body">
                    <dl class="row">
                        <dt class="col-sm-4">Numéro</dt>
                        <dd class="col-sm-8">{{ $document->numero }}</dd>

                        <dt class="col-sm-4">Type</dt>
                        <dd class="col-sm-8"><span class="badge badge-info">{{ $document->type_label }}</span></dd>

                        <dt class="col-sm-4">Date</dt>
                        <dd class="col-sm-8">{{ $document->date_document->format('d/m/Y') }}</dd>

                        @if($document->client)
                            <dt class="col-sm-4">Client</dt>
                            <dd class="col-sm-8">{{ $document->client->nom }}</dd>
                        @endif

                        @if($document->fournisseur)
                            <dt class="col-sm-4">Fournisseur</dt>
                            <dd class="col-sm-8">{{ $document->fournisseur->nom }}</dd>
                        @endif

                        <dt class="col-sm-4">Créé par</dt>
                        <dd class="col-sm-8">{{ $document->user->name }}</dd>

                        @if($document->notes)
                            <dt class="col-sm-4">Notes</dt>
                            <dd class="col-sm-8">{{ $document->notes }}</dd>
                        @endif
                    </dl>
                </div>
            </div>

            <!-- Lignes -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Détails</h3>
                </div>
                <div class="card-body table-responsive p-0">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Désignation</th>
                                <th>Quantité</th>
                                <th>Prix unitaire</th>
                                <th>Montant</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($document->lignes as $ligne)
                                <tr>
                                    <td>{{ $ligne->designation }}</td>
                                    <td>{{ number_format($ligne->quantite, 2, ',', ' ') }}</td>
                                    <td>{{ number_format($ligne->prix_unitaire, 0, ',', ' ') }} FCFA</td>
                                    <td>{{ number_format($ligne->montant, 0, ',', ' ') }} FCFA</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="3" class="text-right">Total:</th>
                                <th>{{ number_format($document->montant_total, 0, ',', ' ') }} FCFA</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <div class="mb-4 d-flex justify-content-between">
                <a href="{{ route('documents.index') }}" class="btn btn-default">Retour</a>
                <div>
                    <a href="{{ route('documents.print', $document) }}" target="_blank" class="btn btn-secondary">
                        <i class="fas fa-print"></i> Imprimer Facture
                    </a>
                    <form action="{{ route('documents.destroy', $document) }}" method="POST" class="d-inline"
                          onsubmit="return confirm('Supprimer ce document ?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-trash"></i> Supprimer
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@stop
