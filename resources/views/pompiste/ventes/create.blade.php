@extends('adminlte::page')
@section('title', 'Nouvelle vente')
@section('content_header')
    <h1>Enregistrer une vente</h1>
@stop
@section('content')
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card card-primary">
                <div class="card-header"><h3 class="card-title">Nouvelle vente</h3></div>
                <form action="{{ route('ventes.store') }}" method="POST" id="pompiste-vente-form" data-stock-data="{{ json_encode($stockData) }}">
                    @csrf
                    <div class="card-body">
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        <div class="form-group">
                            <label for="station_id">Station</label>
                            <select name="station_id" id="station_id" class="form-control @error('station_id') is-invalid @enderror" required>
                                <option value="">-- Sélectionner --</option>
                                @foreach($stations as $st)
                                    <option value="{{ $st->id }}" {{ old('station_id') == $st->id ? 'selected' : '' }}>{{ $st->nom }}</option>
                                @endforeach
                            </select>
                            @error('station_id')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        </div>
                        <div class="form-group">
                            <label>Client <small class="text-muted">(optionnel)</small></label>
                            <select name="client_id" class="form-control">
                                <option value="">— Vente sans client —</option>
                                @foreach($clients as $c)
                                    <option value="{{ $c->id }}" {{ old('client_id') == $c->id ? 'selected' : '' }}>{{ $c->nom }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="produit_id">Produit</label>
                            <select name="produit_id" id="produit_id" class="form-control @error('produit_id') is-invalid @enderror" required>
                                <option value="">-- Sélectionner --</option>
                                @foreach($produits as $p)
                                    <option value="{{ $p->id }}" {{ old('produit_id') == $p->id ? 'selected' : '' }}>{{ $p->nom }} ({{ number_format($p->prix_vente, 0, ',', ' ') }} FCFA/L)</option>
                                @endforeach
                            </select>
                            @error('produit_id')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        </div>
                        <div class="form-row">
                            <div class="form-group col-md-4">
                                <label>Stock disponible</label>
                                <input type="text" id="stock_dispo" class="form-control" readonly>
                            </div>
                            <div class="form-group col-md-4">
                                <label>Prix unitaire</label>
                                <input type="text" id="prix_unit" class="form-control" readonly>
                            </div>
                            <div class="form-group col-md-4">
                                <label for="quantite">Quantité (L)</label>
                                <input type="number" name="quantite" id="quantite" step="0.01" min="0.01" class="form-control @error('quantite') is-invalid @enderror" value="{{ old('quantite') }}" required>
                                @error('quantite')<span class="invalid-feedback">{{ $message }}</span>@enderror
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Montant total (FCFA)</label>
                            <input type="text" id="montant_total" class="form-control font-weight-bold text-success" readonly style="font-size:1.2em;">
                        </div>
                    </div>
                    <div class="card-footer d-flex justify-content-between">
                        <a href="{{ route('ventes.index') }}" class="btn btn-default">Annuler</a>
                        <button type="submit" class="btn btn-primary">Enregistrer</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@stop
@section('js')
<script src="{{ asset('js/pompiste-vente-create.js') }}"></script>
@stop
