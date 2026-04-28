@extends('adminlte::page')

@section('title', 'Utilisateurs')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1>Gestion des Utilisateurs</h1>
        <a href="{{ route('users.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Nouvel Utilisateur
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

    <div class="card" style="position: relative; overflow: hidden;">
        <img src="{{ asset('Logo Principal.png') }}" alt=""
             style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); max-width: 350px; opacity: 0.06; pointer-events: none;">

        <div class="card-header" style="position: relative; z-index: 1;">
            <form action="{{ route('users.index') }}" method="GET" class="form-inline">
                <div class="input-group mr-2">
                    <input type="text" name="search" class="form-control" placeholder="Rechercher par nom ou email..."
                           value="{{ $filters['search'] ?? '' }}">
                </div>
                <div class="input-group mr-2">
                    <select name="role" class="form-control">
                        <option value="">Tous les rôles</option>
                        @foreach($roles as $role)
                            <option value="{{ $role }}" {{ ($filters['role'] ?? '') === $role ? 'selected' : '' }}>
                                {{ ['admin' => 'Admin', 'gerant' => 'Gérant', 'caissier' => 'Caissier', 'pompiste' => 'Pompiste'][$role] ?? $role }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="btn btn-default">
                    <i class="fas fa-search"></i> Filtrer
                </button>
            </form>
        </div>

        <div class="card-body p-0" style="position: relative; z-index: 1;">
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Email</th>
                        <th>Rôle</th>
                        <th>Statut</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                        <tr>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>
                                @php
                                    $badgeColors = ['admin' => 'purple', 'gerant' => 'warning', 'caissier' => 'info', 'pompiste' => 'success'];
                                    $roleLabels = ['admin' => 'Admin', 'gerant' => 'Gérant', 'caissier' => 'Caissier', 'pompiste' => 'Pompiste'];
                                @endphp
                                <span class="badge badge-{{ $badgeColors[$user->role] ?? 'secondary' }}">
                                    {{ $roleLabels[$user->role] ?? $user->role }}
                                </span>
                            </td>
                            <td>
                                @if($user->is_active)
                                    <span class="badge badge-success">Actif</span>
                                @else
                                    <span class="badge badge-danger">Bloqué</span>
                                @endif
                            </td>
                            <td class="text-right">
                                <a href="{{ route('users.edit', $user) }}" class="btn btn-sm btn-info">
                                    <i class="fas fa-edit"></i> Modifier
                                </a>
                                <form action="{{ route('users.toggle-active', $user) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('{{ $user->is_active ? 'Bloquer' : 'Activer' }} {{ $user->name }} ?')">
                                    @csrf
                                    @method('PATCH')
                                    @if($user->is_active)
                                        <button type="submit" class="btn btn-sm btn-danger">
                                            <i class="fas fa-ban"></i> Bloquer
                                        </button>
                                    @else
                                        <button type="submit" class="btn btn-sm btn-success">
                                            <i class="fas fa-check"></i> Activer
                                        </button>
                                    @endif
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">Aucun utilisateur trouvé.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($users->hasPages())
            <div class="card-footer">
                {{ $users->links() }}
            </div>
        @endif
    </div>
@stop
