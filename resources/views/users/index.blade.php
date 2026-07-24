@extends('adminlte::page')

@section('title', 'Utilisateurs')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1><i class="fas fa-users-cog mr-2"></i> Gestion des Utilisateurs</h1>
        <a href="{{ route('users.create') }}" class="btn btn-warning">
            <i class="fas fa-plus mr-1"></i> Nouvel Utilisateur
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
            <form action="{{ route('users.index') }}" method="GET" class="form-inline flex-wrap" style="gap:0.5rem;">
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Rechercher par nom ou email..."
                       value="{{ $filters['search'] ?? '' }}">
                <select name="role" class="form-control form-control-sm">
                    <option value="">Tous les rôles</option>
                    @foreach($roles as $role)
                        <option value="{{ $role }}" {{ ($filters['role'] ?? '') === $role ? 'selected' : '' }}>
                            {{ ['admin' => 'Admin', 'gerant' => 'Gérant', 'pompiste' => 'Pompiste', 'comptable' => 'Comptable'][$role] ?? $role }}
                        </option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-primary btn-sm">
                    <i class="fas fa-filter mr-1"></i> Filtrer
                </button>
                <a href="{{ route('users.index') }}" class="btn btn-link btn-sm">Réinitialiser</a>
            </form>
        </div>
    </div>

    {{-- KPIs --}}
    <div class="row">
        <div class="col-xl-3 col-lg-4 col-md-6">
            <div class="kpi-card">
                <div class="kpi-icon kpi-icon-blue"><i class="fas fa-users"></i></div>
                <p class="kpi-label">Utilisateurs</p>
                <h3>{{ $nombreUsers }}</h3>
                <small class="text-muted">Total enregistrés</small>
            </div>
        </div>
        <div class="col-xl-3 col-lg-4 col-md-6">
            <div class="kpi-card">
                <div class="kpi-icon kpi-icon-green"><i class="fas fa-user-check"></i></div>
                <p class="kpi-label">Actifs</p>
                <h3>{{ $nombreActifs }}</h3>
                <small class="text-success">Comptes actifs</small>
            </div>
        </div>
        <div class="col-xl-3 col-lg-4 col-md-6">
            <div class="kpi-card">
                <div class="kpi-icon kpi-icon-red"><i class="fas fa-user-slash"></i></div>
                <p class="kpi-label">Bloqués</p>
                <h3>{{ $nombreBloques }}</h3>
                <small class="text-danger">Comptes bloqués</small>
            </div>
        </div>
        <div class="col-xl-3 col-lg-4 col-md-6">
            <div class="kpi-card">
                <div class="kpi-icon kpi-icon-purple"><i class="fas fa-user-shield"></i></div>
                <p class="kpi-label">Admins</p>
                <h3>{{ $nombreAdmins }}</h3>
                <small class="text-muted">Administrateurs</small>
            </div>
        </div>
    </div>

    {{-- Liste des utilisateurs --}}
    <div class="card" style="position: relative; overflow: hidden;">
        <img src="{{ asset('Logo Principal.png') }}" alt=""
             style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); max-width: 350px; opacity: 0.06; pointer-events: none;">

        <div class="card-header d-flex justify-content-between align-items-center" style="position: relative; z-index: 1;">
            <h3 class="card-title"><i class="fas fa-list mr-1"></i> Détail des utilisateurs</h3>
            <span class="badge badge-primary">{{ $nombreUsers }} utilisateur(s)</span>
        </div>

        <div class="card-body table-responsive p-0" style="position: relative; z-index: 1;">
            <table class="table table-striped table-hover mb-0">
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
                                    $badgeColors = ['admin' => 'purple', 'gerant' => 'warning', 'pompiste' => 'success', 'comptable' => 'info'];
                                    $roleLabels = ['admin' => 'Admin', 'gerant' => 'Gérant', 'pompiste' => 'Pompiste', 'comptable' => 'Comptable'];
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
                                <div class="d-flex flex-nowrap justify-content-end" style="gap: 0.25rem;">
                                    <a href="{{ route('users.edit', $user) }}" class="btn btn-sm btn-info">
                                        <i class="fas fa-edit"></i> Modifier
                                    </a>
                                    @if($user->is_active)
                                        <button type="button" class="btn btn-sm btn-danger" data-toggle="modal"
                                                data-target="#blockModal{{ $user->id }}">
                                            <i class="fas fa-ban"></i> Bloquer
                                        </button>
                                    @else
                                        <button type="button" class="btn btn-sm btn-success" data-toggle="modal"
                                                data-target="#activateModal{{ $user->id }}">
                                            <i class="fas fa-check"></i> Activer
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                                Aucun utilisateur trouvé.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($users->hasPages())
            <div class="card-footer" style="position: relative; z-index: 1;">
                {{ $users->links() }}
            </div>
        @endif
    </div>

    <!-- Modals en dehors de la table -->
    @foreach($users as $user)
        <!-- Modal Bloquer pour {{ $user->name }} -->
        <div class="modal fade" id="blockModal{{ $user->id }}" tabindex="-1" role="dialog" aria-labelledby="blockModalLabel{{ $user->id }}" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header bg-danger text-white">
                        <h5 class="modal-title" id="blockModalLabel{{ $user->id }}">Bloquer l'utilisateur</h5>
                        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <p><strong>{{ $user->name }}</strong> sera bloqué et ne pourra plus accéder au système.</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Annuler</button>
                        <form action="{{ route('users.toggle-active', $user) }}" method="POST" style="display: inline;">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-danger">Bloquer</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal Activer pour {{ $user->name }} -->
        <div class="modal fade" id="activateModal{{ $user->id }}" tabindex="-1" role="dialog" aria-labelledby="activateModalLabel{{ $user->id }}" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header bg-success text-white">
                        <h5 class="modal-title" id="activateModalLabel{{ $user->id }}">Activer l'utilisateur</h5>
                        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <p><strong>{{ $user->name }}</strong> aura accès au système.</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Annuler</button>
                        <form action="{{ route('users.toggle-active', $user) }}" method="POST" style="display: inline;">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-success">Activer</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
@stop
