@extends('adminlte::page')

@section('title', 'Modifier la Citerne')

@section('content_header')
    <h1>Modifier la Citerne</h1>
@stop

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card card-info">
                <div class="card-header">
                    <h3 class="card-title">Modifier la Citerne</h3>
                </div>
                <form action="{{ route('citernes.update', $citerne) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="card-body">
                        <div class="form-group">
                            <label for="nom">Nom de la citerne</label>
                            <input type="text" name="nom" id="nom"
                                   class="form-control @error('nom') is-invalid @enderror"
                                   value="{{ old('nom', $citerne->nom) }}" required>
                            @error('nom')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="produit_id">Produit</label>
                            <select name="produit_id" id="produit_id" class="form-control @error('produit_id') is-invalid @enderror" required>
                                <option value="">-- Sélectionner un produit --</option>
                                @foreach($produits as $produit)
                                    <option value="{{ $produit->id }}" {{ old('produit_id', $citerne->produit_id) == $produit->id ? 'selected' : '' }}>
                                        {{ $produit->nom }} ({{ $produit->type }})
                                    </option>
                                @endforeach
                            </select>
                            @error('produit_id')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="capacite">Capacité maximale (L)</label>
                                    <input type="number" name="capacite" id="capacite" step="0.01" min="0"
                                           class="form-control @error('capacite') is-invalid @enderror"
                                           value="{{ old('capacite', $citerne->capacite) }}" required>
                                    @error('capacite')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="stock_actuel">Stock actuel (L)</label>
                                    <input type="number" name="stock_actuel" id="stock_actuel" step="0.01" min="0"
                                           class="form-control @error('stock_actuel') is-invalid @enderror"
                                           value="{{ old('stock_actuel', $citerne->stock_actuel) }}" required>
                                    @error('stock_actuel')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer d-flex justify-content-between">
                        <a href="{{ route('citernes.index') }}" class="btn btn-default">Annuler</a>
                        <button type="submit" class="btn btn-info">Enregistrer</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@stop
