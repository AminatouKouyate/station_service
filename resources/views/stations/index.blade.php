@extends('adminlte::page')

@section('title', 'Stations')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1>Gestion des Stations</h1>
        <a href="{{ route('stations.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Ajouter une Station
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
            <form action="{{ route('stations.index') }}" method="GET" class="form-inline">
                <div class="input-group mr-2">
                    <input type="text" name="search" class="form-control" placeholder="Rechercher une station..."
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
                        <th>Adresse</th>
                        <th>Téléphone</th>
                        <th>Citernes</th>
                        <th>Pompes</th>
                        <th>Statut</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($stations as $station)
                        <tr>
                            <td>{{ $station->nom }}</td>
                            <td>{{ $station->adresse ?? '—' }}</td>
                            <td>{{ $station->telephone ?? '—' }}</td>
                            <td>{{ $station->citernes_count }}</td>
                            <td>{{ $station->pompes_count }}</td>
                            <td>
                                <span class="badge badge-{{ $station->is_active ? 'success' : 'danger' }}">
                                    {{ $station->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td class="text-right">
                                <a href="{{ route('stations.show', $station) }}" class="btn btn-sm btn-secondary">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('stations.edit', $station) }}" class="btn btn-sm btn-info">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('stations.destroy', $station) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Supprimer cette station ?')">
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
                            <td colspan="7" class="text-center text-muted py-4">Aucune station trouvée.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($stations->hasPages())
            <div class="card-footer">
                {{ $stations->links() }}
            </div>
        @endif
    </div>
@stop
