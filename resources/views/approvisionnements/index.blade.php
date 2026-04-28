@extends('adminlte::page')

@section('title', 'Approvisionnements')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1>Historique des Approvisionnements</h1>
        <a href="{{ route('approvisionnements.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Ajouter une Livraison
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
            <form action="{{ route('approvisionnements.index') }}" method="GET" class="form-inline">
                <div class="input-group mr-2">
                    <input type="text" name="search" class="form-control" placeholder="Rechercher fournisseur, produit ou référence..."
                           value="{{ request('search') }}">
                </div>
                <button type="submit" class="btn btn-default">
                    <i class="fas fa-search"></i> Filtrer
                </button>
            </form>
        </div>
        <div class="card-body p-0">
            <table class="table table-striped table-hover mb-0">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Fournisseur</th>
                        <th>Citerne</th>
                        <th>Produit</th>
                        <th>Quantité</th>
                        <th>Montant</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($approvisionnements as $approvisionnement)
                        <tr>
                            <td>{{ optional($approvisionnement->date_livraison)->format('d/m/Y') }}</td>
                            <td>{{ $approvisionnement->fournisseur->nom ?? '—' }}</td>
                            <td>#{{ $approvisionnement->citerne->id ?? '—' }}</td>
                            <td>{{ $approvisionnement->citerne->produit->nom ?? '—' }}</td>
                            <td>{{ number_format($approvisionnement->quantite, 2, ',', ' ') }} L</td>
                            <td>{{ number_format($approvisionnement->montant, 2, ',', ' ') }} FCFA</td>
                            <td class="text-right">
                                <a href="{{ route('approvisionnements.show', $approvisionnement) }}" class="btn btn-sm btn-secondary">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('approvisionnements.edit', $approvisionnement) }}" class="btn btn-sm btn-info">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('approvisionnements.destroy', $approvisionnement) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Supprimer cet approvisionnement ?')">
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
                            <td colspan="7" class="text-center text-muted py-4">Aucun approvisionnement trouvé.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($approvisionnements->hasPages())
            <div class="card-footer">
                {{ $approvisionnements->links() }}
            </div>
        @endif
    </div>
@stop
