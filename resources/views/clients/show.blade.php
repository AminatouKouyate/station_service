@extends('adminlte::page')

@section('title', 'Détails Client')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1>Détails du Client</h1>
        @can('operations')
        <a href="{{ route('documents.create', ['type' => 'facture', 'client_id' => $client->id]) }}" class="btn btn-success">
            <i class="fas fa-file-invoice"></i> Générer une facture
        </a>
        @endcan
    </div>
@stop

@section('content')
    <div class="row">
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-user-tie mr-1"></i> Informations</h3>
                </div>
                <div class="card-body">
                    <dl>
                        <dt>Nom</dt>
                        <dd>{{ $client->nom }}</dd>

                        <dt>Type</dt>
                        <dd>
                            <span class="badge {{ $client->type === 'grossiste' ? 'badge-warning' : 'badge-info' }}">
                                {{ ucfirst($client->type) }}
                            </span>
                        </dd>

                        <dt>Téléphone</dt>
                        <dd>{{ $client->telephone ?? '—' }}</dd>

                        <dt>Adresse</dt>
                        <dd>{{ $client->adresse ?? '—' }}</dd>

                        <dt>Email</dt>
                        <dd>{{ $client->email ?? '—' }}</dd>

                        <dt>Créé le</dt>
                        <dd>{{ $client->created_at->format('d/m/Y H:i') }}</dd>
                    </dl>
                </div>
                <div class="card-footer">
                    <a href="{{ route('clients.index') }}" class="btn btn-default btn-sm">
                        <i class="fas fa-arrow-left"></i> Retour
                    </a>
                    @can('operations')
                    <a href="{{ route('clients.edit', $client) }}" class="btn btn-info btn-sm">
                        <i class="fas fa-edit"></i> Modifier
                    </a>
                    <form action="{{ route('clients.destroy', $client) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="button" class="btn btn-danger btn-sm btn-delete" data-message="Supprimer ce client ?">
                            <i class="fas fa-trash"></i> Supprimer
                        </button>
                    </form>
                    @endcan
                </div>
            </div>
        </div>
        <div class="col-md-8">
            <div class="row">
                <div class="col-md-6">
                    <div class="small-box bg-success">
                        <div class="inner">
                            <h3>{{ number_format($client->ventes->sum('prix_total'), 0, ',', ' ') }}</h3>
                            <p>Chiffre d'affaires (FCFA)</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-coins"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="small-box bg-info">
                        <div class="inner">
                            <h3>{{ $client->ventes->count() }}</h3>
                            <p>Total achats</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-shopping-cart"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Historique des achats -->
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title"><i class="fas fa-history mr-1"></i> Historique des achats</h3>
                </div>
                <div class="card-body table-responsive p-0">
                    <table class="table table-striped table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Produit</th>
                                <th>Pompe</th>
                                <th class="text-right">Quantité (L)</th>
                                <th class="text-right">Montant (FCFA)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($client->ventes()->with(['produit', 'pompe'])->latest('date_vente')->get() as $vente)
                                <tr>
                                    <td>{{ $vente->date_vente?->format('d/m/Y') ?? $vente->created_at->format('d/m/Y') }}</td>
                                    <td>{{ $vente->produit->nom ?? '—' }}</td>
                                    <td>{{ $vente->pompe->nom ?? '—' }}</td>
                                    <td class="text-right">{{ number_format($vente->quantite, 2, ',', ' ') }}</td>
                                    <td class="text-right font-weight-bold">{{ number_format($vente->prix_total, 0, ',', ' ') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">Aucun achat enregistré</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@stop
