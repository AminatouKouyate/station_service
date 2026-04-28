@extends('adminlte::page')

@section('title', 'Modifier la vente')

@section('content_header')
    <h1>Modifier la vente</h1>
@stop

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card card-info">
                <div class="card-header">
                    <h3 class="card-title">Correction de la vente</h3>
                </div>
                <form action="{{ route('ventes.update', $vente) }}" method="POST" id="vente-form">
                    @csrf
                    @method('PUT')
                    <div class="card-body">
                        <div class="form-group">
                            <label for="pompe_id">Pompe</label>
                            <select name="pompe_id" id="pompe_id" class="form-control @error('pompe_id') is-invalid @enderror" required>
                                <option value="">Sélectionner une pompe</option>
                                @foreach($pumps as $pompe)
                                    <option value="{{ $pompe->id }}" data-prix="{{ $pompe->citerne->produit->prix_vente }}"
                                            data-stock="{{ $pompe->citerne->stock_actuel }}"
                                            data-produit="{{ $pompe->citerne->produit->nom }}"
                                            {{ old('pompe_id', $vente->pompe_id) == $pompe->id ? 'selected' : '' }}>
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
                            <input type="text" id="produit_label" class="form-control" value="{{ $vente->produit->nom ?? '' }}" readonly>
                        </div>

                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label for="prix_unitaire">Prix unitaire (FCFA)</label>
                                <input type="text" id="prix_unitaire" class="form-control" value="{{ $vente->prix_unitaire }}" readonly>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="stock_disponible">Stock disponible (L)</label>
                                <input type="text" id="stock_disponible" class="form-control" value="{{ $vente->pompe->citerne->stock_actuel ?? '' }}" readonly>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label for="index_depart">Index départ</label>
                                <input type="number" name="index_depart" id="index_depart" step="0.01" min="0"

                        <div class="form-group">
                            <label for="montant">Montant total (FCFA)</label>
                            <input type="text" id="montant" class="form-control" value="{{ $vente->montant }}" readonly>
                        </div>
                    </div>
                    <div class="card-footer d-flex justify-content-between">
                        <a href="{{ route('ventes.index') }}" class="btn btn-default">Annuler</a>
                        <button type="submit" class="btn btn-info">Mettre à jour</button>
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
        const quantiteInput = document.getElementById('quantite');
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

            const quantity = parseFloat(quantiteInput.value) || 0;
            const total = selected ? quantity * selected.prix : 0;
            montantInput.value = total > 0 ? total.toFixed(2) : '';
        }

        pompeSelect.addEventListener('change', updateSaleFields);
        quantiteInput.addEventListener('input', updateSaleFields);
        document.addEventListener('DOMContentLoaded', updateSaleFields);
    </script>
@stop
