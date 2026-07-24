@extends('adminlte::page')
@section('title', 'Ajouter une Citerne')
@section('content_header')
    <h1>Ajouter une Citerne</h1>
@stop
@section('content')
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card card-primary">
                <div class="card-header"><h3 class="card-title">Nouvelle Citerne</h3></div>
                <form action="{{ route('citernes.store') }}" method="POST">
                    @csrf
                    <div class="card-body">
                        <div class="form-group">
                            <label for="nom">Nom / Identifiant</label>
                            <input type="text" name="nom" id="nom" class="form-control @error('nom') is-invalid @enderror" value="{{ old('nom') }}" required>
                            @error('nom')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        </div>
                        <p class="text-muted small">Les citernes sont indépendantes des stations. Toute citerne peut approvisionner n'importe quelle station (via une vente). Un seul produit à la fois (gasoil ou essence).</p>
                        <div class="form-group">
                            <label for="produit_id">Produit initial (optionnel si vide)</label>
                            <select name="produit_id" id="produit_id" class="form-control @error('produit_id') is-invalid @enderror">
                                <option value="">-- Sélectionner --</option>
                                @foreach($produits as $p)
                                    <option value="{{ $p->id }}" {{ old('produit_id') == $p->id ? 'selected' : '' }}>{{ $p->nom }}</option>
                                @endforeach
                            </select>
                            @error('produit_id')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        </div>
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label for="capacite_max">Capacité max (L)</label>
                                <input type="number" name="capacite_max" id="capacite_max" step="0.01" min="0.01" class="form-control @error('capacite_max') is-invalid @enderror" value="{{ old('capacite_max') }}" required>
                                @error('capacite_max')<span class="invalid-feedback">{{ $message }}</span>@enderror
                            </div>
                            <div class="form-group col-md-6">
                                <label for="stock_actuel">Stock actuel (L)</label>
                                <input type="number" name="stock_actuel" id="stock_actuel" step="0.01" min="0" class="form-control @error('stock_actuel') is-invalid @enderror" value="{{ old('stock_actuel', 0) }}" required>
                                @error('stock_actuel')<span class="invalid-feedback">{{ $message }}</span>@enderror
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label for="plaque_avant">Plaque avant</label>
                                <input type="text" name="plaque_avant" class="form-control" value="{{ old('plaque_avant') }}">
                            </div>
                            <div class="form-group col-md-6">
                                <label for="plaque_arriere">Plaque arrière</label>
                                <input type="text" name="plaque_arriere" class="form-control" value="{{ old('plaque_arriere') }}">
                            </div>
                        </div>
                    </div>
                    <div class="card-footer d-flex justify-content-between">
                        <a href="{{ route('citernes.index') }}" class="btn btn-default">Annuler</a>
                        <button type="submit" class="btn btn-primary">Ajouter</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@stop
