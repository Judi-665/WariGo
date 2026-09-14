@extends('layouts.admin')

@section('title', 'Admin — WariGo')

@section('content')

{{-- ================================================================
     EN-TÊTE
================================================================ --}}
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-4">

    <div>
        <h5 class="fw-bold mb-1">
            Tableau de bord
        </h5>

        <div class="small text-secondary">
            Vue générale de l'activité de WariGo
        </div>
    </div>

    <div class="d-flex gap-2">

        <a
            href="{{ route('admin.abonnements') }}"
            class="btn btn-wari-outline btn-sm"
        >
            <i class="bi bi-credit-card me-1"></i>
            Abonnements
        </a>

        <a
            href="{{ route('admin.activite') }}"
            class="btn btn-wari-primary btn-sm"
        >
            <i class="bi bi-activity me-1"></i>
            Activité
        </a>

    </div>

</div>


{{-- ================================================================
     STATISTIQUES PRINCIPALES
================================================================ --}}
<div class="row g-3 mb-4">

    <div class="col-6 col-md-3">
        <div class="card-wari p-3 h-100">

            <div class="stat-label">
                Total inscrits
            </div>

            <div class="stat-value">
                {{ number_format($stats['total'], 0, ',', ' ') }}
            </div>

            <div class="small text-secondary mt-1">
                Utilisateurs enregistrés
            </div>

        </div>
    </div>


    <div class="col-6 col-md-3">
        <div class="card-wari p-3 h-100">

            <div class="stat-label">
                En période d'essai
            </div>

            <div
                class="stat-value"
                style="color:var(--wari-or);"
            >
                {{ number_format($stats['en_essai'], 0, ',', ' ') }}
            </div>

            <div class="small text-secondary mt-1">
                Essais actuellement actifs
            </div>

        </div>
    </div>


    <div class="col-6 col-md-3">
        <div class="card-wari p-3 h-100">

            <div class="stat-label">
                Abonnés actifs
            </div>

            <div
                class="stat-value"
                style="color:var(--wari-succes);"
            >
                {{ number_format($stats['actifs'], 0, ',', ' ') }}
            </div>

            <div class="small text-secondary mt-1">
                Abonnements actuellement valides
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
                {{ number_format($revenuMois, 0, ',', ' ') }} F
            </div>

            <div class="small text-secondary mt-1">
                Abonnements commencés ce mois
            </div>

        </div>
    </div>

</div>


{{-- ================================================================
     SITUATION DES UTILISATEURS
================================================================ --}}
<div class="row g-3 mb-4">

    <div class="col-md-4">

        <div class="card-wari p-4 h-100">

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
                    <i class="bi bi-person-check fs-5"></i>
                </div>

                <div>

                    <div class="small text-secondary">
                        Clients payants
                    </div>

                    <div class="fw-bold fs-4">
                        {{ $stats['actifs'] }}
                    </div>

                </div>

            </div>

        </div>

    </div>


    <div class="col-md-4">

        <div class="card-wari p-4 h-100">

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
                    <i class="bi bi-hourglass-split fs-5"></i>
                </div>

                <div>

                    <div class="small text-secondary">
                        Utilisateurs en essai
                    </div>

                    <div class="fw-bold fs-4">
                        {{ $stats['en_essai'] }}
                    </div>

                </div>

            </div>

        </div>

    </div>


    <div class="col-md-4">

        <div class="card-wari p-4 h-100">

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
                    <i class="bi bi-person-x fs-5"></i>
                </div>

                <div>

                    <div class="small text-secondary">
                        Accès expirés
                    </div>

                    <div class="fw-bold fs-4">
                        {{ $stats['expires'] }}
                    </div>

                </div>

            </div>

        </div>

    </div>

</div>


{{-- ================================================================
     DERNIERS INSCRITS
================================================================ --}}
<div class="row g-4">

    <div class="col-lg-8">

        <div class="card-wari p-4">

            <div class="d-flex justify-content-between align-items-center mb-3">

                <div>

                    <h6 class="fw-bold mb-1">
                        Derniers inscrits
                    </h6>

                    <div class="small text-secondary">
                        Les derniers utilisateurs ayant créé un compte
                    </div>

                </div>

                <a
                    href="{{ route('admin.utilisateurs') }}"
                    class="btn btn-wari-outline btn-sm"
                >
                    Voir tous
                </a>

            </div>


            @forelse($recents as $u)

                <div
                    class="d-flex justify-content-between align-items-center py-3 border-bottom"
                >

                    <div class="d-flex align-items-center gap-3">

                        <div
                            class="rounded-circle d-flex align-items-center justify-content-center fw-bold"
                            style="
                                width:38px;
                                height:38px;
                                background:rgba(79,70,229,.10);
                                color:var(--wari-indigo);
                            "
                        >
                            {{ strtoupper(substr($u->name, 0, 1)) }}
                        </div>

                        <div>

                            <div class="fw-semibold small">
                                {{ $u->boutique_nom ?? $u->name }}
                            </div>

                            <div class="text-secondary" style="font-size:11px;">
                                {{ $u->email }}
                            </div>

                        </div>

                    </div>


                    <div class="text-end">

                        <div class="small">
                            {{ $u->created_at->format('d/m/Y') }}
                        </div>

                        <div
                            class="text-secondary"
                            style="font-size:11px;"
                        >
                            {{ $u->created_at->format('H:i') }}
                        </div>

                    </div>

                </div>

            @empty

                <div class="text-center text-secondary small py-4">
                    Aucun utilisateur enregistré.
                </div>

            @endforelse

        </div>

    </div>


    {{-- ============================================================
         RACCOURCIS
    ============================================================= --}}
    <div class="col-lg-4">

        <div class="card-wari p-4">

            <h6 class="fw-bold mb-3">
                Administration
            </h6>


            <a
                href="{{ route('admin.utilisateurs') }}"
                class="d-flex align-items-center gap-3 text-decoration-none py-3 border-bottom"
            >

                <i
                    class="bi bi-people fs-5"
                    style="color:var(--wari-indigo);"
                ></i>

                <div>

                    <div class="fw-semibold small text-dark">
                        Utilisateurs
                    </div>

                    <div class="text-secondary" style="font-size:11px;">
                        Rechercher et suivre les comptes
                    </div>

                </div>

            </a>


            <a
                href="{{ route('admin.abonnements') }}"
                class="d-flex align-items-center gap-3 text-decoration-none py-3 border-bottom"
            >

                <i
                    class="bi bi-credit-card fs-5"
                    style="color:var(--wari-succes);"
                ></i>

                <div>

                    <div class="fw-semibold small text-dark">
                        Abonnements
                    </div>

                    <div class="text-secondary" style="font-size:11px;">
                        Revenus et formules vendues
                    </div>

                </div>

            </a>


            <a
                href="{{ route('admin.activite') }}"
                class="d-flex align-items-center gap-3 text-decoration-none py-3"
            >

                <i
                    class="bi bi-bar-chart-line fs-5"
                    style="color:var(--wari-or);"
                ></i>

                <div>

                    <div class="fw-semibold small text-dark">
                        Activité WariGo
                    </div>

                    <div class="text-secondary" style="font-size:11px;">
                        Ventes, factures, PDF et IA
                    </div>

                </div>

            </a>

        </div>

    </div>

</div>

@endsection