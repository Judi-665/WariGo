<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">

    <title>{{ $bilan['titre'] }} — WariGo</title>

    <style>
        @page {
            margin: 35px 35px 55px 35px;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #2b2b2b;
            margin: 0;
            padding: 0;
        }

        /*
        |--------------------------------------------------------------------------
        | En-tête
        |--------------------------------------------------------------------------
        */

        .top-bar {
            height: 5px;
            background: #3f3c8f;
            margin: -35px -35px 22px -35px;
        }

        .header-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 16px;
        }

        .header-table td {
            vertical-align: top;
        }

        .brand-block {
            width: 60%;
        }

        .brand-mark {
            display: inline-block;
            width: 30px;
            height: 30px;
            background: #3f3c8f;
            color: #ffffff;
            font-size: 13px;
            font-weight: bold;
            text-align: center;
            line-height: 30px;
            border-radius: 6px;
        }

        .brand {
            display: inline-block;
            vertical-align: middle;
            margin-left: 8px;
            font-size: 17px;
            font-weight: bold;
            color: #1f1f1f;
        }

        .subtitle {
            font-size: 9.5px;
            color: #9391b8;
            margin-top: 4px;
        }

        .shop-block {
            width: 40%;
            text-align: right;
        }

        .shop-name {
            font-size: 12px;
            font-weight: bold;
            color: #1f1f1f;
        }

        .title {
            font-size: 19px;
            font-weight: bold;
            margin-top: 18px;
            color: #3f3c8f;
        }

        .period {
            font-size: 10px;
            color: #666;
            margin-top: 4px;
        }

        .separator {
            height: 1px;
            background: #e7e6f2;
            margin: 14px 0 22px;
        }

        /*
        |--------------------------------------------------------------------------
        | Résumé (cartes)
        |--------------------------------------------------------------------------
        */

        .summary {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 24px;
        }

        .summary td {
            width: 25%;
            padding: 12px;
            vertical-align: top;
            background: #f8f8fc;
        }

        .summary td + td {
            border-left: 1px solid #ffffff;
        }

        .summary-label {
            font-size: 8.5px;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            color: #9391b8;
            font-weight: bold;
            margin-bottom: 6px;
        }

        .summary-value {
            font-size: 15px;
            font-weight: bold;
        }

        .vente {
            color: #1e7d43;
        }

        .depense {
            color: #b03a2e;
        }

        .benefice {
            color: #3f3d8f;
        }

        /*
        |--------------------------------------------------------------------------
        | Sections / tableaux
        |--------------------------------------------------------------------------
        */

        .section-title {
            font-size: 12.5px;
            font-weight: bold;
            margin-top: 20px;
            margin-bottom: 10px;
            color: #1f1f1f;
        }

        table.operations,
        table.monthly-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 4px;
        }

        table.operations th,
        table.monthly-table th {
            border-bottom: 2px solid #3f3c8f;
            padding: 8px 7px;
            text-align: left;
            font-size: 9px;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            color: #6a6890;
        }

        table.operations td,
        table.monthly-table td {
            border-bottom: 1px solid #eeeef5;
            padding: 8px 7px;
            font-size: 9.5px;
        }

        table.operations tbody tr.odd td,
        table.monthly-table tbody tr.odd td {
            background: #f8f8fc;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .badge-vente {
            color: #1e7d43;
            font-weight: bold;
        }

        .badge-depense {
            color: #b03a2e;
            font-weight: bold;
        }

        .empty {
            text-align: center;
            color: #9391b8;
            padding: 18px;
            background: #f8f8fc;
            border-radius: 6px;
        }

        /*
        |--------------------------------------------------------------------------
        | Pied de page
        |--------------------------------------------------------------------------
        */

        .footer {
            position: fixed;
            bottom: -35px;
            left: 0;
            right: 0;
            height: 25px;
            text-align: center;
            font-size: 8px;
            color: #9391b8;
        }

        .footer-line {
            border-top: 1px solid #e7e6f2;
            margin-bottom: 5px;
        }

        .footer-content {
            width: 100%;
        }

        .footer-brand {
            font-weight: bold;
            color: #3f3c8f;
        }

        /*
        |--------------------------------------------------------------------------
        | Éviter autant que possible les coupures
        |--------------------------------------------------------------------------
        */

        tr {
            page-break-inside: avoid;
        }

        .section {
            page-break-inside: avoid;
        }
    </style>
</head>

<body>

    <div class="top-bar"></div>

    {{-- ============================================================
         EN-TÊTE
    ============================================================= --}}

    <div class="header">

        <table class="header-table">
            <tr>

                <td class="brand-block">
                    <span class="brand-mark">W</span>
                    <span class="brand">WariGo</span>
                    <div class="subtitle">
                        Gestion simple de votre activité
                    </div>
                </td>

                @if($user)
                    <td class="shop-block">
                        <div class="shop-name">
                            {{ $user->boutique_nom ?: $user->name }}
                        </div>
                    </td>
                @endif

            </tr>
        </table>

        <div class="title">
            {{ $bilan['titre'] }}
        </div>

        <div class="period">
            Période :
            {{ $bilan['debut']->format('d/m/Y') }}
            au
            {{ $bilan['fin']->format('d/m/Y') }}
        </div>

    </div>

    <div class="separator"></div>


    {{-- ============================================================
         RÉSUMÉ
    ============================================================= --}}

    <table class="summary">
        <tr>

            <td>
                <div class="summary-label">
                    Ventes
                </div>

                <div class="summary-value vente">
                    {{ number_format($bilan['ventes'], 0, ',', ' ') }} F
                </div>
            </td>

            <td>
                <div class="summary-label">
                    Dépenses
                </div>

                <div class="summary-value depense">
                    {{ number_format($bilan['depenses'], 0, ',', ' ') }} F
                </div>
            </td>

            <td>
                <div class="summary-label">
                    Bénéfice
                </div>

                <div class="summary-value benefice">
                    {{ number_format($bilan['benefice'], 0, ',', ' ') }} F
                </div>
            </td>

            <td>
                <div class="summary-label">
                    Opérations
                </div>

                <div class="summary-value">
                    {{ $bilan['nombre_operations'] }}
                </div>
            </td>

        </tr>
    </table>


    {{-- ============================================================
         STATISTIQUES
    ============================================================= --}}

    <div class="section">

        <div class="section-title">
            Résumé des opérations
        </div>

        <table class="operations">

            <thead>
                <tr>
                    <th>Indicateur</th>
                    <th class="text-right">Nombre</th>
                    <th class="text-right">Montant</th>
                </tr>
            </thead>

            <tbody>

                <tr>
                    <td>Ventes</td>

                    <td class="text-right">
                        {{ $bilan['nombre_ventes'] }}
                    </td>

                    <td class="text-right vente">
                        {{ number_format($bilan['ventes'], 0, ',', ' ') }} F
                    </td>
                </tr>

                <tr class="odd">
                    <td>Dépenses</td>

                    <td class="text-right">
                        {{ $bilan['nombre_depenses'] }}
                    </td>

                    <td class="text-right depense">
                        {{ number_format($bilan['depenses'], 0, ',', ' ') }} F
                    </td>
                </tr>

                <tr>
                    <td>
                        <strong>Bénéfice</strong>
                    </td>

                    <td class="text-right">
                        —
                    </td>

                    <td class="text-right benefice">
                        <strong>
                            {{ number_format($bilan['benefice'], 0, ',', ' ') }} F
                        </strong>
                    </td>
                </tr>

            </tbody>

        </table>

    </div>


    {{-- ============================================================
         RÉPARTITION MENSUELLE
    ============================================================= --}}

    @if($bilan['repartition_mensuelle']->count() > 0)

        <div class="section">

            <div class="section-title">
                Répartition mensuelle
            </div>

            <table class="monthly-table">

                <thead>
                    <tr>
                        <th>Mois</th>
                        <th class="text-right">Ventes</th>
                        <th class="text-right">Dépenses</th>
                        <th class="text-right">Bénéfice</th>
                        <th class="text-right">Opérations</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach($bilan['repartition_mensuelle'] as $index => $mois)

                        <tr class="{{ $index % 2 === 1 ? 'odd' : '' }}">

                            <td>
                                {{ ucfirst($mois['mois']) }}
                            </td>

                            <td class="text-right vente">
                                {{ number_format($mois['ventes'], 0, ',', ' ') }} F
                            </td>

                            <td class="text-right depense">
                                {{ number_format($mois['depenses'], 0, ',', ' ') }} F
                            </td>

                            <td class="text-right benefice">
                                {{ number_format($mois['benefice'], 0, ',', ' ') }} F
                            </td>

                            <td class="text-right">
                                {{ $mois['nombre_operations'] ?? 0 }}
                            </td>

                        </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

    @endif


    {{-- ============================================================
         DÉTAIL DES OPÉRATIONS
    ============================================================= --}}

    <div class="section">

        <div class="section-title">
            Détail des opérations
        </div>

        @if($bilan['operations']->count() > 0)

            <table class="operations">

                <thead>

                    <tr>
                        <th>Date</th>
                        <th>Type</th>
                        <th>Produit</th>
                        <th class="text-center">Qté</th>
                        <th class="text-right">Montant</th>
                    </tr>

                </thead>

                <tbody>

                    @foreach($bilan['operations'] as $index => $operation)

                        <tr class="{{ $index % 2 === 1 ? 'odd' : '' }}">

                            <td>
                                {{ $operation->date_operation->format('d/m/Y') }}
                            </td>

                            <td>
                                @if($operation->type === 'vente')
                                    <span class="badge-vente">
                                        Vente
                                    </span>
                                @else
                                    <span class="badge-depense">
                                        Dépense
                                    </span>
                                @endif
                            </td>

                            <td>
                                {{ $operation->produit ?: '—' }}
                            </td>

                            <td class="text-center">
                                {{ $operation->quantite ?? '—' }}
                            </td>

                            <td class="text-right">

                                @if($operation->type === 'vente')

                                    <span class="vente">
                                        +{{ number_format($operation->montant, 0, ',', ' ') }} F
                                    </span>

                                @else

                                    <span class="depense">
                                        -{{ number_format($operation->montant, 0, ',', ' ') }} F
                                    </span>

                                @endif

                            </td>

                        </tr>

                    @endforeach

                </tbody>

            </table>

        @else

            <div class="empty">
                Aucune opération enregistrée sur cette période.
            </div>

        @endif

    </div>


    {{-- ============================================================
         PIED DE PAGE / PUBLICITÉ
    ============================================================= --}}

    <div class="footer">

        <div class="footer-line"></div>

        <div class="footer-content">

            Gestion commerciale simplifiée avec
            <span class="footer-brand">WariGo</span>
            — https://warigo.net

        </div>

    </div>

</body>
</html>