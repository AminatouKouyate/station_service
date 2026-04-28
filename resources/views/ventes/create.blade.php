@extends('adminlte::page')

@section('title', 'Nouvelle vente')

@section('content_header')
    <h1>Enregistrer une vente</h1>
@stop

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title">Vente par pompe</h3>
                </div>
                <form action="{{ route('ventes.store') }}" method="POST" id="vente-form">
                    @csrf
                    <div class="card-body">
                        <div class="form-group">
                            <label for="pompe_id">Pompe</label>
                            <select name="pompe_id" id="pompe_id" class="form-control @error('pompe_id') is-invalid @enderror" required>
                                <option value="">Sélectionner une pompe</option>
                                @foreach($pumps as $pompe)
                                    <option value="{{ $pompe->id }}" data-prix="{{ $pompe->citerne->produit->prix_vente }}"
                                            data-stock="{{ $pompe->citerne->stock_actuel }}"
                                            data-produit="{{ $pompe->citerne->produit->nom }}"
                                            {{ old('pompe_id', $selectedPump->id ?? '') == $pompe->id ? 'selected' : '' }}>
                                        {{ $pompe->nom }} — {{ $pompe->citerne->produit->nom ?? 'Produit indisponible' }}
                                    </option>
                                @endforeach
                            </select>
                            @error('pompe_id')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>Produit</label>
                            <input type="text" id="produit_label" class="form-control" value="{{ $selectedPump?->citerne?->produit?->nom ?? '' }}" readonly>
                        </div>

                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label for="prix_unitaire">Prix unitaire (FCFA)</label>
                                <input type="text" id="prix_unitaire" class="form-control" value="{{ $selectedPump?->citerne?->produit?->prix_vente ?? '' }}" readonly>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="stock_disponible">Stock disponible (L)</label>
                                <input type="text" id="stock_disponible" class="form-control" value="{{ $selectedPump?->citerne?->stock_actuel ?? '' }}" readonly>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label for="index_depart">Index départ</label>
                                <input type="number" name="index_depart" id="index_depart" step="0.01" min="0"
                                       class="form-control @error('index_depart') is-invalid @enderror"
                                       value="{{ old('index_depart') }}" required>
                                @error('index_depart')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="form-group col-md-6">
                                <label for="index_arrivee">Index arrivée</label>
                                <input type="number" name="index_arrivee" id="index_arrivee" step="0.01" min="0"
                                       class="form-control @error('index_arrivee') is-invalid @enderror"
                                       value="{{ old('index_arrivee') }}" required>
                                @error('index_arrivee')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Quantité calculée (L)</label>
                            <input type="text" id="quantite_calc" class="form-control" readonly>
                        </div>

                        <div class="form-group">
                            <label for="montant">Montant total (FCFA)</label>
                            <input type="text" id="montant" class="form-control" readonly>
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
    <script>
        const pumpOptions = Array.from(document.querySelectorAll('#pompe_id option'))
            .filter(option => option.value !== '')
            .map(option => ({
                id: option.value,
                produit: option.dataset.produit,
                prix: parseFloat(option.dataset.prix || '0'),
                stock: parseFloat(option.dataset.stock || '0'),
            }));

        const pompeSelect = document.getElementById('pompe_id');
        const produitLabel = document.getElementById('produit_label');
        const prixUnitaire = document.getElementById('prix_unitaire');
        const stockDisponible = document.getElementById('stock_disponible');
        const indexDepartInput = document.getElementById('index_depart');
        const indexArriveeInput = document.getElementById('index_arrivee');
        const quantiteCalcInput = document.getElementById('quantite_calc');
        const montantInput = document.getElementById('montant');

        function updateSaleFields() {
            const selected = pumpOptions.find(item => item.id === pompeSelect.value);

            if (selected) {
                produitLabel.value = selected.produit;
                prixUnitaire.value = selected.prix.toFixed(2);
                stockDisponible.value = selected.stock.toFixed(2);
            } else {
                produitLabel.value = '';
                prixUnitaire.value = '';
                stockDisponible.value = '';
            }

            const indexDepart = parseFloat(indexDepartInput.value) || 0;
            const indexArrivee = parseFloat(indexArriveeInput.value) || 0;
            const quantite = indexArrivee - indexDepart;
            quantiteCalcInput.value = quantite > 0 ? quantite.toFixed(2) : '';

            const total = selected && quantite > 0 ? quantite * selected.prix : 0;
            montantInput.value = total > 0 ? total.toFixed(2) : '';
        }

        pompeSelect.addEventListener('change', updateSaleFields);
        indexDepartInput.addEventListener('input', updateSaleFields);
        indexArriveeInput.addEventListener('input', updateSaleFields);
        document.addEventListener('DOMContentLoaded', updateSaleFields);
    </script>
@stop
