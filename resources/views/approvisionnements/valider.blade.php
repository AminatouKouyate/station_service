@extends('adminlte::page')

@section('title', 'Valider l\'approvisionnement')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1><i class="fas fa-check-circle mr-2"></i>Valider l'approvisionnement #{{ $approvisionnement->id }}</h1>
        <a href="{{ route('approvisionnements.index') }}" class="btn btn-default">
            <i class="fas fa-arrow-left mr-1"></i> Retour
        </a>
    </div>
@stop

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            {{-- Résumé de la demande --}}
            <div class="card card-outline card-info">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-clipboard-list mr-1"></i> Résumé de la demande</h3>
                </div>
                <div class="card-body p-0">
                    <table class="table table-striped mb-0">
                        <tr>
                            <th style="width: 200px"><i class="fas fa-gas-pump text-primary mr-1"></i> Station</th>
                            <td>{{ $approvisionnement->station->nom ?? '—' }}</td>
                        </tr>
                        <tr>
                            <th><i class="fas fa-truck mr-1"></i> Citerne</th>
                            <td>{{ $approvisionnement->citerne?->libelle ?? '—' }}</td>
                        </tr>
                        <tr>
                            <th><i class="fas fa-tint mr-1"></i> Produit</th>
                            <td>
                                <span class="badge badge-light" style="font-size: 0.95em;">
                                    {{ $approvisionnement->produit->nom ?? '—' }}
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <th><i class="fas fa-user-tie mr-1"></i> Fournisseur</th>
                            <td>{{ $approvisionnement->fournisseur->nom ?? '—' }}</td>
                        </tr>
                        <tr>
                            <th><i class="fas fa-cubes mr-1"></i> Quantité</th>
                            <td class="font-weight-bold">{{ number_format($approvisionnement->quantite, 0, ',', ' ') }} L</td>
                        </tr>
                        <tr>
                            <th><i class="fas fa-calendar-alt mr-1"></i> Date</th>
                            <td>{{ $approvisionnement->date_approvisionnement?->format('d/m/Y') }}</td>
                        </tr>
                        <tr>
                            <th><i class="fas fa-flag mr-1"></i> Statut</th>
                            <td><span class="badge badge-warning px-3 py-1"><i class="fas fa-clock mr-1"></i> En attente</span></td>
                        </tr>
                    </table>
                </div>
            </div>

            {{-- Formulaire de validation --}}
            <div class="card card-outline card-success">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-check-double mr-1"></i> Validation — Confirmer l'approvisionnement</h3>
                </div>
                <form action="{{ route('approvisionnements.valider.store', $approvisionnement) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="card-body">
                        <div class="row">
                            @can('view_prix_achat')
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="prix_unitaire"><i class="fas fa-tag mr-1"></i> Prix unitaire (FCFA)</label>
                                    <input type="number" name="prix_unitaire" id="prix_unitaire" step="0.01" min="0"
                                           data-quantite="{{ $approvisionnement->quantite }}"
                                           class="form-control form-control-lg @error('prix_unitaire') is-invalid @enderror"
                                           value="{{ old('prix_unitaire') }}" placeholder="Ex: 750" required autofocus>
                                    @error('prix_unitaire')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            @endcan
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="citerne_id"><i class="fas fa-database mr-1"></i> Citerne associée</label>
                                    <select name="citerne_id" id="citerne_id"
                                            class="form-control form-control-lg @error('citerne_id') is-invalid @enderror">
                                        <option value="">-- Aucune citerne --</option>
                                        @foreach($citernes as $citerne)
                                            <option value="{{ $citerne->id }}" {{ old('citerne_id') == $citerne->id ? 'selected' : '' }}>
                                                {{ $citerne->libelle }} — {{ $citerne->produit_actuel_label }}
                                                ({{ number_format($citerne->stock_actuel, 0, ',', ' ') }} / {{ number_format($citerne->capacite_max, 0, ',', ' ') }} L)
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('citerne_id')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        @can('view_prix_achat')
                        <div class="callout callout-success">
                            <div class="d-flex justify-content-between align-items-center">
                                <span><i class="fas fa-coins mr-1"></i> <strong>Montant total estimé :</strong></span>
                                <span class="font-weight-bold text-success" style="font-size: 1.3em;" id="montant-total">— FCFA</span>
                            </div>
                        </div>
                        @else
                        <div class="callout callout-info">
                            <p class="mb-0"><i class="fas fa-info-circle mr-1"></i> Le prix provient de la citerne source. S'il n'est pas disponible, un administrateur doit le renseigner.</p>
                        </div>
                        @endcan
                    </div>
                    <div class="card-footer d-flex justify-content-between">
                        <a href="{{ route('approvisionnements.index') }}" class="btn btn-default">
                            <i class="fas fa-times mr-1"></i> Annuler
                        </a>
                        <button type="submit" class="btn btn-success btn-lg">
                            <i class="fas fa-check mr-1"></i> Valider l'approvisionnement
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@stop

@section('js')
<script src="{{ asset('js/approvisionnement-valider.js') }}"></script>
@stop
