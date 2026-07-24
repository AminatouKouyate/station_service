@php( $logout_url = View::getSection('logout_url') ?? config('adminlte.logout_url', 'logout') )

@if (config('adminlte.use_route_url', false))
    @php( $logout_url = $logout_url ? route($logout_url) : '' )
@else
    @php( $logout_url = $logout_url ? url($logout_url) : '' )
@endif

<li class="nav-item dropdown user-menu">

    {{-- Toggler --}}
    <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown">
        <div class="d-inline-flex align-items-center">
            <div class="d-flex align-items-center justify-content-center rounded-circle text-white"
                 style="width: 30px; height: 30px; font-size: 13px; font-weight: 700; background: #343a40;">
                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
            </div>
            <span class="d-none d-md-inline ml-2" style="color: #343a40; font-weight: 600;">{{ Auth::user()->name }}</span>
        </div>
    </a>

    {{-- Dropdown --}}
    <ul class="dropdown-menu dropdown-menu-right p-0 border-0"
        style="min-width: 280px; border-radius: 12px; overflow: hidden; box-shadow: 0 8px 32px rgba(0,0,0,0.15); background: rgba(255,255,255,0.85); backdrop-filter: blur(12px); border: 1px solid rgba(255,255,255,0.4);">

        {{-- Header --}}
        <li class="px-4 py-3" style="background: linear-gradient(135deg, #343a40 0%, #495057 100%);">
            <div class="d-flex align-items-center">
                <div class="d-flex align-items-center justify-content-center rounded-circle"
                     style="width: 46px; height: 46px; font-size: 19px; font-weight: 700; flex-shrink: 0; background: rgba(255,255,255,0.15); color: #fff; border: 2px solid rgba(255,255,255,0.25);">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>
                <div class="ml-3" style="line-height: 1.3;">
                    <div class="text-white font-weight-bold" style="font-size: 15px;">{{ Auth::user()->name }}</div>
                    <div style="font-size: 12px; color: rgba(255,255,255,0.7);">{{ Auth::user()->email }}</div>
                </div>
            </div>
        </li>

        {{-- Info --}}
        <li class="px-4 py-2" style="background: rgba(0,0,0,0.02); border-bottom: 1px solid rgba(0,0,0,0.06);">
            <div class="d-flex align-items-center justify-content-between">
                <span style="font-size: 12px; color: #6c757d; font-weight: 600;">
                    <i class="fas fa-user-shield mr-1" style="color: #495057;"></i>
                    {{ ucfirst(Auth::user()->role) }}
                </span>
                @if(Auth::user()->station)
                    <span style="font-size: 12px; color: #6c757d; font-weight: 600;">
                        <i class="fas fa-gas-pump mr-1" style="color: #fd7e14;"></i>
                        {{ Auth::user()->station->nom }}
                    </span>
                @endif
            </div>
        </li>

        {{-- Déconnexion --}}
        <li class="p-2">
            <a class="dropdown-item d-flex align-items-center rounded py-2 px-3"
               href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
               style="color: #dc3545; font-weight: 600; font-size: 14px; transition: background 0.2s; border-radius: 8px !important;">
                <i class="fas fa-sign-out-alt mr-3" style="font-size: 15px;"></i>
                Déconnexion
            </a>
            <form id="logout-form" action="{{ $logout_url }}" method="POST" style="display: none;">
                @if(config('adminlte.logout_method'))
                    {{ method_field(config('adminlte.logout_method')) }}
                @endif
                {{ csrf_field() }}
            </form>
        </li>

    </ul>

</li>
