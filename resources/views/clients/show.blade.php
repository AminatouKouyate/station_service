@extends('adminlte::page')

@section('title', 'Détails Client')

@section('content_header')
    <h1>Détails du Client</h1>
@stop

@section('content')
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-body">
                    <dl class="row">
                        <dt class="col-sm-4">Nom</dt>
                        <dd class="col-sm-8">{{ $client->nom }}</dd>

                        <dt class="col-sm-4">Téléphone</dt>
                        <dd class="col-sm-8">{{ $client->telephone ?? '—' }}</dd>

                        <dt class="col-sm-4">Adresse</dt>
                        <dd class="col-sm-8">{{ $client->adresse ?? '—' }}</dd>

                        <dt class="col-sm-4">Email</dt>
                        <dd class="col-sm-8">{{ $client->email ?? '—' }}</dd>

                        <dt class="col-sm-4">Total achats</dt>
                        <dd class="col-sm-8">{{ $client->ventes->count() }}</dd>

                        <dt class="col-sm-4">Chiffre d'affaires total</dt>
                        <dd class="col-sm-8">{{ number_format($client->ventes->sum('montant'), 0, ',', ' ') }} FCFA</dd>

                        <dt class="col-sm-4">Créé le</dt>
                        <dd class="col-sm-8">{{ $client->created_at->format('d/m/Y H:i') }}</dd>

                        <dt class="col-sm-4">Mis à jour le</dt>
                        <dd class="col-sm-8">{{ $client->updated_at->format('d/m/Y H:i') }}</dd>
                    </dl>
                </div>
                <div class="card-footer d-flex justify-content-between">
                    <a href="{{ route('clients.index') }}" class="btn btn-default">Retour</a>
                    <div>
                        <a href="{{ route('clients.edit', $client) }}" class="btn btn-info">Modifier</a>
                        <form action="{{ route('clients.destroy', $client) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Supprimer ce client ?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Supprimer</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Historique des achats -->
    <div class="row mt-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Historique des achats</h3>
                </div>
                <div class="card-body table-responsive p-0">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Produit</th>
                                <th>Pompe</th>
                                <th>Quantité (L)</th>
                                <th>Montant</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($client->ventes()->with(['produit', 'pompe'])->latest()->get() as $vente)
                                <tr>
                                    <td>{{ $vente->created_at->format('d/m/Y') }}</td>
                                    <td>{{ $vente->produit->nom ?? '—' }}</td>
                                    <td>{{ $vente->pompe->nom ?? '—' }}</td>
                                    <td>{{ number_format($vente->quantite, 2, ',', ' ') }}</td>
                                    <td>{{ number_format($vente->montant, 0, ',', ' ') }} FCFA</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted">Aucun achat enregistré</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@stop
