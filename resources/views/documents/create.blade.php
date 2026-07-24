@extends('adminlte::page')

@section('title', 'Nouveau Document')

@section('content_header')
    <h1>Nouveau {{ $typeLabel }}</h1>
@stop

@section('content')
    @php
        $afficherPrix = !auth()->user()->isGerant()
            && $type !== \App\Models\Document::TYPE_BON_COMMANDE;
    @endphp
    <form action="{{ route('documents.store') }}" method="POST" id="document-form" data-is-gerant="{{ auth()->user()->isGerant() ? 'true' : 'false' }}" data-doc-type="{{ $type }}">
        @csrf
        <input type="hidden" name="type" value="{{ $type }}">

        <div class="row">
            <div class="col-md-8">
                <div class="card card-primary">
                    <div class="card-header">
                        <h3 class="card-title">Informations</h3>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                @if(in_array($type, ['facture', 'bon_livraison', 'proforma']))
                                    <div class="form-group">
                                        <label for="client_id">Client</label>
                                        <select name="client_id" id="client_id" class="form-control @error('client_id') is-invalid @enderror">
                                            <option value="">— Sélectionner —</option>
                                            @foreach($clients as $client)
                                                <option value="{{ $client->id }}" {{ old('client_id', $selectedClientId ?? '') == $client->id ? 'selected' : '' }}>
                                                    {{ $client->nom }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('client_id')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                @else
                                    <div class="form-group">
                                        <label for="fournisseur_id">Fournisseur</label>
                                        <select name="fournisseur_id" id="fournisseur_id" class="form-control @error('fournisseur_id') is-invalid @enderror">
                                            <option value="">— Sélectionner —</option>
                                            @foreach($fournisseurs as $fournisseur)
                                                <option value="{{ $fournisseur->id }}" {{ old('fournisseur_id', $selectedFournisseurId ?? '') == $fournisseur->id ? 'selected' : '' }}>
                                                    {{ $fournisseur->nom }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('fournisseur_id')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Lignes du document -->
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h3 class="card-title">Lignes</h3>
                        <button type="button" class="btn btn-sm btn-success" id="add-ligne">
                            <i class="fas fa-plus"></i> Ajouter une ligne
                        </button>
                    </div>
                    <div class="card-body p-0">
                        <table class="table mb-0" id="lignes-table">
                            <thead>
                                <tr>
                                    <th>Désignation</th>
                                    <th style="width:120px">Quantité</th>
                                    @if($afficherPrix)
                                        <th style="width:150px">Prix unitaire</th>
                                        <th style="width:150px">Montant</th>
                                    @endif
                                    <th style="width:50px"></th>
                                </tr>
                            </thead>
                            <tbody id="lignes-body">
                                <tr class="ligne-row">
                                    <td><input type="text" name="lignes[0][designation]" class="form-control" required></td>
                                    <td><input type="number" name="lignes[0][quantite]" class="form-control ligne-qte" step="0.01" min="0.01" required></td>
                                    @if($afficherPrix)
                                        <td><input type="number" name="lignes[0][prix_unitaire]" class="form-control ligne-pu" step="0.01" min="0" required></td>
                                        <td><input type="text" class="form-control ligne-montant" readonly></td>
                                    @else
                                        <input type="hidden" name="lignes[0][prix_unitaire]" value="0">
                                    @endif
                                    <td><button type="button" class="btn btn-sm btn-danger remove-ligne"><i class="fas fa-times"></i></button></td>
                                </tr>
                            </tbody>
                            @if($afficherPrix)
                                <tfoot>
                                    <tr>
                                        <th colspan="3" class="text-right">Total:</th>
                                        <th id="total-montant">0 FCFA</th>
                                        <th></th>
                                    </tr>
                                </tfoot>
                            @endif
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="mb-4">
            <a href="{{ route('documents.index') }}" class="btn btn-default">Annuler</a>
            <button type="submit" class="btn btn-primary">Créer le document</button>
        </div>
    </form>
@stop

@section('js')
@vite('resources/js/document-form.js')
@stop
