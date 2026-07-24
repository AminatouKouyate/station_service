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

                        <dt class="col-sm-4">Catégorie</dt>
                        <dd class="col-sm-8">{{ $depense->category_label }}</dd>

                        <dt class="col-sm-4">Description</dt>
                        <dd class="col-sm-8">{{ $depense->description ?? '—' }}</dd>

                        <dt class="col-sm-4">Station</dt>
                        <dd class="col-sm-8">{{ $depense->station->nom ?? '—' }}</dd>

                        @if($depense->citerne_id)
                            <dt class="col-sm-4">Citerne</dt>
                            <dd class="col-sm-8">{{ $depense->citerne->libelle ?? '—' }}</dd>
                        @endif

                        <dt class="col-sm-4">Source de l'argent</dt>
                        <dd class="col-sm-8">
                            <span class="badge badge-{{ ($depense->source_argent ?? 'station') === 'station' ? 'warning' : 'info' }}">
                                {{ $depense->source_label }}
                            </span>
                            @if(($depense->source_argent ?? 'station') === 'station')
                                <small class="text-muted ml-1">Déduit du chiffre d'affaires</small>
                            @else
                                <small class="text-muted ml-1">Enregistrement uniquement</small>
                            @endif
                        </dd>

                        @if(!empty($depense->vente_id))
                            <dt class="col-sm-4">Voyage (vente citerne)</dt>
                            <dd class="col-sm-8">
                                @php
                                    $vente = $depense->relationLoaded('vente') ? $depense->vente : $depense->vente()->first();
                                @endphp

                                <a href="{{ route('ventes.show', $vente) }}" class="font-weight-bold">
                                    Vente #{{ $vente->id }}
                                </a>
                                <div class="text-muted">
                                    @if($vente?->citerne)
                                        Citerne: {{ $vente->citerne->libelle }}
                                    @endif
                                    @if($vente?->date_vente)
                                        — Date: {{ $vente->date_vente->format('d/m/Y') }}
                                    @endif
                                </div>
                            </dd>
                        @endif
                    </dl>
                </div>
                <div class="card-footer d-flex justify-content-between">
                    <a href="{{ route('depenses.index') }}" class="btn btn-default">Retour</a>
                    <div>
                        <a href="{{ route('depenses.edit', $depense) }}" class="btn btn-info">Modifier</a>
                        <form action="{{ route('depenses.destroy', $depense) }}" method="POST" class="d-inline delete-form">
                            @csrf
                            @method('DELETE')
                            <button type="button" class="btn btn-danger btn-delete" data-message="Supprimer cette dépense ?">Supprimer</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop
