@extends('adminlte::page')

@section('title', 'Détails de la vente')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1>
            Vente #{{ $vente->id }}
            @if($vente->isVenteCiterne())
                <span class="badge badge-warning ml-2">Citerne → client</span>
            @else
                <span class="badge badge-info ml-2">Station</span>
            @endif
        </h1>
        <a href="{{ route('ventes.index') }}" class="btn btn-default"><i class="fas fa-arrow-left"></i> Retour</a>
    </div>
@stop

@section('content')
    <x-alert-success />

    <div class="row">
        <div class="col-md-8">
            <div class="card card-outline {{ $vente->isVenteCiterne() ? 'card-warning' : 'card-primary' }}">
                <div class="card-body p-0">
                    @php
                        $hasVenteId = \Illuminate\Support\Facades\Schema::hasColumn('documents', 'vente_id');
                        $facture = null;
                        if ($hasVenteId) {
                            $facture = $vente->documents()
                                ->where('type', \App\Models\Document::TYPE_FACTURE)
                                ->latest('date_document')
                                ->first();
                        }
                    @endphp
                    <table class="table table-striped mb-0">
                        <tr>
                            <th style="width:200px">Date</th>
                            <td>{{ $vente->date_vente?->format('d/m/Y') ?? $vente->created_at->format('d/m/Y') }}</td>
                        </tr>
                        <tr>
                            <th>Client</th>
                            <td class="font-weight-bold">{{ $vente->client->nom ?? '— Vente sans client —' }}</td>
                        </tr>
                        @if($vente->isVenteCiterne())
                        <tr>
                            <th>Citerne</th>
                            <td>{{ $vente->citerne?->libelle ?? '—' }}</td>
                        </tr>
                        @endif
                        <tr>
                            <th>Station</th>
                            <td>{{ $vente->station->nom ?? '—' }}</td>
                        </tr>
                        @if($vente->pompe)
                        <tr>
                            <th>Pompe</th>
                            <td>{{ $vente->pompe->nom }}</td>
                        </tr>
                        @endif
                        <tr>
                            <th>Produit</th>
                            <td>{{ $vente->produit->nom ?? '—' }}</td>
                        </tr>
                        <tr>
                            <th>Quantité</th>
                            <td>{{ number_format($vente->quantite, 2, ',', ' ') }} L</td>
                        </tr>
                        <tr>
                            <th>Prix unitaire</th>
                            <td>{{ number_format($vente->prix_unitaire, 0, ',', ' ') }} FCFA/L</td>
                        </tr>
                        <tr>
                            <th>Montant total</th>
                            <td class="text-success font-weight-bold">{{ number_format($vente->prix_total, 0, ',', ' ') }} FCFA</td>
                        </tr>
                        @if(auth()->user()->isAdmin())
                        <tr>
                            <th>Coût d'achat</th>
                            <td>{{ number_format($vente->cout_achat ?? 0, 0, ',', ' ') }} FCFA</td>
                        </tr>
                        <tr>
                            <th>Bénéfice</th>
                            <td class="font-weight-bold {{ ($vente->benefice ?? 0) >= 0 ? 'text-success' : 'text-danger' }}">
                                {{ number_format($vente->benefice ?? 0, 0, ',', ' ') }} FCFA
                            </td>
                        </tr>
                        @endif
                        @if($facture)
                        <tr>
                            <th>N° Facture</th>
                            <td><a href="{{ route('documents.show', $facture) }}">{{ $facture->numero }}</a></td>
                        </tr>
                        @endif
                        <tr>
                            <th>Enregistré par</th>
                            <td>{{ $vente->user->name ?? '—' }}</td>
                        </tr>
                    </table>
                </div>
                <div class="card-footer d-flex justify-content-between">
                    <a href="{{ route('ventes.index') }}" class="btn btn-default">Retour</a>
                    <div>
                        @if($facture)
                            <a href="{{ route('ventes.facture', $vente) }}" class="btn btn-success mr-2" target="_blank">
                                <i class="fas fa-print"></i> Imprimer facture
                            </a>
                        @endif

                        @can('update', $vente)
                            @if(!$vente->isVenteCiterne())
                                <a href="{{ route('ventes.edit', $vente) }}" class="btn btn-info mr-2">Modifier</a>
                            @endif
                        @endcan

                        @can('delete', $vente)
                            <form action="{{ route('ventes.destroy', $vente) }}" method="POST" class="d-inline delete-form">
                                @csrf
                                @method('DELETE')
                                <button type="button" class="btn btn-danger btn-delete" data-message="Supprimer cette vente ?">Supprimer</button>
                            </form>
                        @endcan
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop
