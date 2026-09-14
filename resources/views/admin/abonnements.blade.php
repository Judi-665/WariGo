@extends('layouts.admin')

@section('title', 'Admin — Abonnements — WariGo')

@section('content')

{{-- ================================================================
     EN-TÊTE
================================================================ --}}
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-4">

    <div>

        <h5 class="fw-bold mb-1">
            Abonnements
        </h5>

        <div class="small text-secondary">
            Suivi des abonnements et des revenus de WariGo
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
     STATISTIQUES
================================================================ --}}
<div class="row g-3 mb-4">

    <div class="col-6 col-md-3">

        <div class="card-wari p-3 h-100">

            <div class="stat-label">
                Total abonnements
            </div>

            <div class="stat-value">
                {{ number_format($stats['total'], 0, ',', ' ') }}
            </div>

        </div>

    </div>


    <div class="col-6 col-md-3">

        <div class="card-wari p-3 h-100">

            <div class="stat-label">
                Actifs
            </div>

            <div
                class="stat-value"
                style="color:var(--wari-succes);"
            >
                {{ number_format($stats['actifs'], 0, ',', ' ') }}
            </div>

        </div>

    </div>


    <div class="col-6 col-md-3">

        <div class="card-wari p-3 h-100">

            <div class="stat-label">
                Revenus ce mois
            </div>

            <div
                class="stat-value"
                style="color:var(--wari-indigo);"
            >
                {{ number_format($stats['revenu_mois'], 0, ',', ' ') }} F
            </div>

        </div>

    </div>


    <div class="col-6 col-md-3">

        <div class="card-wari p-3 h-100">

            <div class="stat-label">
                Revenus cumulés
            </div>

            <div
                class="stat-value"
                style="color:var(--wari-or);"
            >
                {{ number_format($stats['revenu_total'], 0, ',', ' ') }} F
            </div>

        </div>

    </div>

</div>


{{-- ================================================================
     RÉPARTITION DES OFFRES
================================================================ --}}
<div class="card-wari p-4 mb-4">

    <div class="mb-3">

        <h6 class="fw-bold mb-1">
            Répartition des formules
        </h6>

        <div class="small text-secondary">
            Nombre d'abonnements enregistrés par formule
        </div>

    </div>


    <div class="row g-3">

        <div class="col-6 col-md-3">

            <div
                class="border rounded-3 p-3 text-center"
                style="border-color:var(--wari-line)!important;"
            >

                <div class="small text-secondary">
                    Hebdomadaire
                </div>

                <div
                    class="fw-bold fs-4 mt-1"
                    style="color:var(--wari-indigo);"
                >
                    {{ $stats['hebdo'] }}
                </div>

                <div class="small text-secondary">
                    600 F
                </div>

            </div>

        </div>


        <div class="col-6 col-md-3">

            <div
                class="border rounded-3 p-3 text-center"
                style="border-color:var(--wari-line)!important;"
            >

                <div class="small text-secondary">
                    15 jours
                </div>

                <div
                    class="fw-bold fs-4 mt-1"
                    style="color:var(--wari-indigo);"
                >
                    {{ $stats['15j'] }}
                </div>

                <div class="small text-secondary">
                    900 F
                </div>

            </div>

        </div>


        <div class="col-6 col-md-3">

            <div
                class="border rounded-3 p-3 text-center"
                style="
                    border-color:var(--wari-indigo)!important;
                    background:rgba(79,70,229,.04);
                "
            >

                <div class="small text-secondary">
                    Mensuel
                </div>

                <div
                    class="fw-bold fs-4 mt-1"
                    style="color:var(--wari-indigo);"
                >
                    {{ $stats['mensuel'] }}
                </div>

                <div class="small text-secondary">
                    1 650 F
                </div>

            </div>

        </div>


        <div class="col-6 col-md-3">

            <div
                class="border rounded-3 p-3 text-center"
                style="border-color:var(--wari-line)!important;"
            >

                <div class="small text-secondary">
                    3 mois
                </div>

                <div
                    class="fw-bold fs-4 mt-1"
                    style="color:var(--wari-indigo);"
                >
                    {{ $stats['3mois'] }}
                </div>

                <div class="small text-secondary">
                    4 500 F
                </div>

            </div>

        </div>

    </div>

</div>


{{-- ================================================================
     RECHERCHE
================================================================ --}}
<div class="card-wari p-4">

    <div class="d-flex flex-column flex-md-row justify-content-between gap-3 mb-3">

        <div>

            <h6 class="fw-bold mb-1">
                Historique des abonnements
            </h6>

            <div class="small text-secondary">
                Consultez les abonnements enregistrés sur WariGo.
            </div>

        </div>


        <form
            method="GET"
            class="d-flex gap-2"
        >

            <input
                type="text"
                name="q"
                value="{{ $recherche }}"
                class="form-control form-control-sm"
                style="min-width:260px;"
                placeholder="Nom, boutique, email, téléphone..."
            >

            <button
                type="submit"
                class="btn btn-wari-primary btn-sm"
            >
                <i class="bi bi-search"></i>
            </button>

        </form>

    </div>


    {{-- ============================================================
         TABLEAU
    ============================================================= --}}
    <div class="table-responsive">

        <table class="table table-sm align-middle">

            <thead>

                <tr class="text-secondary small">

                    <th>Client</th>

                    <th>Formule</th>

                    <th>Montant</th>

                    <th>Début</th>

                    <th>Expiration</th>

                    <th>Statut</th>

                </tr>

            </thead>


            <tbody>

                @forelse($abonnements as $abonnement)

                    @php

                        $actif =
                            $abonnement->statut === 'actif'
                            && $abonnement->expire_le
                            && $abonnement->expire_le->isFuture();

                    @endphp


                    <tr>

                        <td class="small">

                            <div class="fw-semibold">

                                {{ $abonnement->user?->boutique_nom
                                    ?? $abonnement->user?->name
                                    ?? 'Utilisateur supprimé' }}

                            </div>

                            <div
                                class="text-secondary"
                                style="font-size:11px;"
                            >
                                {{ $abonnement->user?->email ?? '—' }}
                            </div>

                        </td>


                        <td class="small">

                            @switch($abonnement->type)

                                @case('hebdo')
                                    <span class="fw-semibold">
                                        Hebdomadaire
                                    </span>
                                    @break

                                @case('15j')
                                    <span class="fw-semibold">
                                        15 jours
                                    </span>
                                    @break

                                @case('mensuel')
                                    <span class="fw-semibold">
                                        Mensuel
                                    </span>
                                    @break

                                @case('3mois')
                                    <span class="fw-semibold">
                                        3 mois
                                    </span>
                                    @break

                                @default
                                    {{ $abonnement->type }}

                            @endswitch

                        </td>


                        <td class="small fw-semibold">

                            {{ number_format(
                                $abonnement->montant ?? 0,
                                0,
                                ',',
                                ' '
                            ) }} F

                        </td>


                        <td class="small">

                            {{ $abonnement->debute_le?->format('d/m/Y') ?? '—' }}

                        </td>


                        <td class="small">

                            {{ $abonnement->expire_le?->format('d/m/Y') ?? '—' }}

                        </td>


                        <td class="small">

                            @if($actif)

                                <span
                                    class="badge rounded-pill"
                                    style="
                                        background:rgba(62,124,89,.15);
                                        color:var(--wari-succes);
                                    "
                                >
                                    Actif
                                </span>

                            @else

                                <span
                                    class="badge rounded-pill"
                                    style="
                                        background:rgba(168,72,46,.15);
                                        color:var(--wari-terre);
                                    "
                                >
                                    Expiré
                                </span>

                            @endif

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td
                            colspan="6"
                            class="text-center text-secondary small py-4"
                        >
                            Aucun abonnement trouvé.

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>


    <div class="mt-3">

        {{ $abonnements->links() }}

    </div>

</div>

@endsection