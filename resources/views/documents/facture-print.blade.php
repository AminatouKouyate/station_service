<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $document->type_label }} {{ $document->numero }}</title>
    <link rel="stylesheet" href="{{ asset('css/facture-print.css') }}">
</head>
<body>
    @php
        $afficherPrix = !auth()->user()->isGerant()
            && $document->type !== \App\Models\Document::TYPE_BON_COMMANDE;
    @endphp
    <div class="watermark">
        <img src="{{ asset('icone-document.png') }}" alt="">
    </div>

    <div class="content">
        <div class="actions">
            <a href="{{ url()->previous() }}">&#8592; Retour</a>
            <button onclick="window.print()">&#128438; Imprimer</button>
        </div>

        <div class="header">
            <img src="{{ asset('icone-document.png') }}" alt="Logo">
            <div class="header-text">
                <h1>KOYERA GROUP SARL</h1>
                <div class="subtitle">HYDROCARBURES, BTP, COMMERCE GENERAL, LOGISTIQUE ET TRANSPORT, MINING, ÉNERGIE & DIVERS</div>
                <div class="nif">NIF : 086165957H</div>
                <div class="phone">&#128222; Tél : 76 07 46 67</div>
            </div>
        </div>

        <div class="doc-title">
            <span>{{ $document->type_label }} N° {{ $document->numero }}</span>
        </div>

        <div class="info-section">
            <div class="info-card">
                <div class="info-card-header">&#128197; Informations du document</div>
                <div class="info-card-body">
                    <table>
                        <tr>
                            <td>Créé par :</td>
                            <td>{{ $document->user->name }}</td>
                        </tr>
                    </table>
                </div>
            </div>

            <div class="info-card">
                @if($document->client)
                    <div class="info-card-header">&#128100; Client</div>
                    <div class="info-card-body">
                        <table>
                            <tr>
                                <td>Nom :</td>
                                <td>{{ $document->client->nom }}</td>
                            </tr>
                            @if($document->client->telephone)
                                <tr>
                                    <td>Téléphone :</td>
                                    <td>{{ $document->client->telephone }}</td>
                                </tr>
                            @endif
                            @if($document->client->adresse)
                                <tr>
                                    <td>Adresse :</td>
                                    <td>{{ $document->client->adresse }}</td>
                                </tr>
                            @endif
                        </table>
                    </div>
                @endif

                @if($document->fournisseur)
                    <div class="info-card-header">&#128666; Fournisseur</div>
                    <div class="info-card-body">
                        <table>
                            <tr>
                                <td>Nom :</td>
                                <td>{{ $document->fournisseur->nom }}</td>
                            </tr>
                        </table>
                    </div>
                @endif
            </div>
        </div>

        <table class="lines-table">
            <thead>
                <tr>
                    <th style="width: 40px;" class="text-center">#</th>
                    <th>Désignation</th>
                    <th class="text-right" style="width: 100px;">Quantité</th>
                    @if($afficherPrix)
                        <th class="text-right" style="width: 130px;">Prix unitaire</th>
                        <th class="text-right" style="width: 130px;">Montant</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @foreach($document->lignes as $index => $ligne)
                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td>{{ $ligne->designation }}</td>
                        <td class="text-right">{{ number_format($ligne->quantite, 2, ',', ' ') }}</td>
                        @if($afficherPrix)
                            <td class="text-right">{{ number_format($ligne->prix_unitaire, 0, ',', ' ') }} FCFA</td>
                            <td class="text-right">{{ number_format($ligne->montant, 0, ',', ' ') }} FCFA</td>
                        @endif
                    </tr>
                @endforeach
            </tbody>
        </table>

        @if($afficherPrix)
            <div class="total-section">
                <div class="total-box">
                    TOTAL : {{ number_format($document->montant_total, 0, ',', ' ') }} FCFA
                </div>
                @if($document->montant_paye !== null)
                    <div class="total-box" style="margin-top: 5px; font-size: 0.9em;">
                        Montant payé : {{ number_format($document->montant_paye, 0, ',', ' ') }} FCFA
                    </div>
                @endif
            </div>
        @endif




    </div>

    <script src="{{ asset('js/facture-print.js') }}"></script>
</body>
</html>
