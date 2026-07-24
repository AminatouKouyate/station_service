@extends('adminlte::page')

@section('title', 'Modifier la Pompe')

@section('content_header')
    <h1>Modifier la Pompe</h1>
@stop

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card card-info">
                <div class="card-header">
                    <h3 class="card-title">Modifier la Pompe</h3>
                </div>
                <form action="{{ route('pompes.update', $pompe) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="card-body">
                        <div class="form-group">
                            <label for="nom">Nom de la pompe</label>
                            <input type="text" name="nom" id="nom" class="form-control @error('nom') is-invalid @enderror"
                                   value="{{ old('nom', $pompe->nom) }}" required autofocus>
                            @error('nom')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="station_id">Station</label>
                            <select name="station_id" id="station_id" class="form-control @error('station_id') is-invalid @enderror" required>
                                <option value="">-- Sélectionner une station --</option>
                                @foreach($stations as $station)
                                    <option value="{{ $station->id }}" {{ old('station_id', $pompe->station_id) == $station->id ? 'selected' : '' }}>
                                        {{ $station->nom }}
                                    </option>
                                @endforeach
                            </select>
                            @error('station_id')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="citerne_id">Citerne</label>
                            <select name="citerne_id" id="citerne_id" class="form-control @error('citerne_id') is-invalid @enderror" required>
                                <option value="">-- Sélectionner une citerne --</option>
                                @foreach($citernes as $citerne)
                                    <option value="{{ $citerne->id }}" {{ old('citerne_id', $pompe->citerne_id) == $citerne->id ? 'selected' : '' }}>
                                        #{{ $citerne->id }} — {{ $citerne->produit_actuel_label }}
                                    </option>
                                @endforeach
                            </select>
                            @error('citerne_id')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-check">
                            <input type="checkbox" name="is_active" id="is_active" value="1"
                                   class="form-check-input" {{ old('is_active', $pompe->is_active) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_active">Pompe active</label>
                        </div>
                    </div>

                    <div class="card-footer d-flex justify-content-between">
                        <a href="{{ route('pompes.index') }}" class="btn btn-default">Annuler</a>
                        <button type="submit" class="btn btn-info">Enregistrer</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@stop
