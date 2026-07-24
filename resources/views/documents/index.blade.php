@extends('adminlte::page')

@section('title', 'Documents Commerciaux')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1><i class="fas fa-file-invoice mr-2"></i> Documents Commerciaux</h1>
        <div class="dropdown" style="position:relative;display:inline-block;">
            <button class="btn btn-warning" type="button" id="btn-nouveau-doc">
                <i class="fas fa-plus mr-1"></i> Nouveau Document <i class="fas fa-caret-down"></i>
            </button>
            <div id="menu-nouveau-doc" style="display:none;position:absolute;right:0;top:100%;background:#fff;border:1px solid #ccc;border-radius:4px;box-shadow:0 2px 8px rgba(0,0,0,0.15);z-index:9999;min-width:200px;">
                @foreach($typeLabels as $key => $label)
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

    {{-- Filtres --}}
    <div class="card card-outline card-primary mb-3">
        <div class="card-body py-2">
            <form action="{{ route('documents.index') }}" method="GET" class="form-inline flex-wrap" style="gap:0.5rem;">
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Rechercher..."
                       value="{{ request('search') }}">
                <select name="type" class="form-control form-control-sm">
                    <option value="">Tous les types</option>
                    @foreach($typeLabels as $key => $label)
                        <option value="{{ $key }}" {{ request('type') == $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-primary btn-sm">
                    <i class="fas fa-filter mr-1"></i> Filtrer
                </button>
                <a href="{{ route('documents.index') }}" class="btn btn-link btn-sm">Réinitialiser</a>
            </form>
        </div>
    </div>

    {{-- KPIs --}}
    <div class="row">
        <div class="col-xl-3 col-lg-4 col-md-6">
            <div class="kpi-card">
                <div class="kpi-icon kpi-icon-blue"><i class="fas fa-file-invoice"></i></div>
                <p class="kpi-label">Documents</p>
                <h3>{{ $nombreDocuments }}</h3>
                <small class="text-muted">Total sur la sélection</small>
            </div>
        </div>
        <div class="col-xl-3 col-lg-4 col-md-6">
            <div class="kpi-card">
                <div class="kpi-icon kpi-icon-green"><i class="fas fa-file-invoice-dollar"></i></div>
                <p class="kpi-label">Factures</p>
                <h3>{{ $nombreFactures }}</h3>
                <small class="text-muted">Factures émises</small>
            </div>
        </div>
        <div class="col-xl-3 col-lg-4 col-md-6">
            <div class="kpi-card">
                <div class="kpi-icon kpi-icon-teal"><i class="fas fa-file-alt"></i></div>
                <p class="kpi-label">Proformas</p>
                <h3>{{ $nombreProformas }}</h3>
                <small class="text-muted">Factures proforma</small>
            </div>
        </div>
        <div class="col-xl-3 col-lg-4 col-md-6">
            <div class="kpi-card">
                <div class="kpi-icon kpi-icon-orange"><i class="fas fa-receipt"></i></div>
                <p class="kpi-label">Bons</p>
                <h3>{{ $nombreBons }}</h3>
                <small class="text-muted">Commande / livraison / réception</small>
            </div>
        </div>
    </div>

    {{-- Liste des documents --}}
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="card-title"><i class="fas fa-list mr-1"></i> Détail des documents</h3>
            <span class="badge badge-primary">{{ $nombreDocuments }} document(s)</span>
        </div>
        @php
            $collection = method_exists($documents, 'getCollection') ? $documents->getCollection() : collect($documents);
            $proformas = $collection->where('type', \App\Models\Document::TYPE_PROFORMA);
            $bonCommandes = $collection->where('type', \App\Models\Document::TYPE_BON_COMMANDE);
            $factures = $collection->where('type', \App\Models\Document::TYPE_FACTURE);
            $bonsLivraison = $collection->where('type', \App\Models\Document::TYPE_BON_LIVRAISON);
            $bonsReception = $collection->where('type', \App\Models\Document::TYPE_BON_RECEPTION);
            $hasAny = $proformas->isNotEmpty() || $bonCommandes->isNotEmpty() || $factures->isNotEmpty() || $bonsLivraison->isNotEmpty() || $bonsReception->isNotEmpty();
        @endphp

        <div class="card-body table-responsive p-0">
            @php
                $typeSections = [
                    \App\Models\Document::TYPE_PROFORMA => 'Facture proforma',
                    \App\Models\Document::TYPE_BON_COMMANDE => 'Bon de commande',
                    \App\Models\Document::TYPE_FACTURE => 'Facture',
                    \App\Models\Document::TYPE_BON_LIVRAISON => 'Bon de livraison',
                    \App\Models\Document::TYPE_BON_RECEPTION => 'Bon de réception',
                ];
            @endphp

            @if(!$hasAny)
                <div class="text-center text-muted py-4">
                    <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                    Aucun document trouvé.
                </div>
            @else
                @foreach($typeSections as $type => $label)
                    @php
                        $rows = match($type) {
                            \App\Models\Document::TYPE_PROFORMA => $proformas,
                            \App\Models\Document::TYPE_BON_COMMANDE => $bonCommandes,
                            \App\Models\Document::TYPE_FACTURE => $factures,
                            \App\Models\Document::TYPE_BON_LIVRAISON => $bonsLivraison,
                            \App\Models\Document::TYPE_BON_RECEPTION => $bonsReception,
                        };
                    @endphp

                    @if($rows->isNotEmpty())
                        <div class="px-3 pt-3 pb-1">
                            <h5 class="mb-2">{{ $label }}</h5>
                        </div>

                        <table class="table table-striped table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Numéro</th>
                                    <th>Type</th>
                                    <th>Client / Fournisseur</th>
                                    @unless(auth()->user()->isGerant())
                                        @if($type !== \App\Models\Document::TYPE_BON_COMMANDE)
                                            <th>Montant</th>
                                        @endif
                                    @endunless
                                    <th class="text-right">Actions</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach($rows as $document)
                                    <tr>
                                        <td>{{ $document->numero }}</td>
                                        <td><span class="badge badge-info">{{ $document->type_label }}</span></td>
                                        <td>{{ $document->client->nom ?? $document->fournisseur->nom ?? '—' }}</td>

                                        @unless(auth()->user()->isGerant() || $document->type === \App\Models\Document::TYPE_BON_COMMANDE)
                                            <td>{{ number_format($document->montant_total, 0, ',', ' ') }} FCFA</td>
                                        @endunless

                                        <td class="text-right text-nowrap">
                                            <x-action-buttons
                                                :showRoute="route('documents.show', $document)"
                                                :deleteRoute="route('documents.destroy', $document)"
                                                deleteConfirm="Supprimer ce document ?" />
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endif
                @endforeach
            @endif
        </div>
        @if($documents->hasPages())
            <div class="card-footer">
                {{ $documents->links() }}
            </div>
        @endif
    </div>
@stop

@section('js')
@vite('resources/js/document-dropdown.js')
@stop
