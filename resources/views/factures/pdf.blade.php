<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="UTF-8">

    <title>
        Facture {{ $facture->numero }}
    </title>

    <style>

        * {
            box-sizing: border-box;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #2b2b2b;
            margin: 0;
            padding: 0;
        }

        .page {
            padding: 32px 40px;
        }

        /* ==============================================================
           BANDEAU DE COULEUR EN HAUT
        ============================================================== */

        .top-bar {
            height: 6px;
            background: #3f3c8f;
            margin: -32px -40px 28px -40px;
        }

        /* ==============================================================
           EN-TÊTE
        ============================================================== */

        .header-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 22px;
        }

        .header-table td {
            vertical-align: top;
        }

        /* Bloc boutique (haut gauche) */

        .shop-block {
            width: 55%;
        }

        .shop-mark {
            display: inline-block;
            width: 38px;
            height: 38px;
            background: #3f3c8f;
            color: #ffffff;
            font-size: 16px;
            font-weight: bold;
            text-align: center;
            line-height: 38px;
            border-radius: 6px;
        }

        .shop-name {
            font-size: 16px;
            font-weight: bold;
            color: #1f1f1f;
            margin-top: 10px;
        }

        .shop-tag {
            font-size: 9px;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            color: #9391b8;
            font-weight: bold;
        }

        /* Bloc "FACTURE" (haut droite) */

        .invoice-block {
            width: 45%;
            text-align: right;
        }

        .invoice-block h1 {
            margin: 0;
            font-size: 26px;
            letter-spacing: 1px;
            color: #3f3c8f;
        }

        .invoice-number {
            margin-top: 6px;
            font-size: 12px;
            font-weight: bold;
            color: #444;
        }

        .invoice-date {
            margin-top: 3px;
            font-size: 10.5px;
            color: #888;
        }

        .status-badge {
            display: inline-block;
            margin-top: 10px;
            padding: 4px 12px;
            font-size: 9px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #1e7d43;
            background: #e5f6ec;
            border-radius: 12px;
        }

        /* ==============================================================
           SÉPARATEUR
        ============================================================== */

        .separator {
            height: 1px;
            background: #e7e6f2;
            margin: 4px 0 22px;
        }

        /* ==============================================================
           BLOC "FACTURÉ À"
        ============================================================== */

        .billto-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 26px;
        }

        .billto-table td {
            vertical-align: top;
            width: 50%;
        }

        .billto-label {
            font-size: 9px;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            color: #9391b8;
            font-weight: bold;
            margin-bottom: 6px;
        }

        .billto-name {
            font-size: 14px;
            font-weight: bold;
            color: #1f1f1f;
            margin-bottom: 4px;
        }

        .billto-info {
            color: #666;
            font-size: 10.5px;
            line-height: 1.7;
        }

        /* ==============================================================
           ARTICLES
        ============================================================== */

        .articles {
            width: 100%;
            border-collapse: collapse;
            margin-top: 4px;
        }

        .articles thead th {
            padding: 10px 8px;
            font-size: 9.5px;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            text-align: left;
            color: #6a6890;
            border-bottom: 2px solid #3f3c8f;
        }

        .articles tbody td {
            padding: 10px 8px;
            border-bottom: 1px solid #eeeef5;
            font-size: 11.5px;
        }

        .articles tbody tr.odd td {
            background: #f8f8fc;
        }

        .articles .designation {
            font-weight: bold;
            color: #2b2b2b;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        /* ==============================================================
           TOTAL
        ============================================================== */

        .total-container {
            width: 100%;
            margin-top: 20px;
        }

        .total-table {
            width: 50%;
            margin-left: auto;
            border-collapse: collapse;
        }

        .total-table td {
            padding: 7px 10px;
            font-size: 11.5px;
            color: #555;
        }

        .total-table .grand-row td {
            padding-top: 12px;
            border-top: 2px solid #3f3c8f;
        }

        .total-label {
            font-weight: bold;
            font-size: 13px;
            color: #1f1f1f;
        }

        .total-value {
            text-align: right;
            font-size: 19px;
            font-weight: bold;
            color: #3f3c8f;
        }

        /* ==============================================================
           NOTE / REMERCIEMENT
        ============================================================== */

        .note-box {
            margin-top: 40px;
            padding: 14px 16px;
            background: #f8f8fc;
            border-radius: 6px;
            color: #666;
            font-size: 10.5px;
            line-height: 1.6;
        }

        .thank-you {
            margin-top: 24px;
            text-align: center;
            color: #3f3c8f;
            font-size: 12px;
            font-weight: bold;
        }

        /* ==============================================================
           PIED DE PAGE
        ============================================================== */

        .footer {
            position: fixed;
            bottom: 20px;
            left: 40px;
            right: 40px;
            border-top: 1px solid #e7e6f2;
            padding-top: 10px;
            text-align: center;
            color: #9391b8;
            font-size: 8.5px;
        }

        .footer-link {
            color: #3f3c8f;
            font-weight: bold;
        }

    </style>

</head>


<body>

<div class="page">

    <div class="top-bar"></div>

    {{-- ============================================================= --}}
    {{-- BOUTIQUE + FACTURE --}}
    {{-- ============================================================= --}}

    <table class="header-table">

        <tr>

            {{-- BOUTIQUE À GAUCHE --}}
            <td class="shop-block">

                <div class="shop-name">
                    {{ $facture->user->boutique_nom ?? $facture->user->name }}
                </div>

                <div class="shop-tag">
                    Facture délivrée par ce commerçant
                </div>

            </td>


            {{-- FACTURE À DROITE --}}
            <td class="invoice-block">

                <h1>
                    FACTURE
                </h1>

                <div class="invoice-number">
                    N° {{ $facture->numero }}
                </div>

                <div class="invoice-date">
                    Date : {{ $facture->date_facture->format('d/m/Y') }}
                </div>

                <div class="status-badge">
                    Validée
                </div>

            </td>

        </tr>

    </table>

    <div class="separator"></div>


    {{-- ============================================================= --}}
    {{-- FACTURÉ À --}}
    {{-- ============================================================= --}}

    <table class="billto-table">

        <tr>

            <td>

                <div class="billto-label">
                    Facturé à
                </div>

                <div class="billto-name">
                    {{ $facture->client_nom }}
                </div>

                <div class="billto-info">

                    @if($facture->client_telephone)
                        Tél. : {{ $facture->client_telephone }}
                        <br>
                    @endif

                    @if($facture->client_email)
                        {{ $facture->client_email }}
                        <br>
                    @endif

                    @if($facture->client_adresse)
                        {{ $facture->client_adresse }}
                    @endif

                </div>

            </td>

        </tr>

    </table>


    {{-- ============================================================= --}}
    {{-- ARTICLES --}}
    {{-- ============================================================= --}}

    <table class="articles">

        <thead>

            <tr>

                <th>
                    Désignation
                </th>

                <th
                    class="text-center"
                    style="width: 60px;"
                >
                    Qté
                </th>

                <th
                    class="text-right"
                    style="width: 120px;"
                >
                    Prix unitaire
                </th>

                <th
                    class="text-right"
                    style="width: 120px;"
                >
                    Total
                </th>

            </tr>

        </thead>


        <tbody>

            @foreach($facture->lignes as $index => $ligne)

                <tr class="{{ $index % 2 === 1 ? 'odd' : '' }}">

                    <td class="designation">
                        {{ $ligne->designation }}
                    </td>

                    <td class="text-center">
                        {{ $ligne->quantite }}
                    </td>

                    <td class="text-right">

                        {{ number_format(
                            $ligne->prix_unitaire,
                            0,
                            ',',
                            ' '
                        ) }}

                        F

                    </td>

                    <td class="text-right">

                        {{ number_format(
                            $ligne->total,
                            0,
                            ',',
                            ' '
                        ) }}

                        F

                    </td>

                </tr>

            @endforeach

        </tbody>

    </table>


    {{-- ============================================================= --}}
    {{-- TOTAL --}}
    {{-- ============================================================= --}}

    <div class="total-container">

        <table class="total-table">

            <tr>
                <td>
                    Nombre d'articles
                </td>
                <td class="text-right">
                    {{ $facture->lignes->sum('quantite') }}
                </td>
            </tr>

            <tr class="grand-row">

                <td class="total-label">
                    TOTAL À PAYER
                </td>

                <td class="total-value">

                    {{ number_format(
                        $facture->montant_total,
                        0,
                        ',',
                        ' '
                    ) }}

                    FCFA

                </td>

            </tr>

        </table>

    </div>


    {{-- ============================================================= --}}
    {{-- NOTE + REMERCIEMENT --}}
    {{-- ============================================================= --}}

    <div class="note-box">
    Cette facture atteste de la transaction indiquée ci-dessus. Veuillez la conserver.
</div>

    <div class="thank-you">
        Merci pour votre confiance !
    </div>

</div>


{{-- ================================================================ --}}
{{-- PIED DE PAGE --}}
{{-- ================================================================ --}}

<div class="footer">

    Facture générée avec WariGo

    <br>

    <span class="footer-link">
        https://warigo.net
    </span>

</div>


</body>

</html>