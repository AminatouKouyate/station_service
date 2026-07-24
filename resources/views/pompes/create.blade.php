@extends('adminlte::page')
@section('title', 'Ajouter une Pompe')
@section('content_header')
    <h1>Ajouter une Pompe</h1>
@stop
@section('content')
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card card-primary">
                <div class="card-header"><h3 class="card-title">Nouvelle Pompe</h3></div>
                <form action="{{ route('pompes.store') }}" method="POST">
                    @csrf
                    <div class="card-body">
                        <div class="form-group">
                            <label for="nom">Nom de la pompe</label>
                            <input type="text" name="nom" id="nom" class="form-control @error('nom') is-invalid @enderror" value="{{ old('nom') }}" placeholder="Ex: Pompe 1 (Gasoil/Essence)" required>
                            @error('nom')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        </div>
                        <div class="form-group">
                            <label for="station_id">Station</label>
                            <select name="station_id" id="station_id" class="form-control @error('station_id') is-invalid @enderror" required>
                                <option value="">-- Sélectionner --</option>
                                @foreach($stations as $station)
                                    <option value="{{ $station->id }}" {{ old('station_id') == $station->id ? 'selected' : '' }}>{{ $station->nom }}</option>
                                @endforeach
                            </select>
                            @error('station_id')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        </div>
                        <small class="form-text text-muted mb-3"><i class="fas fa-info-circle"></i> Chaque pompe dispose de deux pistolets (Gasoil et Essence).</small>
                    </div>
                    <div class="card-footer d-flex justify-content-between">
                        <a href="{{ route('pompes.index') }}" class="btn btn-default">Annuler</a>
                        <button type="submit" class="btn btn-primary">Ajouter</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@stop
