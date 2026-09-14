@extends('layouts.admin')

@section('title', 'Admin — Activité — WariGo')

@section('content')

{{-- ================================================================
     EN-TÊTE
================================================================ --}}
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-4">

    <div>

        <h5 class="fw-bold mb-1">
            Activité WariGo
        </h5>

        <div class="small text-secondary">
            Suivez l'utilisation réelle des fonctionnalités de la plateforme.
        </div>

    </div>


    <a
        href="{{ route('admin.dashboard') }}"
        class="btn btn-wari-outline btn-sm"
    >
        <i class="bi bi-arrow-left me-1"></i>
        Tableau de bord
    </a>

</div>



{{-- ================================================================
     VUE GLOBALE
================================================================ --}}
<div class="row g-3 mb-4">


    {{-- UTILISATEURS ACTIFS --}}
    <div class="col-6 col-md-3">

        <div class="card-wari p-3 h-100">

            <div class="stat-label">
                Utilisateurs actifs
            </div>

            <div
                class="stat-value"
                style="color:var(--wari-succes);"
            >
                {{ number_format($utilisateursActifs, 0, ',', ' ') }}
            </div>

            <div class="small text-secondary mt-1">
                Ont utilisé WariGo
            </div>

        </div>

    </div>


    {{-- OPERATIONS --}}
    <div class="col-6 col-md-3">

        <div class="card-wari p-3 h-100">

            <div class="stat-label">
                Opérations
            </div>

            <div class="stat-value">
                {{ number_format($stats['operations'], 0, ',', ' ') }}
            </div>

            <div class="small text-secondary mt-1">
                Opérations confirmées
            </div>

        </div>

    </div>


    {{-- FACTURES --}}
    <div class="col-6 col-md-3">

        <div class="card-wari p-3 h-100">

            <div
                class="stat-label"
            >
                Factures
            </div>

            <div
                class="stat-value"
                style="color:var(--wari-indigo);"
            >
                {{ number_format($stats['factures'], 0, ',', ' ') }}
            </div>

            <div class="small text-secondary mt-1">
                Factures créées
            </div>

        </div>

    </div>


    {{-- PDF --}}
    <div class="col-6 col-md-3">

        <div class="card-wari p-3 h-100">

            <div class="stat-label">
                Bilans PDF
            </div>

            <div
                class="stat-value"
                style="color:var(--wari-or);"
            >
                {{ number_format($stats['pdf'], 0, ',', ' ') }}
            </div>

            <div class="small text-secondary mt-1">
                Bilans générés
            </div>

        </div>

    </div>

</div>



{{-- ================================================================
     UTILISATION DES SERVICES
================================================================ --}}
<div class="card-wari p-4 mb-4">

    <div class="mb-4">

        <h6 class="fw-bold mb-1">
            Utilisation des services
        </h6>

        <div class="small text-secondary">
            Les fonctionnalités les plus utilisées sur WariGo.
        </div>

    </div>


    <div class="row g-3">


        {{-- VENTES --}}
        <div class="col-md-6 col-lg-3">

            <div
                class="border rounded-4 p-3 h-100"
                style="border-color:var(--wari-line)!important;"
            >

                <div class="d-flex align-items-center gap-3">

                    <div
                        class="rounded-3 d-flex align-items-center justify-content-center"
                        style="
                            width:42px;
                            height:42px;
                            background:rgba(62,124,89,.12);
                            color:var(--wari-succes);
                        "
                    >
                        <i class="bi bi-cart-check fs-5"></i>
                    </div>

                    <div>

                        <div class="small text-secondary">
                            Ventes
                        </div>

                        <div class="fw-bold fs-4">
                            {{ number_format($stats['ventes'], 0, ',', ' ') }}
                        </div>

                    </div>

                </div>

                <div class="small text-secondary mt-3">
                    Ventes enregistrées
                </div>

            </div>

        </div>



        {{-- DEPENSES --}}
        <div class="col-md-6 col-lg-3">

            <div
                class="border rounded-4 p-3 h-100"
                style="border-color:var(--wari-line)!important;"
            >

                <div class="d-flex align-items-center gap-3">

                    <div
                        class="rounded-3 d-flex align-items-center justify-content-center"
                        style="
                            width:42px;
                            height:42px;
                            background:rgba(168,72,46,.12);
                            color:var(--wari-terre);
                        "
                    >
                        <i class="bi bi-wallet2 fs-5"></i>
                    </div>

                    <div>

                        <div class="small text-secondary">
                            Dépenses
                        </div>

                        <div class="fw-bold fs-4">
                            {{ number_format($stats['depenses'], 0, ',', ' ') }}
                        </div>

                    </div>

                </div>

                <div class="small text-secondary mt-3">
                    Dépenses enregistrées
                </div>

            </div>

        </div>



        {{-- WariGo AI --}}
        <div class="col-md-6 col-lg-3">

            <div
                class="border rounded-4 p-3 h-100"
                style="border-color:var(--wari-line)!important;"
            >

                <div class="d-flex align-items-center gap-3">

                    <div
                        class="rounded-3 d-flex align-items-center justify-content-center"
                        style="
                            width:42px;
                            height:42px;
                            background:rgba(227,162,60,.12);
                            color:var(--wari-or);
                        "
                    >
                        <i class="bi bi-robot fs-5"></i>
                    </div>

                    <div>

                        <div class="small text-secondary">
                            WariGo AI
                        </div>

                        <div class="fw-bold fs-4">
                            {{ number_format($stats['operations_ia'], 0, ',', ' ') }}
                        </div>

                    </div>

                </div>

                <div class="small text-secondary mt-3">
                    Opérations confirmées par l'IA
                </div>

            </div>

        </div>



        {{-- SAISIE MANUELLE --}}
        <div class="col-md-6 col-lg-3">

            <div
                class="border rounded-4 p-3 h-100"
                style="border-color:var(--wari-line)!important;"
            >

                <div class="d-flex align-items-center gap-3">

                    <div
                        class="rounded-3 d-flex align-items-center justify-content-center"
                        style="
                            width:42px;
                            height:42px;
                            background:rgba(79,70,229,.10);
                            color:var(--wari-indigo);
                        "
                    >
                        <i class="bi bi-pencil-square fs-5"></i>
                    </div>

                    <div>

                        <div class="small text-secondary">
                            Saisie manuelle
                        </div>

                        <div class="fw-bold fs-4">
                            {{ number_format($stats['operations_manuelles'], 0, ',', ' ') }}
                        </div>

                    </div>

                </div>

                <div class="small text-secondary mt-3">
                    Opérations saisies manuellement
                </div>

            </div>

        </div>

    </div>

</div>



{{-- ================================================================
     ENGAGEMENT
================================================================ --}}
<div class="card-wari p-4 mb-4">

    <div class="mb-4">

        <h6 class="fw-bold mb-1">
            Engagement des utilisateurs
        </h6>

        <div class="small text-secondary">
            Nombre d'utilisateurs ayant réellement utilisé chaque service.
        </div>

    </div>


    <div class="row g-3">


        {{-- OPERATIONS --}}
        <div class="col-6 col-lg-3">

            <div class="p-3 rounded-4 bg-light h-100">

                <div class="small text-secondary mb-1">
                    Gestion d'activité
                </div>

                <div class="fw-bold fs-3">
                    {{ number_format($utilisateursActifs, 0, ',', ' ') }}
                </div>

                <div class="small text-secondary">
                    utilisateurs
                </div>

            </div>

        </div>


        {{-- FACTURES --}}
        <div class="col-6 col-lg-3">

            <div class="p-3 rounded-4 bg-light h-100">

                <div class="small text-secondary mb-1">
                    Facturation
                </div>

                <div class="fw-bold fs-3">
                    {{ number_format($utilisateursFactures, 0, ',', ' ') }}
                </div>

                <div class="small text-secondary">
                    utilisateurs
                </div>

            </div>

        </div>


        {{-- IA --}}
        <div class="col-6 col-lg-3">

            <div class="p-3 rounded-4 bg-light h-100">

                <div class="small text-secondary mb-1">
                    WariGo AI
                </div>

                <div class="fw-bold fs-3">
                    {{ number_format($utilisateursIA, 0, ',', ' ') }}
                </div>

                <div class="small text-secondary">
                    utilisateurs
                </div>

            </div>

        </div>


        {{-- PDF --}}
        <div class="col-6 col-lg-3">

            <div class="p-3 rounded-4 bg-light h-100">

                <div class="small text-secondary mb-1">
                    Bilans PDF
                </div>

                <div class="fw-bold fs-3">
                    {{ number_format($utilisateursPDF, 0, ',', ' ') }}
                </div>

                <div class="small text-secondary">
                    utilisateurs
                </div>

            </div>

        </div>

    </div>

</div>



{{-- ================================================================
     UTILISATION PAR UTILISATEUR
================================================================ --}}
<div class="card-wari p-4">

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-4">

        <div>

            <h6 class="fw-bold mb-1">
                Utilisation par utilisateur
            </h6>

            <div class="small text-secondary">
                Vue synthétique de l'utilisation des services.
            </div>

        </div>

        <span class="small text-secondary">
            {{ $utilisateurs->total() }} utilisateur(s)
        </span>

    </div>


    <div class="table-responsive">

        <table class="table table-sm align-middle">

            <thead>

                <tr class="text-secondary small">

                    <th>Utilisateur</th>

                    <th class="text-center">
                        Activité
                    </th>

                    <th class="text-center">
                        Ventes
                    </th>

                    <th class="text-center">
                        Dépenses
                    </th>

                    <th class="text-center">
                        Factures
                    </th>

                    <th class="text-center">
                        IA
                    </th>

                </tr>

            </thead>


            <tbody>

                @forelse($utilisateurs as $u)

                    @php

                        $totalActivite =
                            $u->operations_count +
                            $u->factures_count;

                    @endphp


                    <tr>

                        {{-- UTILISATEUR --}}
                        <td>

                            <div class="fw-semibold small">
                                {{ $u->boutique_nom ?? $u->name }}
                            </div>

                            @if($u->boutique_nom)

                                <div
                                    class="text-secondary"
                                    style="font-size:11px;"
                                >
                                    {{ $u->name }}
                                </div>

                            @endif

                        </td>


                        {{-- ACTIVITE --}}
                        <td class="text-center">

                            @if($totalActivite >= 20)

                                <span
                                    class="badge rounded-pill"
                                    style="
                                        background:rgba(62,124,89,.15);
                                        color:var(--wari-succes);
                                    "
                                >
                                    Active
                                </span>

                            @elseif($totalActivite > 0)

                                <span
                                    class="badge rounded-pill"
                                    style="
                                        background:rgba(227,162,60,.15);
                                        color:var(--wari-or);
                                    "
                                >
                                    Faible
                                </span>

                            @else

                                <span
                                    class="badge rounded-pill text-bg-light"
                                >
                                    Inactive
                                </span>

                            @endif

                        </td>


                        {{-- VENTES --}}
                        <td class="text-center small">

                            {{ number_format(
                                $u->ventes_count,
                                0,
                                ',',
                                ' '
                            ) }}

                        </td>


                        {{-- DEPENSES --}}
                        <td class="text-center small">

                            {{ number_format(
                                $u->depenses_count,
                                0,
                                ',',
                                ' '
                            ) }}

                        </td>


                        {{-- FACTURES --}}
                        <td class="text-center small">

                            {{ number_format(
                                $u->factures_count,
                                0,
                                ',',
                                ' '
                            ) }}

                        </td>


                        {{-- IA --}}
                        <td class="text-center">

                            @if($u->operations_ia_count > 0)

                                <span
                                    class="badge rounded-pill"
                                    style="
                                        background:rgba(227,162,60,.15);
                                        color:var(--wari-or);
                                    "
                                >
                                    <i class="bi bi-robot me-1"></i>
                                    Oui
                                </span>

                            @else

                                <span class="text-secondary small">
                                    —
                                </span>

                            @endif

                        </td>

                    </tr>


                @empty

                    <tr>

                        <td
                            colspan="6"
                            class="text-center text-secondary small py-5"
                        >

                            <i class="bi bi-bar-chart fs-3 d-block mb-2"></i>

                            Aucune activité utilisateur pour le moment.

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>


    {{-- PAGINATION --}}
    @if($utilisateurs->hasPages())

        <div class="mt-4">

            {{ $utilisateurs->links() }}

        </div>

    @endif

</div>





@endsection