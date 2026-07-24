@php
    // Mode "citerne" si on vient d’une citerne.
    // Important : on ne doit afficher la partie hidden(from_citerne/citerne_id) QUE si $selectedCiterne est non-null
    // sinon on aura l'erreur: Attempt to read property "id" on null.
    $approvisionnementCiterne =
        !empty($selectedCiterne) ||
        request()->filled('from_citerne') ||
        !empty(old('from_citerne'));

    $defaultProduitId = old('produit_id', $selectedCiterne?->produit_id);
@endphp

@if($approvisionnementCiterne && !empty($selectedCiterne))
    <input type="hidden" name="from_citerne" value="1">
    <input type="hidden" name="citerne_id" value="{{ $selectedCiterne->id }}">

    <div class="callout callout-success mb-3">
        <p class="mb-0">
            <i class="fas fa-truck mr-1"></i>
            Vous remplissez la <strong>citerne {{ $selectedCiterne->libelle }}</strong>.
            L'approvisionnement d'une station se fera <strong>ultérieurement</strong> (vente / transfert depuis la citerne).
        </p>
    </div>

    <div class="form-group">
        <label for="produit_id"><i class="fas fa-tint mr-1"></i> Produit (gasoil ou essence)</label>
        <select name="produit_id" id="produit_id"
                class="form-control @error('produit_id') is-invalid @enderror" required>
            <option value="">-- Sélectionner un produit --</option>
            @foreach($produits as $produit)
                <option value="{{ $produit->id }}" {{ (string) $defaultProduitId === (string) $produit->id ? 'selected' : '' }}>
                    {{ $produit->nom }}
                </option>
            @endforeach
        </select>
        @error('produit_id')
            <span class="invalid-feedback">{{ $message }}</span>
        @enderror
        <small class="form-text text-muted">Un seul produit à la fois dans la citerne. Si elle est vide, vous pouvez choisir gasoil ou essence.</small>
    </div>
@else
    @php
        $defaultStationId = old('station_id', $selectedStationId ?? null);
    @endphp

    {{-- Station & Produit --}}
    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label for="station_id"><i class="fas fa-gas-pump text-primary mr-1"></i> Station</label>
                <select name="station_id" id="station_id"
                        class="form-control @error('station_id') is-invalid @enderror" required>
                    <option value="">-- Sélectionner une station --</option>
                    @foreach($stations as $station)
                        <option value="{{ $station->id }}" {{ (string) $defaultStationId === (string) $station->id ? 'selected' : '' }}>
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
                <select name="produit_id" id="produit_id"
                        class="form-control @error('produit_id') is-invalid @enderror" required>
                    <option value="">-- Sélectionner un produit --</option>
                    @foreach($produits as $produit)
                        <option value="{{ $produit->id }}" {{ (string) $defaultProduitId === (string) $produit->id ? 'selected' : '' }}>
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
@endif

{{-- Fournisseur --}}
<div class="form-group">
    <label for="fournisseur_id"><i class="fas fa-user-tie mr-1"></i> Fournisseur</label>
    <select name="fournisseur_id" id="fournisseur_id"
            class="form-control @error('fournisseur_id') is-invalid @enderror">
        <option value="">-- Sélectionner (optionnel) --</option>
        @foreach($fournisseurs as $fournisseur)
            <option value="{{ $fournisseur->id }}" {{ old('fournisseur_id') == $fournisseur->id ? 'selected' : '' }}>
                {{ $fournisseur->nom }}
            </option>
        @endforeach
    </select>
    @error('fournisseur_id')
        <span class="invalid-feedback">{{ $message }}</span>
    @enderror
</div>

{{-- Quantité & Date --}}
<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label for="quantite"><i class="fas fa-cubes mr-1"></i> Quantité (Litres)</label>
            <input type="number" name="quantite" id="quantite" step="0.01" min="0.01"
                   class="form-control @error('quantite') is-invalid @enderror"
                   value="{{ old('quantite') }}" placeholder="Ex: 5000" required>
            @error('quantite')
                <span class="invalid-feedback">{{ $message }}</span>
            @enderror
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label for="date_approvisionnement"><i class="fas fa-calendar-alt mr-1"></i> Date</label>
            <input type="date" name="date_approvisionnement" id="date_approvisionnement"
                   class="form-control @error('date_approvisionnement') is-invalid @enderror"
                   value="{{ old('date_approvisionnement', now()->format('Y-m-d')) }}" required>
            @error('date_approvisionnement')
                <span class="invalid-feedback">{{ $message }}</span>
            @enderror
        </div>
    </div>
</div>

@if(!$approvisionnementCiterne)
@can('operations')
<hr>
<div class="callout callout-info">
    <h5><i class="fas fa-info-circle mr-1"></i> Citerne (optionnel)</h5>
    <p class="mb-0">
        Pour remplir une citerne sans toucher au stock station, utilisez le bouton
        <strong>Approvisionner</strong> depuis la fiche citerne.
    </p>
</div>

<div class="form-group">
    <label for="citerne_id"><i class="fas fa-database mr-1"></i> Citerne (en plus du stock station)</label>
    <select name="citerne_id" id="citerne_id"
            class="form-control @error('citerne_id') is-invalid @enderror">
        <option value="">-- Aucune — stock station uniquement --</option>
        @foreach($citernes as $citerne)
            @php
                $oldSelected = old('citerne_id');
                $isSelected = $oldSelected !== null && (string) $oldSelected === (string) $citerne->id;
            @endphp
            <option value="{{ $citerne->id }}" {{ $isSelected ? 'selected' : '' }}>
                {{ $citerne->libelle }} — {{ $citerne->produit_actuel_label }}
                ({{ number_format($citerne->stock_actuel, 0, ',', ' ') }} / {{ number_format($citerne->capacite_max, 0, ',', ' ') }} L)
            </option>
        @endforeach
    </select>
    @error('citerne_id')
        <span class="invalid-feedback">{{ $message }}</span>
    @enderror
</div>
@endcan
@endif

@can('view_prix_achat')
<div class="form-group">
    <label for="prix_unitaire"><i class="fas fa-tag mr-1"></i> Prix unitaire d'achat (FCFA)</label>
    <input type="number" name="prix_unitaire" id="prix_unitaire" step="0.01" min="0"
           class="form-control @error('prix_unitaire') is-invalid @enderror"
           value="{{ old('prix_unitaire') }}" placeholder="Laisser vide = en attente">
    @error('prix_unitaire')
        <span class="invalid-feedback">{{ $message }}</span>
    @enderror
    <small class="form-text text-muted">Laisser vide pour mettre en attente de validation.</small>
</div>
@endcan
