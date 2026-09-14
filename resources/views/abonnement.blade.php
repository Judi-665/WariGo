@extends('layouts.app')

@section('title', 'Abonnement — WariGo')

@section('content')

@if (session('status'))
    <div class="alert alert-warning py-2 small">
        {{ session('status') }}
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-danger py-2 small">
        {{ $errors->first() }}
    </div>
@endif


@php
    $abonnementActif = $user?->abonnementActif()->first();
    $dateExpiration = $user?->dateExpirationActuelle();
@endphp


{{-- ================================================================
     1. ACTIVATION + STATUT
================================================================ --}}
<div class="row justify-content-center g-4 mb-5">

    {{-- ============================================================
         ACTIVATION
    ============================================================= --}}
    <div class="col-lg-6">

        <div
            class="card-wari p-4 p-md-5 h-100"
            style="
                border:2px solid rgba(79,70,229,.15);
                box-shadow:0 8px 30px rgba(79,70,229,.08);
            "
        >

            <div class="text-center mb-4">

                <div
                    class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3"
                    style="
                        width:58px;
                        height:58px;
                        background:rgba(79,70,229,.10);
                        color:var(--wari-indigo);
                        font-size:1.4rem;
                    "
                >
                    <i class="bi bi-key"></i>
                </div>

                <h4 class="fw-bold mb-2">
                    Activez votre abonnement
                </h4>

                <p class="text-secondary small mb-0">
                    Vous avez déjà effectué votre paiement ?
                    Entrez votre clé d'activation pour commencer à utiliser
                    les services WariGo.
                </p>

            </div>


            <form
                method="POST"
                action="{{ route('abonnement.activer') }}"
            >

                @csrf

                <div class="mb-3">

                    <label
                        for="licence_key"
                        class="form-label small fw-semibold"
                    >
                        Clé d'activation
                    </label>

                    <input
                        type="text"
                        id="licence_key"
                        name="licence_key"
                        class="form-control form-control-lg"
                        placeholder="Ex : ABC-123-XYZ-789"
                        autocomplete="off"
                        required
                    >

                </div>


                <button
                    type="submit"
                    class="btn btn-wari-primary btn-lg w-100"
                >
                    <i class="bi bi-check-circle me-2"></i>
                    Activer mon abonnement
                </button>

            </form>


            <div class="text-center mt-3">

                <span class="small text-secondary">
                    Vous n'avez pas encore de clé ?
                    Choisissez une offre ci-dessous.
                </span>

            </div>

        </div>

    </div>



    {{-- ============================================================
         STATUT
    ============================================================= --}}
    <div class="col-lg-6">

        <div
            class="card-wari p-4 p-md-5 h-100"
            style="
                background:
                    linear-gradient(
                        145deg,
                        rgba(79,70,229,.06),
                        #ffffff
                    );
            "
        >

            <div class="d-flex align-items-center gap-3 mb-4">

                <div
                    class="d-flex align-items-center justify-content-center rounded-3"
                    style="
                        width:48px;
                        height:48px;
                        background:rgba(79,70,229,.10);
                        color:var(--wari-indigo);
                        font-size:1.2rem;
                    "
                >
                    <i class="bi bi-person-check"></i>
                </div>

                <div>

                    <div
                        class="small fw-semibold"
                        style="color:var(--wari-indigo);"
                    >
                        MON ABONNEMENT
                    </div>

                    <h5 class="fw-bold mb-0">
                        Statut de mon compte
                    </h5>

                </div>

            </div>


            @if($abonnementActif)

                {{-- =================================================
                     ABONNEMENT ACTIF
                ================================================== --}}
                <div
                    class="rounded-4 p-4"
                    style="
                        background:rgba(25,135,84,.08);
                        border:1px solid rgba(25,135,84,.20);
                    "
                >

                    <div class="d-flex align-items-center gap-2 mb-3">

                        <i
                            class="bi bi-check-circle-fill text-success"
                            style="font-size:1.3rem;"
                        ></i>

                        <div class="text-success fw-bold">
                            Abonnement actif
                        </div>

                    </div>


                    <div class="row g-3">

                        <div class="col-6">

                            <div class="small text-secondary">
                                Offre
                            </div>

                            <div class="fw-bold">
                                {{ ucfirst($abonnementActif->type) }}
                            </div>

                        </div>


                        <div class="col-6">

                            <div class="small text-secondary">
                                Montant
                            </div>

                            <div class="fw-bold">
                                {{ number_format($abonnementActif->montant, 0, ',', ' ') }} F
                            </div>

                        </div>


                        <div class="col-6">

                            <div class="small text-secondary">
                                Début
                            </div>

                            <div class="fw-semibold small">
                                {{ $abonnementActif->debute_le?->translatedFormat('d/m/Y') ?? '—' }}
                            </div>

                        </div>


                        <div class="col-6">

                            <div class="small text-secondary">
                                Expiration
                            </div>

                            <div class="fw-bold text-success">
                                {{ $dateExpiration?->translatedFormat('d/m/Y') ?? '—' }}
                            </div>

                        </div>

                    </div>

                </div>

            @else

                {{-- =================================================
                     AUCUN ABONNEMENT
                ================================================== --}}
                <div
                    class="rounded-4 p-4"
                    style="
                        background:#f8f9fa;
                        border:1px solid var(--wari-line);
                    "
                >

                    <div class="d-flex align-items-center gap-2 mb-3">

                        <i
                            class="bi bi-exclamation-circle"
                            style="
                                color:#6c757d;
                                font-size:1.3rem;
                            "
                        ></i>

                        <div class="fw-bold text-secondary">
                            Aucun abonnement actif
                        </div>

                    </div>

                    <p class="small text-secondary mb-3">
                        Votre compte ne possède actuellement aucun
                        abonnement actif.
                    </p>

                    <div class="small text-secondary">
                        Choisissez une formule ci-dessous pour accéder
                        aux services WariGo soumis à abonnement.
                    </div>

                </div>

            @endif


            {{-- Petit rappel --}}
            <div class="mt-4 small text-secondary">

                <i class="bi bi-shield-check me-1"></i>

                Votre abonnement vous permet d'utiliser les fonctionnalités
                disponibles pendant toute sa période de validité.

            </div>

        </div>

    </div>

</div>



{{-- ================================================================
     2. OFFRES D'ABONNEMENT
================================================================ --}}
<div class="mb-5">

    <div class="text-center mb-4">

        <div
            class="small fw-bold mb-1"
            style="color:var(--wari-indigo);"
        >
            NOS OFFRES
        </div>

        <h3 class="fw-bold mb-2">
            Choisissez votre formule
        </h3>

        <p
            class="text-secondary small mx-auto mb-0"
            style="max-width:680px;"
        >
            Chaque formule vous donne accès aux outils essentiels
            pour gérer votre activité avec WariGo.
        </p>

    </div>


    <div class="row row-cols-1 row-cols-md-2 g-4">


        {{-- =========================================================
             HEBDOMADAIRE
        ========================================================== --}}
        <div class="col">

            <div
                class="card-wari p-4 h-100"
                style="
                    border:1px solid var(--wari-line);
                "
            >

                <div class="d-flex justify-content-between align-items-start">

                    <div>

                        <div class="small fw-semibold text-secondary">
                            Hebdomadaire
                        </div>

                        <div
                            class="fw-bold mt-1"
                            style="
                                color:var(--wari-indigo);
                                font-size:1.8rem;
                            "
                        >
                            600 F
                        </div>

                    </div>

                    <span class="badge text-bg-light">
                        7 jours
                    </span>

                </div>


                <p class="small text-secondary mt-3 mb-3">
                    Une formule courte pour commencer à gérer votre
                    activité avec WariGo.
                </p>


                <hr>


                <div class="small">

                    <div class="fw-semibold mb-2">
                        Ce que vous obtenez
                    </div>

                    <div class="d-flex justify-content-between py-1">
                        <span>Ventes</span>
                        <strong>✓</strong>
                    </div>

                    <div class="d-flex justify-content-between py-1">
                        <span>Dépenses</span>
                        <strong>✓</strong>
                    </div>

                    <div class="d-flex justify-content-between py-1">
                        <span>WariGo AI</span>
                        <strong>✓</strong>
                    </div>

                    <div class="d-flex justify-content-between py-1">
                        <span>Factures</span>
                        <strong>5</strong>
                    </div>

                    <div class="d-flex justify-content-between py-1">
                        <span>Bilans PDF</span>
                        <strong>10</strong>
                    </div>

                </div>


                <a
                    href="https://hdtavlqm.mychariow.com/prd_b5efsx4d"
                    target="_blank"
                    rel="noopener"
                    class="btn btn-wari-primary w-100 mt-4"
                >
                    Acheter cette offre
                </a>

            </div>

        </div>



        {{-- =========================================================
             15 JOURS
        ========================================================== --}}
        <div class="col">

            <div
                class="card-wari p-4 h-100"
                style="
                    border:1px solid var(--wari-line);
                "
            >

                <div class="d-flex justify-content-between align-items-start">

                    <div>

                        <div class="small fw-semibold text-secondary">
                            15 jours
                        </div>

                        <div
                            class="fw-bold mt-1"
                            style="
                                color:var(--wari-indigo);
                                font-size:1.8rem;
                            "
                        >
                            900 F
                        </div>

                    </div>

                    <span class="badge text-bg-light">
                        15 jours
                    </span>

                </div>


                <p class="small text-secondary mt-3 mb-3">
                    Une formule intermédiaire pour utiliser WariGo
                    pendant deux semaines.
                </p>


                <hr>


                <div class="small">

                    <div class="fw-semibold mb-2">
                        Ce que vous obtenez
                    </div>

                    <div class="d-flex justify-content-between py-1">
                        <span>Ventes</span>
                        <strong>✓</strong>
                    </div>

                    <div class="d-flex justify-content-between py-1">
                        <span>Dépenses</span>
                        <strong>✓</strong>
                    </div>

                    <div class="d-flex justify-content-between py-1">
                        <span>WariGo AI</span>
                        <strong>✓</strong>
                    </div>

                    <div class="d-flex justify-content-between py-1">
                        <span>Factures</span>
                        <strong>10</strong>
                    </div>

                    <div class="d-flex justify-content-between py-1">
                        <span>Bilans PDF</span>
                        <strong>20</strong>
                    </div>

                </div>


                <a
                    href="https://hdtavlqm.mychariow.com/prd_1wnkv2n0"
                    target="_blank"
                    rel="noopener"
                    class="btn btn-wari-primary w-100 mt-4"
                >
                    Acheter cette offre
                </a>

            </div>

        </div>



        {{-- =========================================================
             MENSUEL
        ========================================================== --}}
        <div class="col">

            <div
                class="card-wari p-4 h-100 position-relative"
                style="
                    border:2px solid var(--wari-indigo);
                    background:
                        linear-gradient(
                            145deg,
                            rgba(79,70,229,.08),
                            #ffffff 60%
                        );
                    box-shadow:0 8px 30px rgba(79,70,229,.14);
                "
            >

                <div
                    class="position-absolute top-0 start-50 translate-middle
                           px-3 py-1 rounded-pill small fw-bold"
                    style="
                        background:var(--wari-indigo);
                        color:#fff;
                        white-space:nowrap;
                    "
                >
                    RECOMMANDÉ
                </div>


                <div class="d-flex justify-content-between align-items-start mt-2">

                    <div>

                        <div class="small fw-semibold">
                            Mensuel
                        </div>

                        <div
                            class="fw-bold mt-1"
                            style="
                                color:var(--wari-indigo);
                                font-size:2rem;
                            "
                        >
                            1 650 F
                        </div>

                    </div>

                    <span
                        class="badge"
                        style="
                            background:rgba(79,70,229,.10);
                            color:var(--wari-indigo);
                        "
                    >
                        30 jours
                    </span>

                </div>


                <p class="small text-secondary mt-3 mb-3">
                    L'offre idéale pour utiliser WariGo régulièrement
                    et garder votre activité sous contrôle.
                </p>


                <hr>


                <div class="small">

                    <div class="fw-semibold mb-2">
                        Ce que vous obtenez
                    </div>

                    <div class="d-flex justify-content-between py-1">
                        <span>Ventes</span>
                        <strong>✓</strong>
                    </div>

                    <div class="d-flex justify-content-between py-1">
                        <span>Dépenses</span>
                        <strong>✓</strong>
                    </div>

                    <div class="d-flex justify-content-between py-1">
                        <span>WariGo AI</span>
                        <strong>✓</strong>
                    </div>

                    <div class="d-flex justify-content-between py-1">
                        <span>Factures</span>
                        <strong>30</strong>
                    </div>

                    <div class="d-flex justify-content-between py-1">
                        <span>Bilans PDF</span>
                        <strong>40</strong>
                    </div>

                </div>


                <a
                    href="https://hdtavlqm.mychariow.com/prd_pyxp1k18"
                    target="_blank"
                    rel="noopener"
                    class="btn btn-wari-primary w-100 mt-4"
                >
                    Acheter l'offre mensuelle
                </a>

            </div>

        </div>



        {{-- =========================================================
             3 MOIS
        ========================================================== --}}
        <div class="col">

            <div
                class="card-wari p-4 h-100"
                style="
                    border:1px solid var(--wari-line);
                "
            >

                <div class="d-flex justify-content-between align-items-start">

                    <div>

                        <div class="small fw-semibold text-secondary">
                            3 mois
                        </div>

                        <div
                            class="fw-bold mt-1"
                            style="
                                color:var(--wari-indigo);
                                font-size:1.8rem;
                            "
                        >
                            4 500 F
                        </div>

                    </div>

                    <span
                        class="badge"
                        style="
                            background:#f3f4f6;
                            color:#374151;
                        "
                    >
                        90 jours
                    </span>

                </div>


                <p class="small text-secondary mt-3 mb-3">
                    Une formule longue durée pour utiliser WariGo
                    pendant trois mois sans renouvellement mensuel.
                </p>


                <hr>


                <div class="small">

                    <div class="fw-semibold mb-2">
                        Ce que vous obtenez
                    </div>

                    <div class="d-flex justify-content-between py-1">
                        <span>Ventes</span>
                        <strong>✓</strong>
                    </div>

                    <div class="d-flex justify-content-between py-1">
                        <span>Dépenses</span>
                        <strong>✓</strong>
                    </div>

                    <div class="d-flex justify-content-between py-1">
                        <span>WariGo AI</span>
                        <strong>✓</strong>
                    </div>

                    <div class="d-flex justify-content-between py-1">
                        <span>Factures</span>
                        <strong>120</strong>
                    </div>

                    <div class="d-flex justify-content-between py-1">
                        <span>Bilans PDF</span>
                        <strong>120</strong>
                    </div>

                </div>


                <a
                    href="https://hdtavlqm.mychariow.com/prd_rijheqip"
                    target="_blank"
                    rel="noopener"
                    class="btn btn-wari-primary w-100 mt-4"
                >
                    Acheter cette offre
                </a>

            </div>

        </div>

    </div>


    <div class="text-center mt-4">

        <p class="small text-secondary mb-0">
            Après votre paiement, vous recevrez une clé d'activation
            à saisir dans votre espace WariGo.
        </p>

    </div>

</div>



{{-- ================================================================
     3. SERVICES WARIGO
================================================================ --}}
<div
    class="card-wari p-4 p-md-5 mb-5"
    style="
        background:
            linear-gradient(
                135deg,
                rgba(79,70,229,.06),
                rgba(255,255,255,.95)
            );
    "
>

    <div class="text-center mb-4">

        <div
            class="small fw-bold mb-1"
            style="color:var(--wari-indigo);"
        >
            TOUT CE QUE WARIGO VOUS APPORTE
        </div>

        <h4 class="fw-bold mb-2">
            Plus qu'un simple carnet de comptes
        </h4>

        <p class="text-secondary small mx-auto mb-0" style="max-width:680px;">
            WariGo rassemble les outils dont vous avez besoin pour
            enregistrer, suivre et comprendre votre activité.
        </p>

    </div>


    <div class="row g-3">


        {{-- VENTES --}}
        <div class="col-md-6 col-lg-4">

            <div
                class="p-4 rounded-4 h-100"
                style="
                    background:#fff;
                    border:1px solid var(--wari-line);
                "
            >

                <i
                    class="bi bi-cart-check"
                    style="
                        color:var(--wari-indigo);
                        font-size:1.7rem;
                    "
                ></i>

                <h6 class="fw-bold mt-3 mb-2">
                    Enregistrement des ventes
                </h6>

                <p class="small text-secondary mb-0">
                    Enregistrez vos ventes rapidement et gardez
                    une trace de vos recettes.
                </p>

            </div>

        </div>


        {{-- DEPENSES --}}
        <div class="col-md-6 col-lg-4">

            <div
                class="p-4 rounded-4 h-100"
                style="
                    background:#fff;
                    border:1px solid var(--wari-line);
                "
            >

                <i
                    class="bi bi-wallet2"
                    style="
                        color:var(--wari-indigo);
                        font-size:1.7rem;
                    "
                ></i>

                <h6 class="fw-bold mt-3 mb-2">
                    Suivi des dépenses
                </h6>

                <p class="small text-secondary mb-0">
                    Enregistrez vos dépenses et identifiez plus facilement
                    les sorties d'argent de votre activité.
                </p>

            </div>

        </div>


        {{-- FACTURES --}}
        <div class="col-md-6 col-lg-4">

            <div
                class="p-4 rounded-4 h-100"
                style="
                    background:#fff;
                    border:1px solid var(--wari-line);
                "
            >

                <i
                    class="bi bi-receipt"
                    style="
                        color:var(--wari-indigo);
                        font-size:1.7rem;
                    "
                ></i>

                <h6 class="fw-bold mt-3 mb-2">
                    Création de factures
                </h6>

                <p class="small text-secondary mb-0">
                    Créez vos factures, détaillez vos prestations
                    et gardez vos documents organisés.
                </p>

            </div>

        </div>


        {{-- BILANS --}}
        <div class="col-md-6 col-lg-4">

            <div
                class="p-4 rounded-4 h-100"
                style="
                    background:#fff;
                    border:1px solid var(--wari-line);
                "
            >

                <i
                    class="bi bi-bar-chart-line"
                    style="
                        color:var(--wari-indigo);
                        font-size:1.7rem;
                    "
                ></i>

                <h6 class="fw-bold mt-3 mb-2">
                    Bilans et résultats
                </h6>

                <p class="small text-secondary mb-0">
                    Consultez vos ventes, vos dépenses et vos résultats
                    sur différentes périodes.
                </p>

            </div>

        </div>


        {{-- WARIGO AI --}}
        <div class="col-md-6 col-lg-4">

            <div
                class="p-4 rounded-4 h-100"
                style="
                    background:
                        linear-gradient(
                            145deg,
                            rgba(79,70,229,.08),
                            #fff
                        );
                    border:1px solid rgba(79,70,229,.20);
                "
            >

                <i
                    class="bi bi-robot"
                    style="
                        color:var(--wari-indigo);
                        font-size:1.7rem;
                    "
                ></i>

                <h6 class="fw-bold mt-3 mb-2">
                    Assistant WariGo AI
                </h6>

                <p class="small text-secondary mb-0">
                    Enregistrez vos opérations plus naturellement
                    grâce à l'assistance intelligente de WariGo.
                </p>

            </div>

        </div>


        {{-- HISTORIQUE --}}
        <div class="col-md-6 col-lg-4">

            <div
                class="p-4 rounded-4 h-100"
                style="
                    background:#fff;
                    border:1px solid var(--wari-line);
                "
            >

                <i
                    class="bi bi-clock-history"
                    style="
                        color:var(--wari-indigo);
                        font-size:1.7rem;
                    "
                ></i>

                <h6 class="fw-bold mt-3 mb-2">
                    Historique de votre activité
                </h6>

                <p class="small text-secondary mb-0">
                    Retrouvez vos opérations et suivez l'évolution
                    de votre activité dans le temps.
                </p>

            </div>

        </div>

    </div>

</div>



{{-- ================================================================
     4. MESSAGE FINAL
================================================================ --}}
<div class="text-center py-4">

    <h4 class="fw-bold mb-2">
        Votre activité mérite mieux qu'un simple carnet.
    </h4>

    <p
        class="text-secondary small mx-auto mb-3"
        style="max-width:650px;"
    >
        Avec WariGo, vous disposez d'un espace unique pour enregistrer
        votre activité, créer vos factures, suivre vos résultats et
        utiliser l'assistance intelligente de WariGo AI.
    </p>

    <div class="small text-secondary">

        <i class="bi bi-arrow-up me-1"></i>

        Choisissez votre formule ci-dessus pour commencer.

    </div>

</div>


@endsection