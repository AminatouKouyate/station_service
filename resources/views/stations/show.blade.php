@extends('adminlte::page')

@section('title', 'Tableau de bord - ' . $station->nom)

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1>
            {{ $station->nom }}
            <span class="badge badge-{{ $station->is_active ? 'success' : 'danger' }}">
                {{ $station->is_active ? 'Active' : 'Inactive' }}
            </span>
        </h1>
        <div>
            <a href="{{ route('stations.index') }}" class="btn btn-default">
                <i class="fas fa-arrow-left"></i> Retour
            </a>
            <a href="{{ route('stations.edit', $station) }}" class="btn btn-info">
                <i class="fas fa-edit"></i> Modifier
            </a>
        </div>
    </div>
@stop

@section('content')
    {{-- Info Boxes --}}
    <div class="row">
        <div class="col-lg-3 col-6">
            <div class="small-box bg-success">
                <div class="inner">
                    <h3>{{ number_format($totalVentes, 0, ',', ' ') }}</h3>
                    <p>Total Ventes (FCFA)</p>
                </div>
                <div class="icon">
                    <i class="fas fa-cash-register"></i>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box bg-danger">
                <div class="inner">
                    <h3>{{ number_format($totalDepenses, 0, ',', ' ') }}</h3>
                    <p>Total Dépenses (FCFA)</p>
                </div>
                <div class="icon">
                    <i class="fas fa-money-bill-wave"></i>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box bg-warning">
                <div class="inner">
                    <h3>{{ number_format($totalAppros, 0, ',', ' ') }}</h3>
                    <p>Total Appros (FCFA)</p>
                </div>
                <div class="icon">
                    <i class="fas fa-truck"></i>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box {{ $benefice >= 0 ? 'bg-info' : 'bg-danger' }}">
                <div class="inner">
                    <h3>{{ number_format($benefice, 0, ',', ' ') }}</h3>
                    <p>Bénéfice (FCFA)</p>
                </div>
                <div class="icon">
                    <i class="fas fa-chart-line"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- Station Info --}}
    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-info-circle mr-1"></i> Informations de la station</h3>
                </div>
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-sm-4">Nom</dt>
                        <dd class="col-sm-8">{{ $station->nom }}</dd>

                        <dt class="col-sm-4">Adresse</dt>
                        <dd class="col-sm-8">{{ $station->adresse ?? '—' }}</dd>

                        <dt class="col-sm-4">Téléphone</dt>
                        <dd class="col-sm-8">{{ $station->telephone ?? '—' }}</dd>

                        <dt class="col-sm-4">Statut</dt>
                        <dd class="col-sm-8">
                            <span class="badge badge-{{ $station->is_active ? 'success' : 'danger' }}">
                                {{ $station->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </dd>

                        <dt class="col-sm-4">Créé le</dt>
                        <dd class="col-sm-8">{{ $station->created_at->format('d/m/Y H:i') }}</dd>
                    </dl>
                </div>
            </div>
        </div>

        {{-- Citernes --}}
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-database mr-1"></i> Citernes</h3>
                </div>
                <div class="card-body table-responsive p-0">
                    <table class="table table-striped table-sm">
                        <thead>
                            <tr>
                                <th>Nom</th>
                                <th>Produit</th>
                                <th>Capacité</th>
                                <th>Stock</th>
                                <th>Disponible</th>
                                <th>Remplissage</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($station->citernes as $citerne)
                                @php
                                    $fillPercent = $citerne->capacite > 0
                                        ? round(($citerne->stock_actuel / $citerne->capacite) * 100)
                                        : 0;
                                    $barColor = $fillPercent > 75 ? 'bg-success'
                                        : ($fillPercent > 40 ? 'bg-warning' : 'bg-danger');
                                @endphp
                                <tr>
                                    <td>{{ $citerne->nom }}</td>
                                    <td>{{ $citerne->produit->nom ?? '—' }}</td>
                                    <td>{{ number_format($citerne->capacite, 0, ',', ' ') }} L</td>
                                    <td>{{ number_format($citerne->stock_actuel, 0, ',', ' ') }} L</td>
                                    <td>{{ number_format($citerne->disponible, 0, ',', ' ') }} L</td>
                                    <td style="min-width: 100px;">
                                        <div class="progress progress-sm">
                                            <div class="progress-bar {{ $barColor }}"
                                                 style="width: {{ $fillPercent }}%"></div>
                                        </div>
                                        <small class="text-muted">{{ $fillPercent }}%</small>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted">Aucune citerne</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Pompes --}}
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-gas-pump mr-1"></i> Pompes</h3>
                </div>
                <div class="card-body table-responsive p-0">
                    <table class="table table-striped table-sm">
                        <thead>
                            <tr>
                                <th>Nom</th>
                                <th>Citerne</th>
                                <th>Produit</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($station->pompes as $pompe)
                                <tr>
                                    <td>{{ $pompe->nom }}</td>
                                    <td>{{ $pompe->citerne->nom ?? '—' }}</td>
                                    <td>{{ $pompe->citerne->produit->nom ?? '—' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted">Aucune pompe</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Personnel --}}
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-users mr-1"></i> Personnel affecté</h3>
                </div>
                <div class="card-body table-responsive p-0">
                    <table class="table table-striped table-sm">
                        <thead>
                            <tr>
                                <th>Nom</th>
                                <th>Email</th>
                                <th>Rôle</th>
                                <th>Statut</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($station->users as $user)
                                <tr>
                                    <td>{{ $user->name }}</td>
                                    <td>{{ $user->email }}</td>
                                    <td>
                                        <span class="badge badge-secondary">
                                            {{ ['admin' => 'Admin', 'gerant' => 'Gérant', 'caissier' => 'Caissier', 'pompiste' => 'Pompiste'][$user->role] ?? $user->role }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge badge-{{ $user->is_active ? 'success' : 'danger' }}">
                                            {{ $user->is_active ? 'Actif' : 'Inactif' }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted">Aucun personnel affecté</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Dernières Ventes --}}
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-shopping-cart mr-1"></i> Dernières Ventes</h3>
                </div>
                <div class="card-body table-responsive p-0">
                    <table class="table table-striped table-sm">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Pompe</th>
                                <th>Produit</th>
                                <th>Client</th>
                                <th>Quantité</th>
                                <th>Montant (FCFA)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($ventes as $vente)
                                <tr>
                                    <td>{{ $vente->date_vente->format('d/m/Y') }}</td>
                                    <td>{{ $vente->pompe->nom ?? '—' }}</td>
                                    <td>{{ $vente->produit->nom ?? '—' }}</td>
                                    <td>{{ $vente->client->nom ?? '—' }}</td>
                                    <td>{{ number_format($vente->quantite, 2, ',', ' ') }}</td>
                                    <td>{{ number_format($vente->prix_total, 0, ',', ' ') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted">Aucune vente</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Dernières Dépenses --}}
    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-money-bill-wave mr-1"></i> Dernières Dépenses</h3>
                </div>
                <div class="card-body table-responsive p-0">
                    <table class="table table-striped table-sm">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Description</th>
                                <th>Montant (FCFA)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($depenses as $depense)
                                <tr>
                                    <td>{{ $depense->date_depense->format('d/m/Y') }}</td>
                                    <td>{{ $depense->description }}</td>
                                    <td>{{ number_format($depense->montant, 0, ',', ' ') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted">Aucune dépense</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Derniers Approvisionnements --}}
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-truck mr-1"></i> Derniers Approvisionnements</h3>
                </div>
                <div class="card-body table-responsive p-0">
                    <table class="table table-striped table-sm">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Fournisseur</th>
                                <th>Citerne / Produit</th>
                                <th>Quantité</th>
                                <th>Montant (FCFA)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($appros as $appro)
                                <tr>
                                    <td>{{ $appro->date_approvisionnement->format('d/m/Y') }}</td>
                                    <td>{{ $appro->fournisseur->nom ?? '—' }}</td>
                                    <td>{{ $appro->citerne->nom ?? '—' }} / {{ $appro->citerne->produit->nom ?? '—' }}</td>
                                    <td>{{ number_format($appro->quantite, 2, ',', ' ') }}</td>
                                    <td>{{ number_format($appro->prix_total, 0, ',', ' ') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted">Aucun approvisionnement</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@stop
