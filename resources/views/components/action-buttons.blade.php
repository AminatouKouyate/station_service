@props(['showRoute', 'editRoute' => null, 'deleteRoute' => null, 'deleteConfirm' => 'Êtes-vous sûr de vouloir supprimer cet élément ?'])

<div class="d-flex flex-nowrap justify-content-end" style="gap: 0.25rem;">
    <a href="{{ $showRoute }}" class="btn btn-sm btn-secondary">
        <i class="fas fa-eye"></i> Voir
    </a>
    @if($editRoute)
        <a href="{{ $editRoute }}" class="btn btn-sm btn-info">
            <i class="fas fa-edit"></i> Modifier
        </a>
    @endif
    @if($deleteRoute)
        <form action="{{ $deleteRoute }}" method="POST" class="d-inline delete-form">
            @csrf
            @method('DELETE')
            <button type="button" class="btn btn-sm btn-danger btn-delete" data-message="{{ $deleteConfirm }}">
                <i class="fas fa-trash"></i> Supprimer
            </button>
        </form>
    @endif
</div>
