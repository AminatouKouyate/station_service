@extends('adminlte::page')

@section('title', 'Ajouter un Produit')

@section('content_header')
    <h1>Ajouter un Produit</h1>
@stop

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title">Nouveau Produit</h3>
                </div>
                <form action="{{ route('produits.store') }}" method="POST">
                    @csrf
                    <div class="card-body">
                        <div class="form-group">
                            <label for="nom">Nom du produit</label>
                            <input type="text" name="nom" id="nom" class="form-control @error('nom') is-invalid @enderror"
                                   value="{{ old('nom') }}" placeholder="Ex: Super Sans Plomb" required autofocus>
                            @error('nom')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="type">Type</label>
                            <select name="type" id="type" class="form-control @error('type') is-invalid @enderror" required>
                                <option value="">-- Sélectionner --</option>
                                <option value="Essence" {{ old('type') === 'Essence' ? 'selected' : '' }}>Essence</option>
                                <option value="Diesel" {{ old('type') === 'Diesel' ? 'selected' : '' }}>Diesel</option>
                                <option value="Pétrole" {{ old('type') === 'Pétrole' ? 'selected' : '' }}>Pétrole</option>
                                <option value="Gaz" {{ old('type') === 'Gaz' ? 'selected' : '' }}>Gaz</option>
                                <option value="Lubrifiant" {{ old('type') === 'Lubrifiant' ? 'selected' : '' }}>Lubrifiant</option>
                                <option value="Autre" {{ old('type') === 'Autre' ? 'selected' : '' }}>Autre</option>
                            </select>
                            @error('type')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="prix_achat">Prix d'achat (FCFA)</label>
                                    <input type="number" name="prix_achat" id="prix_achat" step="0.01" min="0"
                                           class="form-control @error('prix_achat') is-invalid @enderror"
                                           value="{{ old('prix_achat') }}" required>
                                    @error('prix_achat')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="prix_vente">Prix de vente (FCFA)</label>
                                    <input type="number" name="prix_vente" id="prix_vente" step="0.01" min="0"
                                           class="form-control @error('prix_vente') is-invalid @enderror"
                                           value="{{ old('prix_vente') }}" required>
                                    @error('prix_vente')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="stock">Stock initial</label>
                                    <input type="number" name="stock" id="stock" step="0.01" min="0"
                                           class="form-control @error('stock') is-invalid @enderror"
                                           value="{{ old('stock', 0) }}">
                                    @error('stock')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="unite">Unité</label>
                                    <select name="unite" id="unite" class="form-control @error('unite') is-invalid @enderror" required>
                                        <option value="litre" {{ old('unite', 'litre') === 'litre' ? 'selected' : '' }}>Litre</option>
                                        <option value="kg" {{ old('unite') === 'kg' ? 'selected' : '' }}>Kilogramme</option>
                                        <option value="unité" {{ old('unite') === 'unité' ? 'selected' : '' }}>Unité</option>
                                    </select>
                                    @error('unite')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer d-flex justify-content-between">
                        <a href="{{ route('produits.index') }}" class="btn btn-default">Annuler</a>
                        <button type="submit" class="btn btn-primary">Ajouter</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@stop
