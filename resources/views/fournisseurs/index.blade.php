@extends('adminlte::page')

@section('title', 'Fournisseurs')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1>Gestion des Fournisseurs</h1>
        <a href="{{ route('fournisseurs.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Ajouter un Fournisseur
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
            <form action="{{ route('fournisseurs.index') }}" method="GET" class="form-inline">
                <div class="input-group mr-2">
                    <input type="text" name="search" class="form-control" placeholder="Rechercher un fournisseur..."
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
                        <th>Contact</th>
                        <th>Téléphone</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($fournisseurs as $fournisseur)
                        <tr>
                            <td>{{ $fournisseur->nom }}</td>
                            <td>{{ $fournisseur->contact ?? '—' }}</td>
                            <td>{{ $fournisseur->telephone ?? '—' }}</td>
                            <td class="text-right">
                                <a href="{{ route('fournisseurs.show', $fournisseur) }}" class="btn btn-sm btn-secondary">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('fournisseurs.edit', $fournisseur) }}" class="btn btn-sm btn-info">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('fournisseurs.destroy', $fournisseur) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Supprimer ce fournisseur ?')">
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
                            <td colspan="4" class="text-center text-muted py-4">Aucun fournisseur trouvé.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($fournisseurs->hasPages())
            <div class="card-footer">
                {{ $fournisseurs->links() }}
            </div>
        @endif
    </div>
@stop
