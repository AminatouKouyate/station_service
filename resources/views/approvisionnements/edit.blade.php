@extends('adminlte::page')

@section('title', 'Modifier l\'approvisionnement')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1><i class="fas fa-edit mr-2"></i>Modifier l'approvisionnement #{{ $approvisionnement->id }}</h1>
        <a href="{{ route('approvisionnements.index') }}" class="btn btn-default">
            <i class="fas fa-arrow-left mr-1"></i> Retour
        </a>
    </div>
@stop

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card card-outline card-info">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-truck-loading mr-1"></i> Modifier l'approvisionnement</h3>
                </div>
                <form action="{{ route('approvisionnements.update', $approvisionnement) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="card-body">
                        {{-- Station & Produit --}}
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="station_id"><i class="fas fa-gas-pump text-primary mr-1"></i> Station</label>
                                    <select name="station_id" id="station_id" class="form-control @error('station_id') is-invalid @enderror" required>
                                        <option value="">-- Sélectionner --</option>
                                        @foreach($stations as $station)
                                            <option value="{{ $station->id }}" {{ old('station_id', $approvisionnement->station_id) == $station->id ? 'selected' : '' }}>
                                                {{ $station->nom }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('station_id')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="produit_id"><i class="fas fa-tint mr-1"></i> Produit</label>
                                    <select name="produit_id" id="produit_id" class="form-control @error('produit_id') is-invalid @enderror" required>
                                        <option value="">-- Sélectionner --</option>
                                        @foreach($produits as $produit)
                                            <option value="{{ $produit->id }}" {{ old('produit_id', $approvisionnement->produit_id) == $produit->id ? 'selected' : '' }}>
                                                {{ $produit->nom }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('produit_id')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        {{-- Fournisseur & Citerne --}}
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="fournisseur_id"><i class="fas fa-user-tie mr-1"></i> Fournisseur</label>
                                    <select name="fournisseur_id" id="fournisseur_id" class="form-control @error('fournisseur_id') is-invalid @enderror">
                                        <option value="">-- Optionnel --</option>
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
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="citerne_id"><i class="fas fa-database mr-1"></i> Citerne</label>
                                    <select name="citerne_id" id="citerne_id" class="form-control @error('citerne_id') is-invalid @enderror">
                                        <option value="">-- Aucune --</option>
                                        @foreach($citernes as $citerne)
                                            <option value="{{ $citerne->id }}" {{ old('citerne_id', $approvisionnement->citerne_id) == $citerne->id ? 'selected' : '' }}>
                                                {{ $citerne->libelle }} — {{ $citerne->produit_actuel_label }}
                                                ({{ number_format($citerne->stock_actuel, 0, ',', ' ') }} L)
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('citerne_id')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        {{-- Quantité, Prix, Date --}}
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="quantite"><i class="fas fa-cubes mr-1"></i> Quantité (L)</label>
                                    <input type="number" name="quantite" id="quantite" step="0.01" min="0.01"
                                           class="form-control @error('quantite') is-invalid @enderror"
                                           value="{{ old('quantite', $approvisionnement->quantite) }}" required>
                                    @error('quantite')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            @can('view_prix_achat')
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="prix_unitaire"><i class="fas fa-tag mr-1"></i> Prix unitaire (FCFA)</label>
                                    <input type="number" name="prix_unitaire" id="prix_unitaire" step="0.01" min="0"
                                           class="form-control @error('prix_unitaire') is-invalid @enderror"
                                           value="{{ old('prix_unitaire', $approvisionnement->prix_unitaire) }}" required>
                                    @error('prix_unitaire')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            @endcan
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="date_approvisionnement"><i class="fas fa-calendar-alt mr-1"></i> Date</label>
                                    <input type="date" name="date_approvisionnement" id="date_approvisionnement"
                                           class="form-control @error('date_approvisionnement') is-invalid @enderror"
                                           value="{{ old('date_approvisionnement', optional($approvisionnement->date_approvisionnement)->toDateString()) }}" required>
                                    @error('date_approvisionnement')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        @can('view_prix_achat')
                        {{-- Montant total calculé --}}
                        <div class="callout callout-success">
                            <div class="d-flex justify-content-between align-items-center">
                                <span><i class="fas fa-coins mr-1"></i> <strong>Montant total estimé :</strong></span>
                                <span class="font-weight-bold text-success" style="font-size: 1.2em;" id="montant_total">0 FCFA</span>
                            </div>
                        </div>
                        @else
                        <div class="callout callout-info">
                            <p class="mb-0"><i class="fas fa-info-circle mr-1"></i> Le prix unitaire sera calculé automatiquement à partir du prix d'achat du produit.</p>
                        </div>
                        @endcan
                    </div>
                    <div class="card-footer d-flex justify-content-between">
                        <a href="{{ route('approvisionnements.index') }}" class="btn btn-default">
                            <i class="fas fa-times mr-1"></i> Annuler
                        </a>
                        <button type="submit" class="btn btn-info">
                            <i class="fas fa-save mr-1"></i> Enregistrer
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@stop

@section('js')
<script src="{{ asset('js/approvisionnement-edit.js') }}"></script>
@stop
