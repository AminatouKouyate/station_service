@extends('adminlte::page')

@section('title', 'Détails de la Pompe')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1>Détails de la Pompe</h1>
        <div>
            <a href="{{ route('ventes.create', ['pompe_id' => $pompe->id]) }}" class="btn btn-success mr-2">
                <i class="fas fa-cash-register"></i> Nouvelle vente
            </a>
            <a href="{{ route('pompes.edit', $pompe) }}" class="btn btn-info">
                <i class="fas fa-edit"></i> Modifier
            </a>
            <form action="{{ route('pompes.destroy', $pompe) }}" method="POST" class="d-inline"
                  onsubmit="return confirm('Supprimer cette pompe ?')">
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
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-body">
                    <dl class="row">
                        <dt class="col-sm-4">Nom</dt>
                        <dd class="col-sm-8">{{ $pompe->nom }}</dd>

                        <dt class="col-sm-4">Citerne</dt>
                        <dd class="col-sm-8">#{{ $pompe->citerne->id ?? '—' }}</dd>

                        <dt class="col-sm-4">Produit</dt>
                        <dd class="col-sm-8">{{ $pompe->citerne->produit->nom ?? '—' }}</dd>

                        <dt class="col-sm-4">Stock actuel</dt>
                        <dd class="col-sm-8">{{ number_format($pompe->citerne->stock_actuel ?? 0, 2, ',', ' ') }} L</dd>

                        <dt class="col-sm-4">Statut</dt>
                        <dd class="col-sm-8">
                            <span class="badge badge-{{ $pompe->is_active ? 'success' : 'secondary' }}">
                                {{ $pompe->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </dd>

                        <dt class="col-sm-4">Volume vendu</dt>
                        <dd class="col-sm-8">{{ number_format($totalQuantite, 2, ',', ' ') }} L</dd>

                        <dt class="col-sm-4">Montant total</dt>
                        <dd class="col-sm-8">{{ number_format($totalMontant, 2, ',', ' ') }} FCFA</dd>
                    </dl>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-secondary">
                <div class="card-header">
                    <h3 class="card-title">Ventes récentes</h3>
                </div>
                <div class="card-body p-0">
                    <table class="table table-sm mb-0">
                        <thead>
                            <tr>
                                <th>Quantité</th>
                                <th>Montant</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($ventes as $vente)
                                <tr>
                                    <td>{{ number_format($vente->quantite, 2, ',', ' ') }} L</td>
                                    <td>{{ number_format($vente->montant, 2, ',', ' ') }} FCFA</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="2" class="text-center text-muted py-3">Aucune vente enregistrée.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-3">
        <a href="{{ route('pompes.index') }}" class="btn btn-default">Retour à la liste des pompes</a>
    </div>
@stop
