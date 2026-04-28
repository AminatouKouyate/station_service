@extends('adminlte::page')

@section('title', 'Ventes')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1>Historique des ventes</h1>
        <a href="{{ route('ventes.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Nouvelle Vente
        </a>
    </div>
@stop

@section('content')
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <button type="button" class="close" data-dismiss="alert">&times;</button>
            {{ session('success') }}
        </div>
    @endif

    <div class="card">
        <div class="card-header">
            <form action="{{ route('ventes.index') }}" method="GET" class="form-inline">
                <div class="input-group mr-2">
                    <input type="text" name="search" class="form-control" placeholder="Recherche pompe, produit, caissier..."
                           value="{{ request('search') }}">
                </div>
                <button type="submit" class="btn btn-default">
                    <i class="fas fa-search"></i> Rechercher
                </button>
            </form>
        </div>
        <div class="card-body p-0">
            <table class="table table-striped table-hover mb-0">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Pompe</th>
                        <th>Produit</th>
                        <th>Caissier</th>
                        <th>Quantité</th>
                        <th>Prix unitaire</th>
                        <th>Montant</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($ventes as $vente)
                        <tr>
                            <td>{{ $vente->created_at->format('d/m/Y H:i') }}</td>
                            <td>{{ $vente->pompe->nom ?? '—' }}</td>
                            <td>{{ $vente->produit->nom ?? '—' }}</td>
                            <td>{{ $vente->user->name ?? '—' }}</td>
                            <td>{{ number_format($vente->quantite, 2, ',', ' ') }} L</td>
                            <td>{{ number_format($vente->prix_unitaire, 2, ',', ' ') }} FCFA</td>
                            <td>{{ number_format($vente->montant, 2, ',', ' ') }} FCFA</td>
                            <td class="text-right">
                                <a href="{{ route('ventes.show', $vente) }}" class="btn btn-sm btn-secondary">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('ventes.edit', $vente) }}" class="btn btn-sm btn-info">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('ventes.destroy', $vente) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Supprimer cette vente ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">Aucune vente trouvée.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($ventes->hasPages())
            <div class="card-footer">
                {{ $ventes->links() }}
            </div>
        @endif
    </div>
@stop
