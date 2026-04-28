@extends('adminlte::page')

@section('title', 'Citernes')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1>Gestion des Citernes</h1>
        <a href="{{ route('citernes.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Ajouter une Citerne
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
            <form action="{{ route('citernes.index') }}" method="GET" class="form-inline">
                <div class="input-group mr-2">
                    <input type="text" name="search" class="form-control" placeholder="Rechercher par produit ou type..."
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
                        <th>Produit</th>
                        <th>Type</th>
                        <th>Capacité max</th>
                        <th>Stock actuel</th>
                        <th>Disponible</th>
                        <th>Dernière mise à jour</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($citernes as $citerne)
                        <tr>
                            <td>
                                <i class="fas fa-gas-pump text-primary mr-1"></i>
                                {{ $citerne->produit->nom }}
                            </td>
                            <td><span class="badge badge-info">{{ $citerne->produit->type }}</span></td>
                            <td>{{ number_format($citerne->capacite_max, 2, ',', ' ') }} L</td>
                            <td>{{ number_format($citerne->stock_actuel, 2, ',', ' ') }} L</td>
                            <td>
                                <span class="badge badge-{{ $citerne->disponible <= 0 ? 'danger' : ($citerne->disponible < 100 ? 'warning' : 'success') }}">
                                    {{ number_format($citerne->disponible, 2, ',', ' ') }} L
                                </span>
                            </td>
                            <td>{{ $citerne->updated_at->format('d/m/Y H:i') }}</td>
                            <td class="text-right">
                                <a href="{{ route('citernes.show', $citerne) }}" class="btn btn-sm btn-secondary">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('citernes.edit', $citerne) }}" class="btn btn-sm btn-info">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('citernes.destroy', $citerne) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Supprimer cette citerne ?')">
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
                            <td colspan="7" class="text-center text-muted py-4">Aucune citerne trouvée.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($citernes->hasPages())
            <div class="card-footer">
                {{ $citernes->links() }}
            </div>
        @endif
    </div>
@stop
