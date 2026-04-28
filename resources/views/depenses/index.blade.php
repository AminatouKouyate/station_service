@extends('adminlte::page')

@section('title', 'Dépenses')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1>Historique des dépenses</h1>
        <a href="{{ route('depenses.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Ajouter une dépense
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
            <form action="{{ route('depenses.index') }}" method="GET" class="form-inline">
                <div class="input-group mr-2">
                    <input type="text" name="search" class="form-control" placeholder="Rechercher description ou montant..."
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
                        <th>Description</th>
                        <th class="text-right">Montant (FCFA)</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($depenses as $depense)
                        <tr>
                            <td>{{ $depense->date_depense?->format('d/m/Y') ?? $depense->created_at->format('d/m/Y') }}</td>
                            <td>{{ $depense->description ?? '—' }}</td>
                            <td class="text-right">{{ number_format($depense->montant, 2, ',', ' ') }}</td>
                            <td class="text-right">
                                <a href="{{ route('depenses.show', $depense) }}" class="btn btn-sm btn-secondary">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('depenses.edit', $depense) }}" class="btn btn-sm btn-info">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('depenses.destroy', $depense) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Supprimer cette dépense ?')">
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
                            <td colspan="4" class="text-center text-muted py-4">Aucune dépense trouvée.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($depenses->hasPages())
            <div class="card-footer">
                {{ $depenses->links() }}
            </div>
        @endif
    </div>
@stop
