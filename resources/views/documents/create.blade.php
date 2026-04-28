@extends('adminlte::page')

@section('title', 'Nouveau Document')

@section('content_header')
    <h1>Nouveau {{ \App\Models\Document::typeLabels()[$type] ?? 'Document' }}</h1>
@stop

@section('content')
    <form action="{{ route('documents.store') }}" method="POST" id="document-form">
        @csrf
        <input type="hidden" name="type" value="{{ $type }}">

        <div class="row">
            <div class="col-md-8">
                <div class="card card-primary">
                    <div class="card-header">
                        <h3 class="card-title">Informations</h3>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="date_document">Date</label>
                                    <input type="date" name="date_document" id="date_document"
                                           class="form-control @error('date_document') is-invalid @enderror"
                                           value="{{ old('date_document', now()->format('Y-m-d')) }}" required>
                                    @error('date_document')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                @if(in_array($type, ['facture', 'bon_livraison', 'proforma']))
                                    <div class="form-group">
                                        <label for="client_id">Client</label>
                                        <select name="client_id" id="client_id" class="form-control @error('client_id') is-invalid @enderror">
                                            <option value="">— Sélectionner —</option>
                                            @foreach($clients as $client)
                                                <option value="{{ $client->id }}" {{ old('client_id') == $client->id ? 'selected' : '' }}>
                                                    {{ $client->nom }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('client_id')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                @else
                                    <div class="form-group">
                                        <label for="fournisseur_id">Fournisseur</label>
                                        <select name="fournisseur_id" id="fournisseur_id" class="form-control @error('fournisseur_id') is-invalid @enderror">
                                            <option value="">— Sélectionner —</option>
                                            @foreach($fournisseurs as $fournisseur)
                                                <option value="{{ $fournisseur->id }}" {{ old('fournisseur_id') == $fournisseur->id ? 'selected' : '' }}>
                                                    {{ $fournisseur->nom }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('fournisseur_id')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="notes">Notes</label>
                            <textarea name="notes" id="notes" rows="2" class="form-control">{{ old('notes') }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- Lignes du document -->
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h3 class="card-title">Lignes</h3>
                        <button type="button" class="btn btn-sm btn-success" id="add-ligne">
                            <i class="fas fa-plus"></i> Ajouter une ligne
                        </button>
                    </div>
                    <div class="card-body p-0">
                        <table class="table mb-0" id="lignes-table">
                            <thead>
                                <tr>
                                    <th>Désignation</th>
                                    <th style="width:120px">Quantité</th>
                                    <th style="width:150px">Prix unitaire</th>
                                    <th style="width:150px">Montant</th>
                                    <th style="width:50px"></th>
                                </tr>
                            </thead>
                            <tbody id="lignes-body">
                                <tr class="ligne-row">
                                    <td><input type="text" name="lignes[0][designation]" class="form-control" required></td>
                                    <td><input type="number" name="lignes[0][quantite]" class="form-control ligne-qte" step="0.01" min="0.01" required></td>
                                    <td><input type="number" name="lignes[0][prix_unitaire]" class="form-control ligne-pu" step="0.01" min="0" required></td>
                                    <td><input type="text" class="form-control ligne-montant" readonly></td>
                                    <td><button type="button" class="btn btn-sm btn-danger remove-ligne"><i class="fas fa-times"></i></button></td>
                                </tr>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th colspan="3" class="text-right">Total:</th>
                                    <th id="total-montant">0 FCFA</th>
                                    <th></th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="mb-4">
            <a href="{{ route('documents.index') }}" class="btn btn-default">Annuler</a>
            <button type="submit" class="btn btn-primary">Créer le document</button>
        </div>
    </form>
@stop

@section('js')
<script>
    let ligneIndex = 1;

    document.getElementById('add-ligne').addEventListener('click', function() {
        const tbody = document.getElementById('lignes-body');
        const tr = document.createElement('tr');
        tr.className = 'ligne-row';
        tr.innerHTML = `
            <td><input type="text" name="lignes[${ligneIndex}][designation]" class="form-control" required></td>
            <td><input type="number" name="lignes[${ligneIndex}][quantite]" class="form-control ligne-qte" step="0.01" min="0.01" required></td>
            <td><input type="number" name="lignes[${ligneIndex}][prix_unitaire]" class="form-control ligne-pu" step="0.01" min="0" required></td>
            <td><input type="text" class="form-control ligne-montant" readonly></td>
            <td><button type="button" class="btn btn-sm btn-danger remove-ligne"><i class="fas fa-times"></i></button></td>
        `;
        tbody.appendChild(tr);
        ligneIndex++;
    });

    document.addEventListener('click', function(e) {
        if (e.target.closest('.remove-ligne')) {
            const rows = document.querySelectorAll('.ligne-row');
            if (rows.length > 1) {
                e.target.closest('.ligne-row').remove();
                calculateTotal();
            }
        }
    });

    document.addEventListener('input', function(e) {
        if (e.target.classList.contains('ligne-qte') || e.target.classList.contains('ligne-pu')) {
            const row = e.target.closest('.ligne-row');
            const qte = parseFloat(row.querySelector('.ligne-qte').value) || 0;
            const pu = parseFloat(row.querySelector('.ligne-pu').value) || 0;
            row.querySelector('.ligne-montant').value = (qte * pu).toLocaleString('fr-FR') + ' FCFA';
            calculateTotal();
        }
    });

    function calculateTotal() {
        let total = 0;
        document.querySelectorAll('.ligne-row').forEach(function(row) {
            const qte = parseFloat(row.querySelector('.ligne-qte').value) || 0;
            const pu = parseFloat(row.querySelector('.ligne-pu').value) || 0;
            total += qte * pu;
        });
        document.getElementById('total-montant').textContent = total.toLocaleString('fr-FR') + ' FCFA';
    }
</script>
@stop
