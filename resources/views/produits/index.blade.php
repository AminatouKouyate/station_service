@extends('adminlte::page')

@section('title', 'Produits')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1>Gestion des Produits (Carburants)</h1>
        <a href="{{ route('produits.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Ajouter un Produit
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
            <form action="{{ route('produits.index') }}" method="GET" class="form-inline">
                <div class="input-group mr-2">
                    <input type="text" name="search" class="form-control" placeholder="Rechercher un produit..."
                           value="{{ $filters['search'] ?? '' }}">
                </div>
                <div class="input-group mr-2">
                    <select name="type" class="form-control">
                        <option value="">Tous les types</option>
                        @foreach($types as $type)
                            <option value="{{ $type }}" {{ ($filters['type'] ?? '') === $type ? 'selected' : '' }}>
                                {{ $type }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="btn btn-default">
                    <i class="fas fa-search"></i> Filtrer
                </button>
            </form>
        </div>

        <div class="card-body p-0">
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Type</th>
                        <th>Prix Achat</th>
                        <th>Prix Vente</th>
                        <th>Stock</th>
                        <th>Unité</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($produits as $produit)
                        <tr>
                            <td>
                                <i class="fas fa-gas-pump text-primary mr-1"></i>
                                {{ $produit->nom }}
                            </td>
                            <td><span class="badge badge-info">{{ $produit->type }}</span></td>
                            <td>{{ number_format($produit->prix_achat, 2, ',', ' ') }} FCFA</td>
                            <td><strong>{{ number_format($produit->prix_vente, 2, ',', ' ') }} FCFA</strong></td>
                            <td>
                                @if($produit->stock <= 0)
                                    <span class="badge badge-danger">{{ number_format($produit->stock, 2, ',', ' ') }}</span>
                                @elseif($produit->stock < 500)
                                    <span class="badge badge-warning">{{ number_format($produit->stock, 2, ',', ' ') }}</span>
                                @else
                                    <span class="badge badge-success">{{ number_format($produit->stock, 2, ',', ' ') }}</span>
                                @endif
                            </td>
                            <td>{{ $produit->unite }}</td>
                            <td class="text-right">
                                <a href="{{ route('produits.edit', $produit) }}" class="btn btn-sm btn-info">
                                    <i class="fas fa-edit"></i> Modifier
                                </a>
                                <form action="{{ route('produits.destroy', $produit) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Supprimer le produit {{ $produit->nom }} ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        <i class="fas fa-trash"></i> Supprimer
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">Aucun produit trouvé.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($produits->hasPages())
            <div class="card-footer">
                {{ $produits->links() }}
            </div>
        @endif
    </div>
@stop
