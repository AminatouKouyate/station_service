@extends('adminlte::page')

@section('title', 'Pompes')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1>Gestion des Pompes</h1>
        <a href="{{ route('pompes.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Ajouter une Pompe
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
            <form action="{{ route('pompes.index') }}" method="GET" class="form-inline">
                <div class="input-group mr-2">
                    <input type="text" name="search" class="form-control" placeholder="Rechercher une pompe, citerne ou produit..."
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
                        <th>Nom</th>
                        <th>Citerne</th>
                        <th>Produit</th>
                        <th>Stock</th>
                        <th>État</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pompes as $pompe)
                        <tr>
                            <td>{{ $pompe->nom }}</td>
                            <td>{{ $pompe->citerne->id ?? '-' }}</td>
                            <td>{{ $pompe->citerne->produit->nom ?? '—' }}</td>
                            <td>{{ number_format($pompe->citerne->stock_actuel ?? 0, 2, ',', ' ') }} L</td>
                            <td>
                                <span class="badge badge-{{ $pompe->is_active ? 'success' : 'secondary' }}">
                                    {{ $pompe->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td class="text-right">
                                <a href="{{ route('pompes.show', $pompe) }}" class="btn btn-sm btn-secondary">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('pompes.edit', $pompe) }}" class="btn btn-sm btn-info">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('pompes.destroy', $pompe) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Supprimer cette pompe ?')">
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
                            <td colspan="6" class="text-center text-muted py-4">Aucune pompe trouvée.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($pompes->hasPages())
            <div class="card-footer">
                {{ $pompes->links() }}
            </div>
        @endif
    </div>
@stop
