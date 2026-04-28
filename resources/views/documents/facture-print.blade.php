<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $document->type_label }} {{ $document->numero }}</title>
    <style>
        @page {
            size: A4;
            margin: 15mm;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 13px;
            color: #333;
            position: relative;
        }

        /* Watermark */
        .watermark {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            opacity: 0.08;
            z-index: 0;
            pointer-events: none;
        }

        .watermark img {
            width: 500px;
            height: auto;
        }

        .content {
            position: relative;
            z-index: 1;
        }

        /* Header */
        .header {
            text-align: center;
            margin-bottom: 10px;
        }

        .header img {
            max-height: 90px;
            margin-bottom: 5px;
        }

        .header h1 {
            font-size: 24px;
            font-weight: bold;
            text-transform: uppercase;
            margin: 0;
        }

        .header .phone {
            font-size: 14px;
            margin-top: 3px;
        }

        .separator {
            border: none;
            border-top: 2px solid #333;
            margin: 10px 0 20px;
        }

        /* Document title */
        .doc-title {
            text-align: center;
            font-size: 18px;
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 20px;
            text-decoration: underline;
        }

        /* Info section */
        .info-section {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
        }

        .info-block {
            width: 48%;
        }

        .info-block table td {
            padding: 2px 8px 2px 0;
            vertical-align: top;
        }

        .info-block table td:first-child {
            font-weight: bold;
            white-space: nowrap;
        }

        /* Lines table */
        .lines-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        .lines-table th,
        .lines-table td {
            border: 1px solid #333;
            padding: 6px 10px;
        }

        .lines-table th {
            background-color: #f0f0f0;
            text-align: left;
            font-size: 13px;
        }

        .lines-table td.text-right,
        .lines-table th.text-right {
            text-align: right;
        }

        .lines-table td.text-center {
            text-align: center;
        }

        /* Total */
        .total-section {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 20px;
        }

        .total-box {
            border: 2px solid #333;
            padding: 8px 20px;
            font-size: 15px;
            font-weight: bold;
        }

        /* Notes */
        .notes-section {
            margin-bottom: 30px;
            padding: 10px;
            border: 1px solid #ccc;
            background-color: #fafafa;
        }

        .notes-section strong {
            display: block;
            margin-bottom: 4px;
        }

        /* Footer */
        .footer {
            text-align: center;
            margin-top: 40px;
            font-style: italic;
            color: #555;
        }

        .footer .phone {
            margin-top: 5px;
            font-style: normal;
            font-weight: bold;
        }

        /* Action buttons */
        .actions {
            text-align: center;
            margin-bottom: 20px;
        }

        .actions a,
        .actions button {
            display: inline-block;
            padding: 8px 24px;
            margin: 0 5px;
            font-size: 14px;
            border: 1px solid #333;
            background: #fff;
            cursor: pointer;
            text-decoration: none;
            color: #333;
            border-radius: 4px;
        }

        .actions button {
            background: #007bff;
            color: #fff;
            border-color: #007bff;
        }

        @media print {
            .actions {
                display: none !important;
            }

            .notes-section {
                background-color: transparent;
            }

            .lines-table th {
                background-color: #f0f0f0 !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .watermark {
                position: fixed;
            }
        }
    </style>
</head>
<body>
    <div class="watermark">
        <img src="{{ asset('logo-principal.png') }}" alt="">
    </div>

    <div class="content">
        <div class="actions">
            <a href="{{ url()->previous() }}">&#8592; Retour</a>
            <button onclick="window.print()">Imprimer</button>
        </div>

        <div class="header">
            <img src="{{ asset('logo-principal.png') }}" alt="Logo">
            <h1>Station Service</h1>
            <div class="phone">Tél : 76 07 46 67</div>
        </div>

        <hr class="separator">

        <div class="doc-title">
            {{ $document->type_label }} N° {{ $document->numero }}
        </div>

        <div class="info-section">
            <div class="info-block">
                <table>
                    <tr>
                        <td>Date :</td>
                        <td>{{ $document->date_document->format('d/m/Y') }}</td>
                    </tr>
                    <tr>
                        <td>Créé par :</td>
                        <td>{{ $document->user->name }}</td>
                    </tr>
                </table>
            </div>

            <div class="info-block">
                @if($document->client)
                    <table>
                        <tr>
                            <td>Client :</td>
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
                @endif

                @if($document->fournisseur)
                    <table>
                        <tr>
                            <td>Fournisseur :</td>
                            <td>{{ $document->fournisseur->nom }}</td>
                        </tr>
                    </table>
                @endif
            </div>
        </div>

        <table class="lines-table">
            <thead>
                <tr>
                    <th style="width: 40px;" class="text-center">#</th>
                    <th>Désignation</th>
                    <th class="text-right" style="width: 100px;">Quantité</th>
                    <th class="text-right" style="width: 130px;">Prix unitaire</th>
                    <th class="text-right" style="width: 130px;">Montant</th>
                </tr>
            </thead>
            <tbody>
                @foreach($document->lignes as $index => $ligne)
                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td>{{ $ligne->designation }}</td>
                        <td class="text-right">{{ number_format($ligne->quantite, 2, ',', ' ') }}</td>
                        <td class="text-right">{{ number_format($ligne->prix_unitaire, 0, ',', ' ') }} FCFA</td>
                        <td class="text-right">{{ number_format($ligne->montant, 0, ',', ' ') }} FCFA</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="total-section">
            <div class="total-box">
                Total : {{ number_format($document->montant_total, 0, ',', ' ') }} FCFA
            </div>
        </div>

        @if($document->notes)
            <div class="notes-section">
                <strong>Notes :</strong>
                {{ $document->notes }}
            </div>
        @endif

        <div class="footer">
            <div>Merci pour votre confiance</div>
            <div class="phone">Tél : 76 07 46 67</div>
        </div>
    </div>

    <script>
        window.onload = function () {
            window.print();
        };
    </script>
</body>
</html>
