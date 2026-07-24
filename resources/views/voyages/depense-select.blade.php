@extends('adminlte::page')

@section('title', 'Dépenses de voyage')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1><i class="fas fa-money-bill-wave mr-2"></i> Dépenses de la citerne</h1>
        <a href="{{ route('voyages.index') }}" class="btn btn-default"><i class="fas fa-arrow-left"></i> Retour</a>
    </div>
@stop

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card card-warning card-outline">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-plus mr-1"></i> Nouvelle dépense de la citerne (entretien, réparation, etc.)</h3>
                </div>
                <form action="{{ route('voyages.depenses.select.store') }}" method="POST">
                    @csrf
                    <div class="card-body">
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <div class="form-group">
                            <label for="citerne_id">Citerne <span class="text-danger">*</span></label>
                            <select name="citerne_id" id="citerne_id"
                                    class="form-control @error('citerne_id') is-invalid @enderror" required>
                                <option value="">-- Choisir la citerne --</option>
                                @foreach($citernes as $cit)
                                    <option value="{{ $cit->id }}" {{ old('citerne_id') == $cit->id ? 'selected' : '' }}>
                                        {{ $cit->libelle }}
                                    </option>
                                @endforeach
                            </select>
                            @error('citerne_id')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        </div>

                        <div class="form-group">
                            <label for="description">Description de la dépense <span class="text-danger">*</span></label>
                            <textarea name="description" id="description" rows="3"
                                      class="form-control @error('description') is-invalid @enderror"
                                      placeholder="Ex: entretien, réparation, vidange, pièces de la citerne..."
                                      required>{{ old('description') }}</textarea>
                            @error('description')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        </div>

                        <div class="form-group">
                            <label for="montant">Montant de la dépense (FCFA) <span class="text-danger">*</span></label>
                            <input type="number" name="montant" id="montant" step="1" min="1"
                                   class="form-control @error('montant') is-invalid @enderror"
                                   value="{{ old('montant') }}" required>
                            @error('montant')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        </div>
                    </div>
                    <div class="card-footer d-flex justify-content-between">
                        <a href="{{ route('voyages.index') }}" class="btn btn-default">Annuler</a>
                        <button type="submit" class="btn btn-warning">
                            <i class="fas fa-plus mr-1"></i> Ajouter la dépense
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@stop
