@extends('adminlte::page')

@section('title', 'Modifier le Produit')

@section('content_header')
    <h1>Modifier le Produit</h1>
@stop

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card card-warning">
                <div class="card-header">
                    <h3 class="card-title">Modifier : {{ $produit->nom }}</h3>
                </div>
                <form action="{{ route('produits.update', $produit) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="card-body">
                        <div class="form-group">
                            <label for="nom">Nom du produit</label>
                            <input type="text" name="nom" id="nom" class="form-control @error('nom') is-invalid @enderror"
                                   value="{{ old('nom', $produit->nom) }}" required autofocus>
                            @error('nom')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="type">Type</label>
                            <select name="type" id="type" class="form-control @error('type') is-invalid @enderror" required>
                                <option value="">-- Sélectionner --</option>
                                @foreach(['Essence', 'Diesel', 'Pétrole', 'Gaz', 'Lubrifiant', 'Autre'] as $type)
                                    <option value="{{ $type }}" {{ old('type', $produit->type) === $type ? 'selected' : '' }}>{{ $type }}</option>
                                @endforeach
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
                                           value="{{ old('prix_achat', $produit->prix_achat) }}" required>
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
                                           value="{{ old('prix_vente', $produit->prix_vente) }}" required>
                                    @error('prix_vente')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="stock">Stock</label>
                                    <input type="number" name="stock" id="stock" step="0.01" min="0"
                                           class="form-control @error('stock') is-invalid @enderror"
                                           value="{{ old('stock', $produit->stock) }}">
                                    @error('stock')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="unite">Unité</label>
                                    <select name="unite" id="unite" class="form-control @error('unite') is-invalid @enderror" required>
                                        @foreach(['litre' => 'Litre', 'kg' => 'Kilogramme', 'unité' => 'Unité'] as $val => $label)
                                            <option value="{{ $val }}" {{ old('unite', $produit->unite) === $val ? 'selected' : '' }}>{{ $label }}</option>
                                        @endforeach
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
                        <button type="submit" class="btn btn-warning">Enregistrer</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@stop
