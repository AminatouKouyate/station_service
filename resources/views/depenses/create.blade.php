@extends('adminlte::page')

@section('title', 'Ajouter une dépense')

@section('content_header')
    <h1>Ajouter une dépense</h1>
@stop

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title">Nouvelle dépense</h3>
                </div>
                <form action="{{ route('depenses.store') }}" method="POST">
                    @csrf
                    <div class="card-body">
                        <div class="form-group">
                            <label for="description">Description</label>
                            <textarea name="description" id="description" rows="4"
                                      class="form-control @error('description') is-invalid @enderror" required>{{ old('description') }}</textarea>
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
                                    <option value="{{ $station->id }}" {{ old('station_id') == $station->id ? 'selected' : '' }}>{{ $station->nom }}</option>
                                @endforeach
                            </select>
                            @error('station_id')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label for="montant">Montant (FCFA)</label>
                                <input type="number" name="montant" id="montant" step="0.01" min="0.01"
                                       class="form-control @error('montant') is-invalid @enderror"
                                       value="{{ old('montant') }}" required>
                                @error('montant')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="form-group col-md-6">
                                <label for="date_depense">Date</label>
                                <input type="date" name="date_depense" id="date_depense"
                                       class="form-control @error('date_depense') is-invalid @enderror"
                                       value="{{ old('date_depense', now()->format('Y-m-d')) }}" required>
                                @error('date_depense')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="card-footer d-flex justify-content-between">
                        <a href="{{ route('depenses.index') }}" class="btn btn-default">Annuler</a>
                        <button type="submit" class="btn btn-primary">Ajouter</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@stop
