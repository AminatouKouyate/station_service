@extends('adminlte::page')

@section('title', 'Citernes')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1><i class="fas fa-gas-pump mr-2"></i> Gestion des Citernes</h1>
        <a href="{{ route('citernes.create') }}" class="btn btn-warning">
            <i class="fas fa-plus mr-1"></i> Ajouter une citerne
        </a>
    </div>
@stop

@section('content')
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <button type="button" class="close" data-dismiss="alert">&times;</button>{{ session('success') }}
        </div>
    @endif

    {{-- Filtres --}}
    <div class="card card-outline card-primary mb-3">
        <div class="card-body py-2">
            <form action="{{ route('citernes.index') }}" method="GET" class="form-inline flex-wrap" style="gap:0.5rem;">
                <input type="text" name="search" class="form-control form-control-sm mr-2" placeholder="Nom, plaque, produit..." value="{{ request('search') }}">
                <div class="custom-control custom-checkbox mr-2">
                    <input type="checkbox" class="custom-control-input" id="disponible" name="disponible" value="1" {{ request('disponible') ? 'checked' : '' }}>
                    <label class="custom-control-label" for="disponible">Disponibles uniquement</label>
                </div>
                <button type="submit" class="btn btn-primary btn-sm">
                    <i class="fas fa-filter mr-1"></i> Filtrer
                </button>
                <a href="{{ route('citernes.index') }}" class="btn btn-link btn-sm">Réinitialiser</a>
            </form>
        </div>
    </div>

    {{-- KPIs --}}
    <div class="row">
        <div class="col-xl-3 col-lg-4 col-md-6">
            <div class="kpi-card">
                <div class="kpi-icon kpi-icon-blue"><i class="fas fa-gas-pump"></i></div>
                <p class="kpi-label">Citernes</p>
                <h3>{{ $nombreCiternes }}</h3>
                <small class="text-muted">Total enregistrées</small>
            </div>
        </div>
        <div class="col-xl-3 col-lg-4 col-md-6">
            <div class="kpi-card">
                <div class="kpi-icon kpi-icon-teal"><i class="fas fa-database"></i></div>
                <p class="kpi-label">Capacité totale</p>
                <h3>{{ number_format($capaciteTotale, 0, ',', ' ') }} <span class="kpi-unit">L</span></h3>
                <small class="text-muted">Toutes citernes</small>
            </div>
        </div>
        <div class="col-xl-3 col-lg-4 col-md-6">
            <div class="kpi-card">
                <div class="kpi-icon kpi-icon-green"><i class="fas fa-oil-can"></i></div>
                <p class="kpi-label">Stock total</p>
                <h3>{{ number_format($stockTotal, 0, ',', ' ') }} <span class="kpi-unit">L</span></h3>
                <small class="text-success">Remplissage {{ $tauxRemplissage }}%</small>
            </div>
        </div>
        @if(auth()->user() && auth()->user()->isAdmin())
            <div class="col-xl-3 col-lg-4 col-md-6">
                <div class="kpi-card">
                    <div class="kpi-icon kpi-icon-orange"><i class="fas fa-coins"></i></div>
                    <p class="kpi-label">Valeur du stock</p>
                    <h3>{{ number_format($valeurStock, 0, ',', ' ') }} <span class="kpi-unit">FCFA</span></h3>
                    <small class="text-muted">Au prix d'achat</small>
                </div>
            </div>
        @else
            <div class="col-xl-3 col-lg-4 col-md-6">
                <div class="kpi-card">
                    <div class="kpi-icon kpi-icon-purple"><i class="fas fa-percent"></i></div>
                    <p class="kpi-label">Remplissage moyen</p>
                    <h3>{{ $tauxRemplissage }} <span class="kpi-unit">%</span></h3>
                    <small class="text-muted">Stock / capacité</small>
                </div>
            </div>
        @endif
    </div>

    {{-- Liste des citernes --}}
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="card-title"><i class="fas fa-list mr-1"></i> Détail des citernes</h3>
            <span class="badge badge-primary">{{ $nombreCiternes }} citerne(s)</span>
        </div>
        <div class="card-body table-responsive p-0">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Nom / Plaques</th>
                        <th>Produit actuel</th>
                        <th class="text-right">Capacité (L)</th>
                        <th class="text-right">Stock (L)</th>
                        <th>Remplissage</th>
                        @if(auth()->user() && auth()->user()->isAdmin())
                            <th class="text-right">Prix unitaire (FCFA)</th>
                            <th class="text-right">Valeur stock (FCFA)</th>
                        @endif
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($citernes as $cit)
                        @php $pct = $cit->capacite_max > 0 ? round($cit->stock_actuel / $cit->capacite_max * 100) : 0; @endphp
                        <tr>
                            <td>{{ $cit->libelle }}</td>
                            <td>{{ $cit->produit_actuel_label }}</td>
                            <td class="text-right">{{ number_format($cit->capacite_max, 0, ',', ' ') }}</td>
                            <td class="text-right">{{ number_format($cit->stock_actuel, 0, ',', ' ') }}</td>
                            <td style="min-width:120px">
                                <div class="progress progress-sm">
                                    <div class="progress-bar {{ $pct > 50 ? 'bg-success' : ($pct > 20 ? 'bg-warning' : 'bg-danger') }}" style="width:{{ $pct }}%"></div>
                                </div>
                                <small>{{ $pct }}%</small>
                            </td>
                            @if(auth()->user() && auth()->user()->isAdmin())
                                <td class="text-right">{{ $cit->prix_achat_unitaire ? number_format($cit->prix_achat_unitaire, 0, ',', ' ') : '—' }}</td>
                                <td class="text-right font-weight-bold">{{ $cit->prix_achat_unitaire ? number_format($cit->stock_actuel * $cit->prix_achat_unitaire, 0, ',', ' ') : '—' }}</td>
                            @endif
                            <td class="text-right text-nowrap">
                                <a href="{{ route('citernes.show', $cit) }}" class="btn btn-xs btn-info" title="Détail">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('citernes.approvisionner', $cit) }}" class="btn btn-xs btn-success" title="Approvisionner">
                                    <i class="fas fa-truck-loading"></i>
                                </a>
                                <a href="{{ route('citernes.edit', $cit) }}" class="btn btn-xs btn-warning" title="Modifier">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('citernes.destroy', $cit) }}" method="POST" class="d-inline">
                                    @csrf @method('DELETE')
                                    <button type="button" class="btn btn-xs btn-danger btn-delete" data-message="Supprimer ?" title="Supprimer">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ (auth()->user() && auth()->user()->isAdmin()) ? 8 : 6 }}" class="text-center text-muted py-4">
                                <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                                Aucune citerne trouvée.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($citernes->hasPages())
            <div class="card-footer">{{ $citernes->links() }}</div>
        @endif
    </div>
@stop
