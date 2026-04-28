@extends('adminlte::page')

@section('title', 'Documents Commerciaux')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1>Documents Commerciaux</h1>
        <div class="dropdown" style="position:relative;display:inline-block;">
            <button class="btn btn-primary" type="button" id="btn-nouveau-doc">
                <i class="fas fa-plus"></i> Nouveau Document <i class="fas fa-caret-down"></i>
            </button>
            <div id="menu-nouveau-doc" style="display:none;position:absolute;right:0;top:100%;background:#fff;border:1px solid #ccc;border-radius:4px;box-shadow:0 2px 8px rgba(0,0,0,0.15);z-index:9999;min-width:200px;">
                @foreach(\App\Models\Document::typeLabels() as $key => $label)
                    <a href="{{ route('documents.create', ['type' => $key]) }}" style="display:block;padding:8px 16px;color:#333;text-decoration:none;">{{ $label }}</a>
                @endforeach
            </div>
        </div>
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
            <form action="{{ route('documents.index') }}" method="GET" class="form-inline">
                <div class="input-group mr-2">
                    <input type="text" name="search" class="form-control" placeholder="Rechercher..."
                           value="{{ request('search') }}">
                </div>
                <select name="type" class="form-control mr-2">
                    <option value="">Tous les types</option>
                    @foreach(\App\Models\Document::typeLabels() as $key => $label)
                        <option value="{{ $key }}" {{ request('type') == $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-default">
                    <i class="fas fa-search"></i> Filtrer
                </button>
            </form>
        </div>
        <div class="card-body p-0">
            <table class="table table-striped table-hover mb-0">
                <thead>
                    <tr>
                        <th>Numéro</th>
                        <th>Type</th>
                        <th>Client / Fournisseur</th>
                        <th>Date</th>
                        <th>Montant</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($documents as $document)
                        <tr>
                            <td>{{ $document->numero }}</td>
                            <td><span class="badge badge-info">{{ $document->type_label }}</span></td>
                            <td>{{ $document->client->nom ?? $document->fournisseur->nom ?? '—' }}</td>
                            <td>{{ $document->date_document->format('d/m/Y') }}</td>
                            <td>{{ number_format($document->montant_total, 0, ',', ' ') }} FCFA</td>
                            <td class="text-right">
                                <a href="{{ route('documents.show', $document) }}" class="btn btn-sm btn-secondary">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <form action="{{ route('documents.destroy', $document) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Supprimer ce document ?')">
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
                            <td colspan="6" class="text-center text-muted py-4">Aucun document trouvé.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($documents->hasPages())
            <div class="card-footer">
                {{ $documents->links() }}
            </div>
        @endif
    </div>
@stop

@section('js')
<script>
    document.getElementById('btn-nouveau-doc').addEventListener('click', function(e) {
        e.stopPropagation();
        var menu = document.getElementById('menu-nouveau-doc');
        menu.style.display = menu.style.display === 'none' ? 'block' : 'none';
    });
    document.addEventListener('click', function() {
        document.getElementById('menu-nouveau-doc').style.display = 'none';
    });
</script>
@stop
