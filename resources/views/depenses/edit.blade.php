@extends('adminlte::page')

@section('title', 'Modifier la dépense')

@section('content_header')
    <h1>Modifier la dépense</h1>
@stop

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card card-info">
                <div class="card-header">
                    <h3 class="card-title">Modifier la dépense</h3>
                </div>
                <form action="{{ route('depenses.update', $depense) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="card-body">
                        <div class="form-group">
                            <label for="category">Catégorie</label>
                            <select name="category" id="category"
                                    class="form-control @error('category') is-invalid @enderror">
                                <option value="">-- Sélectionner --</option>
                                @foreach($categoryLabels as $key => $label)
                                    <option value="{{ $key }}" {{ old('category', $depense->category) == $key ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('category')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="description">Description</label>
                            <textarea name="description" id="description" rows="4"
                                      class="form-control @error('description') is-invalid @enderror" required>{{ old('description', $depense->description) }}</textarea>
                            @error('description')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="station_id">Station</label>
                            <select name="station_id" id="station_id"
                                    class="form-control @error('station_id') is-invalid @enderror">
                                <option value="">-- Sélectionner une station --</option>
                                @foreach($stations as $station)
                                    <option value="{{ $station->id }}" {{ old('station_id', $depense->station_id) == $station->id ? 'selected' : '' }}>{{ $station->nom }}</option>
                                @endforeach
                            </select>
                            @error('station_id')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="citerne_id">Citerne <small class="text-muted">(optionnel — pour dépenses de voyage)</small></label>
                            <select name="citerne_id" id="citerne_id" class="form-control @error('citerne_id') is-invalid @enderror">
                                <option value="">— Aucune citerne —</option>
                                @php $citernes = \App\Models\Citerne::with('produit')->orderBy('nom')->get(); @endphp
                                @foreach($citernes as $cit)
                                    <option value="{{ $cit->id }}" {{ old('citerne_id', $depense->citerne_id) == $cit->id ? 'selected' : '' }}>
                                        {{ $cit->libelle }} — {{ $cit->produit_actuel_label }}
                                    </option>
                                @endforeach
                            </select>
                            @error('citerne_id')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        </div>

                        @if(isset($voyages) && $voyages->count() > 0)
                            <div class="form-group">
                                <label for="vente_id">Voyage (vente citerne)</label>
                                <select name="vente_id" id="vente_id"
                                        class="form-control @error('vente_id') is-invalid @enderror">
                                    <option value="">-- Aucune association --</option>
                                    @foreach($voyages as $v)
                                        <option value="{{ $v->id }}"
                                            {{ old('vente_id', $depense->vente_id) == $v->id ? 'selected' : '' }}>
                                            #{{ $v->id }} — {{ $v->citerne?->libelle ?? 'Citerne' }} — {{ $v->date_vente?->format('d/m/Y') ?? '' }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('vente_id')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                                <small class="form-text text-muted">
                                    Utilisé pour déduire les dépenses du coût du voyage correspondant.
                                </small>
                            </div>
                        @endif
                        <div class="form-group">
                            <label for="source_argent">Source de l'argent</label>
                            <select name="source_argent" id="source_argent"
                                    class="form-control @error('source_argent') is-invalid @enderror" required>
                                @foreach($sourceLabels as $key => $label)
                                    <option value="{{ $key }}" {{ old('source_argent', $depense->source_argent) == $key ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                            <small class="form-text text-muted">
                                <strong>Station</strong> = déduit du chiffre d'affaires | <strong>Admin / PDG</strong> = enregistrement uniquement
                            </small>
                            @error('source_argent')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label for="montant">Montant (FCFA)</label>
                                <input type="number" name="montant" id="montant" step="0.01" min="0.01"
                                       class="form-control @error('montant') is-invalid @enderror"
                                       value="{{ old('montant', $depense->montant) }}" required>
                                @error('montant')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="form-group col-md-6">
                                <label for="date_depense">Date</label>
                                <input type="date" name="date_depense" id="date_depense"
                                       class="form-control @error('date_depense') is-invalid @enderror"
                                       value="{{ old('date_depense', optional($depense->date_depense)->format('Y-m-d')) }}" required>
                                @error('date_depense')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="card-footer d-flex justify-content-between">
                        <a href="{{ route('depenses.index') }}" class="btn btn-default">Annuler</a>
                        <button type="submit" class="btn btn-info">Enregistrer</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@stop
