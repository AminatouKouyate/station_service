@extends('adminlte::page')

@section('title', 'Modifier l’approvisionnement')

@section('content_header')
    <h1>Modifier l’approvisionnement</h1>
@stop

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card card-info">
                <div class="card-header">
                    <h3 class="card-title">Modifier l’approvisionnement</h3>
                </div>
                <form action="{{ route('approvisionnements.update', $approvisionnement) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="card-body">
                        <div class="form-group">
                            <label for="fournisseur_id">Fournisseur</label>
                            <select name="fournisseur_id" id="fournisseur_id" class="form-control @error('fournisseur_id') is-invalid @enderror" required>
                                <option value="">-- Sélectionner un fournisseur --</option>
                                @foreach($fournisseurs as $fournisseur)
                                    <option value="{{ $fournisseur->id }}" {{ old('fournisseur_id', $approvisionnement->fournisseur_id) == $fournisseur->id ? 'selected' : '' }}>
                                        {{ $fournisseur->nom }}
                                    </option>
                                @endforeach
                            </select>
                            @error('fournisseur_id')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="citerne_id">Citerne</label>
                            <select name="citerne_id" id="citerne_id" class="form-control @error('citerne_id') is-invalid @enderror" required>
                                <option value="">-- Sélectionner une citerne --</option>
                                @foreach($citernes as $citerne)
                                    <option value="{{ $citerne->id }}" {{ old('citerne_id', $approvisionnement->citerne_id) == $citerne->id ? 'selected' : '' }}>
                                        #{{ $citerne->id }} — {{ $citerne->produit->nom ?? 'Produit inconnu' }}
                                    </option>
                                @endforeach
                            </select>
                            @error('citerne_id')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="quantite">Quantité livrée (L)</label>
                                    <input type="number" name="quantite" id="quantite" step="0.01" min="0"
                                           class="form-control @error('quantite') is-invalid @enderror"
                                           value="{{ old('quantite', $approvisionnement->quantite) }}" required>
                                    @error('quantite')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="prix_unitaire">Prix unitaire (FCFA)</label>
                                    <input type="number" name="prix_unitaire" id="prix_unitaire" step="0.01" min="0"
                                           class="form-control @error('prix_unitaire') is-invalid @enderror"
                                           value="{{ old('prix_unitaire', $approvisionnement->prix_unitaire) }}" required>
                                    @error('prix_unitaire')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="date_approvisionnement">Date d'approvisionnement</label>
                            <input type="date" name="date_approvisionnement" id="date_approvisionnement"
                                   class="form-control @error('date_approvisionnement') is-invalid @enderror"
                                   value="{{ old('date_approvisionnement', optional($approvisionnement->date_approvisionnement)->toDateString()) }}" required>
                            @error('date_approvisionnement')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="card-footer d-flex justify-content-between">
                        <a href="{{ route('approvisionnements.index') }}" class="btn btn-default">Annuler</a>
                        <button type="submit" class="btn btn-info">Enregistrer</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@stop
