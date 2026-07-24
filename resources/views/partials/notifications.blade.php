@if(auth()->user()->isAdmin() || auth()->user()->isComptable())
    @php
        $unreadNotifications = auth()->user()->unreadNotifications()->latest()->take(10)->get();
        $unreadCount = auth()->user()->unreadNotifications()->count();
    @endphp
    <li class="nav-item dropdown">
        <a class="nav-link" data-toggle="dropdown" href="#">
            <i class="far fa-bell"></i>
            @if($unreadCount > 0)
                <span class="badge badge-warning navbar-badge">{{ $unreadCount > 99 ? '99+' : $unreadCount }}</span>
            @endif
        </a>
        <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right" style="max-height: 400px; overflow-y: auto;">
            <span class="dropdown-item dropdown-header">{{ $unreadCount }} Notification{{ $unreadCount > 1 ? 's' : '' }}</span>
            @forelse($unreadNotifications as $notification)
                <div class="dropdown-divider"></div>
                <a href="{{ $notification->data['action_url'] ?? '#' }}" class="dropdown-item" onclick="markAsRead('{{ $notification->id }}')">
                    @switch($notification->data['action_type'] ?? '')
                        @case('vente')
                            <i class="fas fa-shopping-cart mr-2 text-success"></i>
                            @break
                        @case('approvisionnement')
                            <i class="fas fa-truck mr-2 text-info"></i>
                            @break
                        @case('depense')
                            <i class="fas fa-money-bill mr-2 text-danger"></i>
                            @break
                        @case('document')
                            <i class="fas fa-file-alt mr-2 text-primary"></i>
                            @break
                        @default
                            <i class="fas fa-info-circle mr-2 text-secondary"></i>
                    @endswitch
                    {{ $notification->data['message'] ?? '' }}
                    <span class="float-right text-muted text-sm">{{ $notification->created_at->diffForHumans() }}</span>
                </a>
            @empty
                <div class="dropdown-divider"></div>
                <span class="dropdown-item text-muted text-center">Aucune notification</span>
            @endforelse
            @if($unreadCount > 0)
                <div class="dropdown-divider"></div>
                <a href="#" class="dropdown-item dropdown-footer" onclick="event.preventDefault(); document.getElementById('mark-all-read-form').submit();">
                    Tout marquer comme lu
                </a>
                <form id="mark-all-read-form" action="{{ route('notifications.markAllRead') }}" method="POST" style="display:none;">@csrf</form>
            @endif
        </div>
    </li>
@endif
