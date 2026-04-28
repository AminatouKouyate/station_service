@extends('adminlte::page')

@section('title', 'Détails de la Citerne')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1>Détails de la Citerne</h1>
        <div>
            <a href="{{ route('citernes.edit', $citerne) }}" class="btn btn-info">
                <i class="fas fa-edit"></i> Modifier
            </a>
            <form action="{{ route('citernes.destroy', $citerne) }}" method="POST" class="d-inline"
                  onsubmit="return confirm('Supprimer cette citerne ?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">
                    <i class="fas fa-trash"></i> Supprimer
                </button>
            </form>
        </div>
    </div>
@stop

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-body">
                    <dl class="row">
                        <dt class="col-sm-4">Produit</dt>
                        <dd class="col-sm-8">{{ $citerne->produit->nom }} ({{ $citerne->produit->type }})</dd>

                        <dt class="col-sm-4">Plaque avant</dt>
                        <dd class="col-sm-8">{{ $citerne->plaque_avant }}</dd>

                        <dt class="col-sm-4">Plaque arrière</dt>
                        <dd class="col-sm-8">{{ $citerne->plaque_arriere }}</dd>

                        <dt class="col-sm-4">Capacité maximale</dt>
                        <dd class="col-sm-8">{{ number_format($citerne->capacite_max, 2, ',', ' ') }} L</dd>

                        <dt class="col-sm-4">Stock actuel</dt>
                        <dd class="col-sm-8">{{ number_format($citerne->stock_actuel, 2, ',', ' ') }} L</dd>

                        <dt class="col-sm-4">Disponible</dt>
                        <dd class="col-sm-8">{{ number_format($citerne->disponible, 2, ',', ' ') }} L</dd>

                        <dt class="col-sm-4">Dernière mise à jour</dt>
                        <dd class="col-sm-8">{{ $citerne->updated_at->format('d/m/Y H:i') }}</dd>
                    </dl>
                </div>
                <div class="card-footer">
                    <a href="{{ route('citernes.index') }}" class="btn btn-default">Retour à la liste</a>
                </div>
            </div>
        </div>
    </div>
@stop
