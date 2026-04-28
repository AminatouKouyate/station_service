@extends('adminlte::page')

@section('title', 'Détail de la dépense')

@section('content_header')
    <h1>Détail de la dépense</h1>
@stop

@section('content')
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-body">
                    <dl class="row">
                        <dt class="col-sm-4">Date</dt>
                        <dd class="col-sm-8">{{ $depense->date_depense?->format('d/m/Y') ?? $depense->created_at->format('d/m/Y') }}</dd>

                        <dt class="col-sm-4">Montant</dt>
                        <dd class="col-sm-8">{{ number_format($depense->montant, 2, ',', ' ') }} FCFA</dd>

                        <dt class="col-sm-4">Description</dt>
                        <dd class="col-sm-8">{{ $depense->description ?? '—' }}</dd>
                    </dl>
                </div>
                <div class="card-footer d-flex justify-content-between">
                    <a href="{{ route('depenses.index') }}" class="btn btn-default">Retour</a>
                    <div>
                        <a href="{{ route('depenses.edit', $depense) }}" class="btn btn-info">Modifier</a>
                        <form action="{{ route('depenses.destroy', $depense) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Supprimer cette dépense ?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Supprimer</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop
