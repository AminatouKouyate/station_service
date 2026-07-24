@extends('adminlte::page')

@section('title', 'Voyages Citerne')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1><i class="fas fa-route mr-2"></i> Tableau de bord — Voyages Citerne</h1>
        <div>
            <a href="{{ route('voyages.create') }}" class="btn btn-warning">
                <i class="fas fa-plus mr-1"></i> Ajouter un voyage
            </a>
            <a href="{{ route('voyages.depenses.select') }}" class="btn btn-danger">
                <i class="fas fa-money-bill-wave mr-1"></i> Ajouter une dépense
            </a>
        </div>
    </div>
@stop

@section('content')
    {{-- Filtres --}}
    <div class="card card-outline card-primary mb-3">
        <div class="card-body py-2">
            <form action="{{ route('voyages.index') }}" method="GET" class="form-inline flex-wrap" style="gap:0.5rem;">
                <div class="form-group">
                    <label class="mr-2">Du</label>
                    <input type="date" name="start_date" class="form-control form-control-sm" value="{{ $startDate }}">
                </div>
                <div class="form-group">
                    <label class="mr-2 ml-2">Au</label>
                    <input type="date" name="end_date" class="form-control form-control-sm" value="{{ $endDate }}">
                </div>
                <div class="form-group">
                    <label class="mr-2 ml-2">Citerne</label>
                    <select name="citerne_id" class="form-control form-control-sm">
                        <option value="">— Toutes —</option>
                        @foreach($citernes as $cit)
                            <option value="{{ $cit->id }}" {{ $citerneId == $cit->id ? 'selected' : '' }}>
                                {{ $cit->libelle }} — {{ $cit->produit_actuel_label }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="btn btn-primary btn-sm ml-2">
                    <i class="fas fa-filter mr-1"></i> Filtrer
                </button>
                <a href="{{ route('voyages.index') }}" class="btn btn-link btn-sm">Réinitialiser</a>
            </form>
        </div>
    </div>

    {{-- KPIs --}}
    <div class="row">
        <div class="col-xl-3 col-lg-4 col-md-6">
            <div class="kpi-card">
                <div class="kpi-icon kpi-icon-blue"><i class="fas fa-route"></i></div>
                <p class="kpi-label">Voyages</p>
                <h3>{{ $nombreVoyages }}</h3>
                <small class="text-muted">Total sur la période</small>
            </div>
        </div>
        <div class="col-xl-3 col-lg-4 col-md-6">
            <div class="kpi-card">
                <div class="kpi-icon kpi-icon-green"><i class="fas fa-cash-register"></i></div>
                <p class="kpi-label">Recettes</p>
                <h3>{{ number_format($recettesTotales, 0, ',', ' ') }} <span class="kpi-unit">FCFA</span></h3>
                <small class="text-success">Total des ventes citerne</small>
            </div>
        </div>
        <div class="col-xl-3 col-lg-4 col-md-6">
            <div class="kpi-card">
                <div class="kpi-icon kpi-icon-red"><i class="fas fa-money-bill-wave"></i></div>
                <p class="kpi-label">Dépenses</p>
                <h3>{{ number_format($depensesTotales, 0, ',', ' ') }} <span class="kpi-unit">FCFA</span></h3>
                <small class="text-danger">Total des frais</small>
            </div>
        </div>
        <div class="col-xl-3 col-lg-4 col-md-6">
            <div class="kpi-card">
                <div class="kpi-icon kpi-icon-teal"><i class="fas fa-coins"></i></div>
                <p class="kpi-label">Bénéfice net</p>
                <h3 class="{{ $beneficeNet >= 0 ? 'text-success' : 'text-danger' }}">{{ number_format($beneficeNet, 0, ',', ' ') }} <span class="kpi-unit">FCFA</span></h3>
                <small class="text-muted">Recettes − Dépenses</small>
            </div>
        </div>
    </div>

    {{-- Liste des voyages --}}
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="card-title"><i class="fas fa-list mr-1"></i> Détail des voyages</h3>
            <span class="badge badge-primary">{{ $nombreVoyages }} voyage(s)</span>
        </div>
        <div class="card-body table-responsive p-0">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Départ</th>
                        <th>Arrivée</th>
                        <th>Citerne</th>
                        <th class="text-right">Capacité</th>
                        <th class="text-right">Prix/L voyage</th>
                        <th class="text-right">Recette</th>
                        <th class="text-right">Dépenses</th>
                        <th class="text-right">Bénéf. net</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($voyages as $v)
                        <tr>
                            <td>{{ ($v->date_depart ?? $v->date_vente)?->format('d/m/Y') ?? '—' }}</td>
                            <td>
                                @if($v->date_arrivee)
                                    {{ $v->date_arrivee->format('d/m/Y') }}
                                @else
                                    <span class="badge badge-warning">En voyage</span>
                                @endif
                            </td>
                            <td>{{ $v->citerne?->libelle ?? '—' }}</td>
                            <td class="text-right">{{ number_format($v->quantite, 0, ',', ' ') }} L</td>
                            <td class="text-right">{{ number_format($v->prix_unitaire, 0, ',', ' ') }}</td>
                            <td class="text-right font-weight-bold text-success">{{ number_format($v->prix_total, 0, ',', ' ') }}</td>
                            <td class="text-right text-danger">{{ number_format($v->total_depenses, 0, ',', ' ') }}</td>
                            <td class="text-right font-weight-bold {{ $v->benefice_net >= 0 ? 'text-success' : 'text-danger' }}">
                                {{ number_format($v->benefice_net, 0, ',', ' ') }}
                            </td>
                            <td class="text-right text-nowrap">
                                <a href="{{ route('voyages.show', $v) }}" class="btn btn-xs btn-info" title="Détail">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('ventes.facture', $v) }}" class="btn btn-xs btn-success" title="Facture" target="_blank">
                                    <i class="fas fa-file-invoice"></i>
                                </a>
                                <a href="{{ route('voyages.depenses.create', $v) }}" class="btn btn-xs btn-warning" title="Ajouter dépense">
                                    <i class="fas fa-plus"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted py-4">
                                <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                                Aucun voyage trouvé pour cette période.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@stop
