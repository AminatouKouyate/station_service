@extends('adminlte::page')

@section('title', 'Nouveau voyage citerne')

@section('content_header')
    <h1><i class="fas fa-route mr-2"></i> Ajouter un voyage citerne</h1>
@stop

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card card-warning card-outline">
                <form action="{{ route('voyages.store') }}" method="POST" id="voyage-form">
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
                            <label>Citerne <span class="text-danger">*</span></label>
                            <select name="citerne_id" id="voyage_citerne" class="form-control @error('citerne_id') is-invalid @enderror" required>
                                <option value="">— Sélectionner —</option>
                                @foreach($citernes as $cit)
                                    <option value="{{ $cit->id }}" data-capacite="{{ $cit->capacite_max }}" {{ old('citerne_id') == $cit->id ? 'selected' : '' }}>
                                        {{ $cit->libelle }}
                                    </option>
                                @endforeach
                            </select>
                            @error('citerne_id')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        </div>

                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label>Date de départ <span class="text-danger">*</span></label>
                                <input type="date" name="date_depart" class="form-control @error('date_depart') is-invalid @enderror"
                                       value="{{ old('date_depart', now()->format('Y-m-d')) }}" required>
                                @error('date_depart')<span class="invalid-feedback">{{ $message }}</span>@enderror
                            </div>
                            <div class="form-group col-md-6">
                                <label>Date d'arrivée</label>
                                <input type="date" class="form-control" value="" disabled>
                                <small class="form-text text-muted">
                                    Laissée vide à la création — renseignée au retour de la citerne.
                                </small>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label>Capacité (L) <span class="text-danger">*</span></label>
                                <input type="number" name="capacite" id="voyage_capacite" step="0.01" min="0.01"
                                       class="form-control @error('capacite') is-invalid @enderror"
                                       value="{{ old('capacite') }}" required>
                                @error('capacite')<span class="invalid-feedback">{{ $message }}</span>@enderror
                            </div>
                            <div class="form-group col-md-6">
                                <label>Prix par litre voyage (FCFA/L) <span class="text-danger">*</span></label>
                                <input type="number" name="prix_litre_voyage" id="voyage_prix_litre" step="0.01" min="0"
                                       class="form-control @error('prix_litre_voyage') is-invalid @enderror"
                                       value="{{ old('prix_litre_voyage') }}" required>
                                @error('prix_litre_voyage')<span class="invalid-feedback">{{ $message }}</span>@enderror
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Recette (FCFA) <small class="text-muted">= Capacité × Prix par litre voyage</small></label>
                            <input type="text" id="voyage_recette" class="form-control font-weight-bold text-success" readonly style="font-size:1.2em;">
                        </div>
                    </div>
                    <div class="card-footer d-flex justify-content-between">
                        <a href="{{ route('voyages.index') }}" class="btn btn-default">Annuler</a>
                        <button type="submit" class="btn btn-warning">Enregistrer le voyage</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@stop

@section('js')
<script>
    (function () {
        const citerne = document.getElementById('voyage_citerne');
        const capacite = document.getElementById('voyage_capacite');
        const prix = document.getElementById('voyage_prix_litre');
        const recette = document.getElementById('voyage_recette');

        function format(n) {
            return new Intl.NumberFormat('fr-FR').format(Math.round(n)) + ' FCFA';
        }

        function calc() {
            const c = parseFloat(capacite.value) || 0;
            const p = parseFloat(prix.value) || 0;
            recette.value = format(c * p);
        }

        function updateCapacite() {
            capacite.value = citerne.options[citerne.selectedIndex]?.dataset.capacite || '';
            calc();
        }

        citerne.addEventListener('change', updateCapacite);
        capacite.addEventListener('input', calc);
        prix.addEventListener('input', calc);

        if (citerne.value && !capacite.value) {
            updateCapacite();
        }

        calc();
    })();
</script>
@stop
