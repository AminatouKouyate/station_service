@extends('adminlte::page')

@section('title', isset($selectedCiterne) ? 'Approvisionner '.$selectedCiterne->libelle : 'Demander un approvisionnement')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1>
            <i class="fas fa-truck-loading mr-2"></i>
            @if(isset($selectedCiterne) && $selectedCiterne)
                Approvisionner — {{ $selectedCiterne->libelle }}
            @else
                Demander un approvisionnement
            @endif
        </h1>
        <a href="{{ $cancelUrl ?? route('approvisionnements.index') }}" class="btn btn-default">
            <i class="fas fa-arrow-left mr-1"></i> Retour
        </a>
    </div>
@stop

@section('content')
    @if(isset($selectedCiterne) && $selectedCiterne)
        <div class="alert alert-light border mb-3">
            <i class="fas fa-database text-primary mr-1"></i>
            <strong>{{ $selectedCiterne->libelle }}</strong> —
            {{ $selectedCiterne->produit_actuel_label }} —
            stock : {{ number_format($selectedCiterne->stock_actuel, 0, ',', ' ') }} /
            {{ number_format($selectedCiterne->capacite_max, 0, ',', ' ') }} L
            ({{ number_format($selectedCiterne->disponible, 0, ',', ' ') }} L disponibles).
            <br><small class="text-muted">Pas de station ici : le carburant entre dans la citerne. La station sera approvisionnée plus tard depuis cette citerne.</small>
        </div>
    @endif

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card card-outline card-primary">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-truck-loading mr-1"></i>
                        @if(isset($selectedCiterne) && $selectedCiterne)
                            Nouvel approvisionnement pour cette citerne
                        @else
                            Nouvelle demande d'approvisionnement
                        @endif
                    </h3>
                </div>
                <form action="{{ route('approvisionnements.store') }}" method="POST">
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
                        @include('approvisionnements._form')
                    </div>
                    <div class="card-footer d-flex justify-content-between">
                        <a href="{{ $cancelUrl ?? route('approvisionnements.index') }}" class="btn btn-default">
                            <i class="fas fa-times mr-1"></i> Annuler
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-paper-plane mr-1"></i>
                            @can('valider_approvisionnement')
                                Enregistrer
                            @else
                                Envoyer la demande
                            @endcan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@stop
