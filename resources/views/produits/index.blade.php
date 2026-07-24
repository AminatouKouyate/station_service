@extends('adminlte::page')

@section('title', 'Produits')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1><i class="fas fa-gas-pump mr-2"></i> Gestion des Produits (Carburants)</h1>
        <a href="{{ route('produits.create') }}" class="btn btn-warning">
            <i class="fas fa-plus mr-1"></i> Ajouter un Produit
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

    {{-- Filtres --}}
    <div class="card card-outline card-primary mb-3">
        <div class="card-body py-2">
            <form action="{{ route('produits.index') }}" method="GET" class="form-inline flex-wrap" style="gap:0.5rem;">
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Rechercher un produit..."
                       value="{{ $filters['search'] ?? '' }}">
                <select name="type" class="form-control form-control-sm">
                    <option value="">Tous les types</option>
                    @foreach($types as $type)
                        <option value="{{ $type }}" {{ ($filters['type'] ?? '') === $type ? 'selected' : '' }}>
                            {{ $type }}
                        </option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-primary btn-sm">
                    <i class="fas fa-filter mr-1"></i> Filtrer
                </button>
                <a href="{{ route('produits.index') }}" class="btn btn-link btn-sm">Réinitialiser</a>
            </form>
        </div>
    </div>

    {{-- KPIs --}}
    <div class="row">
        <div class="col-xl-3 col-lg-4 col-md-6">
            <div class="kpi-card">
                <div class="kpi-icon kpi-icon-blue"><i class="fas fa-gas-pump"></i></div>
                <p class="kpi-label">Produits</p>
                <h3>{{ $nombreProduits }}</h3>
                <small class="text-muted">Total enregistrés</small>
            </div>
        </div>
        <div class="col-xl-3 col-lg-4 col-md-6">
            <div class="kpi-card">
                <div class="kpi-icon kpi-icon-green"><i class="fas fa-coins"></i></div>
                <p class="kpi-label">Valeur du stock</p>
                <h3>{{ number_format($valeurStock, 0, ',', ' ') }} <span class="kpi-unit">FCFA</span></h3>
                <small class="text-success">Au prix de vente</small>
            </div>
        </div>
        <div class="col-xl-3 col-lg-4 col-md-6">
            <div class="kpi-card">
                <div class="kpi-icon kpi-icon-orange"><i class="fas fa-exclamation-triangle"></i></div>
                <p class="kpi-label">Stock faible</p>
                <h3>{{ $stockFaible }}</h3>
                <small class="text-muted">Moins de 500 unités</small>
            </div>
        </div>
        <div class="col-xl-3 col-lg-4 col-md-6">
            <div class="kpi-card">
                <div class="kpi-icon kpi-icon-red"><i class="fas fa-ban"></i></div>
                <p class="kpi-label">En rupture</p>
                <h3>{{ $enRupture }}</h3>
                <small class="text-danger">Stock épuisé</small>
            </div>
        </div>
    </div>

    {{-- Liste des produits --}}
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="card-title"><i class="fas fa-list mr-1"></i> Détail des produits</h3>
            <span class="badge badge-primary">{{ $nombreProduits }} produit(s)</span>
        </div>
        <div class="card-body table-responsive p-0">
            <table class="table table-striped table-hover mb-0">
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Type</th>
                        <th class="text-right">Prix Vente</th>
                        <th class="text-right">Stock</th>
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
                            <td class="text-right"><strong>{{ number_format($produit->prix_vente, 2, ',', ' ') }} FCFA</strong></td>
                            <td class="text-right">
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
                                <div class="d-flex flex-nowrap justify-content-end" style="gap: 0.25rem;">
                                    <a href="{{ route('produits.edit', $produit) }}" class="btn btn-sm btn-info">
                                        <i class="fas fa-edit"></i> Modifier
                                    </a>
                                    <form action="{{ route('produits.destroy', $produit) }}" method="POST" class="d-inline delete-form">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" class="btn btn-sm btn-danger btn-delete" data-message="Supprimer le produit {{ $produit->nom }} ?">
                                            <i class="fas fa-trash"></i> Supprimer
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                                Aucun produit trouvé.
                            </td>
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
