@extends('adminlte::page')
@section('title', 'Nouvelle vente')
@section('content_header')
    <h1>Enregistrer une vente</h1>
@stop
@section('content')
    <div class="row justify-content-center">
        <div class="col-md-8">
            <ul class="nav nav-tabs mb-0">
                <li class="nav-item"><a class="nav-link active" data-toggle="tab" href="#tab-station"><i class="fas fa-gas-pump mr-1"></i> Vente station</a></li>
                @can('sell_citerne')
                <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#tab-citerne"><i class="fas fa-truck mr-1"></i> Vente au client (citerne)</a></li>
                @endcan
            </ul>
            <div class="tab-content">
                <div class="tab-pane fade show active" id="tab-station">
                    <div class="card card-primary card-outline" style="border-top:none;border-radius:0 0 .25rem .25rem;">
                        <form action="{{ route('ventes.store') }}" method="POST" id="vente-station-form" data-stock-data="{{ json_encode($stockData) }}">
                            @csrf
                            <input type="hidden" name="type_vente" value="pompe">
                            @if(!empty($selectedPump))
                                <input type="hidden" name="pompe_id" value="{{ $selectedPump->id }}">
                            @endif
                            <div class="card-body">
                                @if ($errors->any())
                                    <div class="alert alert-danger">
                                        <ul class="mb-0">
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif
                                @if(!empty($selectedPump))
                                    <div class="alert alert-info">
                                        Vente pré-remplie depuis la pompe <strong>{{ $selectedPump->nom }}</strong>.
                                    </div>
                                @endif
                                <div class="form-group">
                                    <label>Station</label>
                                    <select name="station_id" id="station_id" class="form-control @error('station_id') is-invalid @enderror" required>
                                        <option value="">-- Sélectionner --</option>
                                        @foreach($stations as $st)
                                            <option value="{{ $st->id }}" {{ (string) old('station_id', $selectedStationId) === (string) $st->id ? 'selected' : '' }}>{{ $st->nom }}</option>
                                        @endforeach
                                    </select>
                                    @error('station_id')<span class="invalid-feedback">{{ $message }}</span>@enderror
                                </div>
                                <div class="form-group">
                                    <label>Client <small class="text-muted">(optionnel)</small></label>
                                    <select name="client_id" class="form-control">
                                        <option value="">— Vente sans client —</option>
                                        @foreach($clients as $c)
                                            <option value="{{ $c->id }}" {{ old('client_id') == $c->id ? 'selected' : '' }}>{{ $c->nom }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Produit</label>
                                    <select name="produit_id" id="produit_id" class="form-control @error('produit_id') is-invalid @enderror" required>
                                        <option value="">-- Sélectionner --</option>
                                        @foreach($produits as $p)
                                            <option value="{{ $p->id }}" {{ (string) old('produit_id', $selectedProduitId) === (string) $p->id ? 'selected' : '' }}>{{ $p->nom }} ({{ number_format($p->prix_vente, 0, ',', ' ') }} FCFA/L)</option>
                                        @endforeach
                                    </select>
                                    @error('produit_id')<span class="invalid-feedback">{{ $message }}</span>@enderror
                                </div>
                                <div class="form-row">
                                    <div class="form-group col-md-4">
                                        <label>Stock station</label>
                                        <input type="text" id="stock_dispo" class="form-control" readonly>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label>Prix vente catalogue</label>
                                        <input type="text" id="prix_unit" class="form-control" readonly>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label>Quantité (L)</label>
                                        <input type="number" name="quantite" id="quantite" step="0.01" min="0.01" class="form-control @error('quantite') is-invalid @enderror" value="{{ old('quantite') }}" required>
                                        @error('quantite')<span class="invalid-feedback">{{ $message }}</span>@enderror
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label>Montant total (FCFA)</label>
                                    <input type="text" id="montant_total" class="form-control font-weight-bold text-success" readonly style="font-size:1.2em;">
                                </div>
                            </div>
                            <div class="card-footer d-flex justify-content-between">
                                <a href="{{ route('ventes.index') }}" class="btn btn-default">Annuler</a>
                                <button type="submit" class="btn btn-primary">Enregistrer</button>
                            </div>
                        </form>
                    </div>
                </div>
                @can('sell_citerne')
                <div class="tab-pane fade" id="tab-citerne">
                    <div class="card card-warning card-outline" style="border-top:none;border-radius:0 0 .25rem .25rem;">
                        <form action="{{ route('ventes.store') }}" method="POST" id="vente-citerne-form">
                            @csrf
                            <input type="hidden" name="type_vente" value="citerne">
                            <div class="card-body">
                                <div class="alert alert-light border small mb-3">
                                    Vente du <strong>produit de la citerne</strong> à un client.
                                    Le stock de la citerne est diminué. Une facture est créée automatiquement.
                                    Le prix de vente peut différer du prix d'approvisionnement.
                                </div>
                                <div class="form-group">
                                    <label>Client <span class="text-danger">*</span></label>
                                    <select name="client_id" class="form-control @error('client_id') is-invalid @enderror" required>
                                        <option value="">-- Sélectionner --</option>
                                        @foreach($clients as $c)
                                            <option value="{{ $c->id }}" {{ old('client_id') == $c->id ? 'selected' : '' }}>
                                                {{ $c->nom }}@if($c->type) ({{ $c->type }})@endif
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('client_id')<span class="invalid-feedback">{{ $message }}</span>@enderror
                                </div>
                                <div class="form-group">
                                    <label>Citerne disponible</label>
                                    <select name="citerne_id" id="citerne_id" class="form-control @error('citerne_id') is-invalid @enderror" required>
                                        <option value="">-- Sélectionner --</option>
                                        @foreach($citernes as $cit)
                                            @php $prixAppro = $cit->dernierPrixApprovision(); @endphp
                                            <option value="{{ $cit->id }}"
                                                data-stock="{{ $cit->stock_actuel }}"
                                                data-produit="{{ $cit->produit_actuel_label }}"
                                                data-prix-appro="{{ $prixAppro ?? '' }}"
                                                data-prix-catalogue="{{ $cit->produit->prix_vente ?? 0 }}"
                                                {{ old('citerne_id') == $cit->id ? 'selected' : '' }}>
                                                {{ $cit->libelle }} — {{ $cit->produit_actuel_label }}
                                                ({{ number_format($cit->stock_actuel, 0, ',', ' ') }} L)
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('citerne_id')<span class="invalid-feedback">{{ $message }}</span>@enderror
                                    <small id="cit_info" class="form-text text-muted"></small>
                                </div>
                                <div class="form-group">
                                    <div class="custom-control custom-checkbox mb-2">
                                        <input type="checkbox" class="custom-control-input" id="transfert_station"
                                               name="transfert_station" value="1" {{ old('transfert_station') ? 'checked' : '' }}>
                                        <label class="custom-control-label" for="transfert_station">
                                            Approvisionner aussi une station (transfert citerne → station)
                                        </label>
                                    </div>
                                    <div id="cit_station_wrap" style="{{ old('transfert_station') ? '' : 'display:none;' }}">
                                        <label>Station à approvisionner</label>
                                        <select name="station_id" id="cit_station_id" class="form-control @error('station_id') is-invalid @enderror">
                                            <option value="">-- Sélectionner la station --</option>
                                            @foreach($stations as $st)
                                                <option value="{{ $st->id }}" {{ old('station_id') == $st->id ? 'selected' : '' }}>{{ $st->nom }}</option>
                                            @endforeach
                                        </select>
                                        @error('station_id')<span class="invalid-feedback">{{ $message }}</span>@enderror
                                    </div>
                                </div>
                                <div class="form-row">
                                    <div class="form-group col-md-6">
                                        <label>Prix de vente (FCFA/L)</label>
                                        <input type="number" name="prix_unitaire" id="cit_prix" step="0.01" min="0"
                                               class="form-control @error('prix_unitaire') is-invalid @enderror"
                                               value="{{ old('prix_unitaire') }}" required>
                                        @error('prix_unitaire')<span class="invalid-feedback">{{ $message }}</span>@enderror
                                        <small class="form-text text-muted">Réf. appro : <span id="cit_prix_appro">—</span> · Catalogue : <span id="cit_prix_cat">—</span></small>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label>Quantité (L)</label>
                                        <input type="number" name="quantite" id="cit_qte" step="0.01" min="0.01"
                                               class="form-control @error('quantite') is-invalid @enderror"
                                               value="{{ old('quantite') }}">
                                        @error('quantite')<span class="invalid-feedback">{{ $message }}</span>@enderror
                                    </div>
                                </div>
                                @can('sell_entire_citerne')
                                <div class="form-group">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="vente_entiere" name="vente_entiere" value="1" {{ old('vente_entiere') ? 'checked' : '' }}>
                                        <label class="custom-control-label" for="vente_entiere">
                                            Vendre la citerne entière (tout le stock restant)
                                        </label>
                                    </div>
                                </div>
                                @endcan
                                <div class="form-group">
                                    <label>Montant total</label>
                                    <input type="text" id="cit_montant" class="form-control font-weight-bold text-success" readonly style="font-size:1.2em;">
                                </div>
                            </div>
                            <div class="card-footer d-flex justify-content-between">
                                <a href="{{ route('ventes.index') }}" class="btn btn-default">Annuler</a>
                                <button type="submit" class="btn btn-warning">Enregistrer la vente au client</button>
                            </div>
                        </form>
                    </div>
                </div>
                @endcan
            </div>
        </div>
    </div>
@stop
@section('js')
<script src="{{ asset('js/vente-create.js') }}"></script>
@stop
