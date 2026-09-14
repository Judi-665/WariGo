@extends('layouts.app')

@section('title', 'Tableau de bord — WariGo')

@section('content')

{{-- ================================================================
MESSAGE ABONNEMENT
================================================================ --}}

@if (session('status'))
<div class="alert alert-success py-2 small mb-3">
{{ session('status') }}
</div>
@endif

@if(!auth()->user()->aAccesActif())


<div
    class="alert py-2 small mb-3"
    style="
        background:rgba(168,72,46,0.1);
        border:1px solid var(--wari-terre);
        color:#7a2f1c;
    "
>

    <i class="bi bi-lock me-1"></i>

    Votre abonnement a expiré.
    Vous pouvez consulter votre historique, mais pour ajouter une
    opération ou utiliser l'assistant,

    <a
        href="{{ route('abonnement.index') }}"
        class="fw-semibold"
        style="color:#7a2f1c;"
    >
        renouvelez votre abonnement
    </a>.

</div>


@endif



{{-- ================================================================
STATISTIQUES PRINCIPALES
================================================================ --}}

<div class="row g-3 mb-4">


{{-- Bénéfice jour --}}
<div class="col-6 col-xl-3">

    <div class="card-wari p-3 h-100">

        <div class="stat-label">
            Bénéfice aujourd'hui
        </div>

        <div
            class="stat-value mt-1"
            style="color:var(--wari-indigo);"
        >
            {{ number_format($benefice_jour, 0, ',', ' ') }} F
        </div>

    </div>

</div>


{{-- Ventes --}}
<div class="col-6 col-xl-3">

    <div class="card-wari p-3 h-100">

        <div class="stat-label">
            Ventes du jour
        </div>

        <div
            class="stat-value mt-1"
            style="color:var(--wari-succes);"
        >
            {{ number_format($ventes_jour, 0, ',', ' ') }} F
        </div>

    </div>

</div>


{{-- Dépenses --}}
<div class="col-6 col-xl-3">

    <div class="card-wari p-3 h-100">

        <div class="stat-label">
            Dépenses du jour
        </div>

        <div
            class="stat-value mt-1"
            style="color:var(--wari-terre);"
        >
            {{ number_format($depenses_jour, 0, ',', ' ') }} F
        </div>

    </div>

</div>


{{-- Bénéfice mois --}}
<div class="col-6 col-xl-3">

    <div class="card-wari p-3 h-100">

        <div class="stat-label">
            Bénéfice du mois
        </div>

        <div class="stat-value mt-1">
            {{ number_format($benefice_mois, 0, ',', ' ') }} F
        </div>

    </div>

</div>

</div>


{{-- ================================================================
     INSTALLER WARIGO
     Positionné juste après les statistiques : c'est la première
     chose visible sans scroller, sur mobile comme sur desktop.
     Le halo animé attire l'œil automatiquement à l'arrivée sur le
     dashboard, sans modal ni popup intrusive.
================================================================ --}}

<style>

    @keyframes wariInstallPulse {

        0% {
            box-shadow:0 0 0 0 rgba(227,162,60,0.45);
        }

        70% {
            box-shadow:0 0 0 12px rgba(227,162,60,0);
        }

        100% {
            box-shadow:0 0 0 0 rgba(227,162,60,0);
        }

    }

    @keyframes wariInstallSlideIn {

        from {
            opacity:0;
            transform:translateY(-8px);
        }

        to {
            opacity:1;
            transform:translateY(0);
        }

    }

    #installWariGo{

        animation:wariInstallSlideIn .45s ease-out;

        border:1px solid var(--wari-or) !important;

        background:
            linear-gradient(
                135deg,
                rgba(227,162,60,0.10),
                rgba(34,52,90,0.04)
            ) !important;

    }

    #installWariGo .install-icon-pulse{

        animation:wariInstallPulse 2.2s infinite;

    }

    #btnInstallerWariGo{

        position:relative;

    }

    #btnInstallerWariGo .install-badge{

        position:absolute;

        top:-8px;
        right:-8px;

        background:var(--wari-terre);
        color:#fff;

        font-size:9px;
        font-weight:700;

        padding:2px 6px;

        border-radius:999px;

        line-height:1.4;

        box-shadow:0 1px 4px rgba(0,0,0,0.25);

    }

    @media(prefers-reduced-motion:reduce){

        #installWariGo,
        #installWariGo .install-icon-pulse{

            animation:none !important;

        }

    }

</style>

<div
    id="installWariGo"
    class="card-wari mb-4"
    style="display:none;"
>

<div class="p-3 p-md-3">

    <div
        class="d-flex align-items-center justify-content-between gap-3 flex-wrap"
    >

        <div class="d-flex align-items-center gap-3">

            <div
                class="d-flex align-items-center justify-content-center rounded-3 flex-shrink-0 install-icon-pulse"
                style="
                    width:44px;
                    height:44px;
                    background:rgba(227,162,60,.18);
                    color:var(--wari-indigo);
                "
            >
                <i class="bi bi-phone fs-5"></i>
            </div>

            <div>

                <div class="fw-bold small">
                    Installer WariGo
                </div>

                <div class="text-secondary" style="font-size:12px;">
                    Accédez rapidement à WariGo depuis votre écran d'accueil, comme une vraie application.
                </div>

            </div>

        </div>

        <button
            type="button"
            id="btnInstallerWariGo"
            class="btn btn-wari-primary btn-sm flex-shrink-0"
            style="padding: 4px 14px; font-size: 12px; height: fit-content;"
        >
            <span class="install-badge">Gratuit</span>
            <i class="bi bi-download me-1"></i>
            Installer
        </button>

    </div>

</div>

</div>

<script>

/* ==========================================================
   CAPTURE IMMÉDIATE — hors DOMContentLoaded, sinon l'événement
   peut arriver avant que le listener soit posé et être perdu.
========================================================== */

let deferredPrompt = null;

const installBox = document.getElementById('installWariGo');
const installButton = document.getElementById('btnInstallerWariGo');


window.addEventListener('beforeinstallprompt', function (event) {

    console.log('[PWA] beforeinstallprompt reçu');

    event.preventDefault();
    deferredPrompt = event;

    /*
     * Le bouton est déjà visible par défaut (voir plus bas) ;
     * on capture juste l'événement pour pouvoir déclencher le
     * prompt natif au clic quand il est disponible.
     */

});


window.addEventListener('appinstalled', function () {

    console.log('[PWA] app installée');

    deferredPrompt = null;

    if (installBox) {
        installBox.style.display = 'none';
    }

});


document.addEventListener('DOMContentLoaded', function () {

    if (!installBox || !installButton) {
        return;
    }


    /*
    |--------------------------------------------------------------------------
    | Vérifier si WariGo est déjà installé
    |--------------------------------------------------------------------------
    */

    const isStandalone =
        window.matchMedia('(display-mode: standalone)').matches ||
        window.matchMedia('(display-mode: fullscreen)').matches ||
        window.navigator.standalone === true;


    if (isStandalone) {
        installBox.style.display = 'none';
        return;
    }


    /*
    |--------------------------------------------------------------------------
    | Détection iOS
    |--------------------------------------------------------------------------
    */

    const isIOS =
        /iphone|ipad|ipod/i.test(window.navigator.userAgent) &&
        !window.MSStream;


    /*
    |--------------------------------------------------------------------------
    | Affichage par défaut
    |--------------------------------------------------------------------------
    | Le bouton reste visible que le navigateur juge (ou non) le
    | site installable pour le moment — en local (127.0.0.1,
    | manifest non conforme, etc.) le prompt natif n'existe
    | simplement pas, mais le clic propose alors les instructions
    | manuelles à la place. Ça évite un bouton invisible qui
    | dépend d'une détection fragile.
    |--------------------------------------------------------------------------
    */

    installBox.style.display = 'block';


    /*
    |--------------------------------------------------------------------------
    | Bouton installation
    |--------------------------------------------------------------------------
    */

    installButton.addEventListener('click', async function () {

        if (isIOS) {
            alert(
                "Pour installer WariGo sur votre iPhone ou iPad :\n\n" +
                "1. Appuyez sur le bouton Partager de Safari.\n" +
                "2. Sélectionnez « Sur l'écran d'accueil ».\n" +
                "3. Appuyez sur « Ajouter »."
            );
            return;
        }

        if (deferredPrompt) {

            deferredPrompt.prompt();
            const result = await deferredPrompt.userChoice;

            console.log('[PWA] choix utilisateur :', result.outcome);

            if (result.outcome === 'accepted') {
                installBox.style.display = 'none';
            }

            deferredPrompt = null;
            return;
        }

        console.warn('[PWA] clic sans deferredPrompt disponible');

        alert(
            "WariGo est peut-être déjà installée sur cet appareil — " +
            "retrouvez-la depuis votre écran d'accueil.\n\n" +
            "Si ce n'est pas le cas, ouvrez le menu de votre navigateur " +
            "et recherchez « Installer l'application » ou " +
            "« Ajouter à l'écran d'accueil »."
        );

    });

});

</script>


{{-- ================================================================
ZONE PRINCIPALE
================================================================ --}}

<div class="row g-4 mb-4">

    {{-- ============================================================
         AJOUTER UNE OPÉRATION
    ============================================================= --}}

    <div class="col-lg-5">

        <div class="card-wari p-4 h-100">

            <div class="d-flex align-items-center justify-content-between mb-3">

                <div>

                    <h6 class="fw-bold mb-1">
                        Ajouter une opération
                    </h6>

                    <div class="small text-secondary">
                        Enregistrez rapidement une vente ou une dépense.
                    </div>

                </div>

                <i
                    class="bi bi-plus-circle fs-4"
                    style="color:var(--wari-indigo);"
                ></i>

            </div>


            <form
                method="POST"
                action="{{ route('operations.store') }}"
            >

                @csrf


                <div class="mb-3">

                    <label class="form-label small fw-semibold">
                        Type
                    </label>

                    <select
                        name="type"
                        class="form-select"
                        required
                    >

                        <option value="vente">
                            Vente
                        </option>

                        <option value="depense">
                            Dépense
                        </option>

                    </select>

                </div>


                <div class="mb-3">

                    <label class="form-label small fw-semibold">
                        Produit
                    </label>

                    <input
                        type="text"
                        name="produit"
                        class="form-control"
                        placeholder="Ex : Chemises"
                    >

                </div>


                <div class="row g-2 mb-3">

                    <div class="col-6">

                        <label class="form-label small fw-semibold">
                            Quantité
                        </label>

                        <input
                            type="number"
                            name="quantite"
                            class="form-control"
                            min="1"
                        >

                    </div>


                    <div class="col-6">

                        <label class="form-label small fw-semibold">
                            Montant (FCFA)
                        </label>

                        <input
                            type="number"
                            name="montant"
                            class="form-control"
                            min="1"
                            required
                        >

                    </div>

                </div>


                <div class="mb-3">

                    <label class="form-label small fw-semibold">
                        Date
                    </label>

                    <input
                        type="date"
                        name="date_operation"
                        class="form-control"
                        value="{{ now()->toDateString() }}"
                        required
                    >

                </div>


                <button
                    type="submit"
                    class="btn btn-wari-primary w-100"
                >
                    <i class="bi bi-check2-circle me-1"></i>
                    Enregistrer
                </button>

            </form>

        </div>

    </div>


    {{-- ============================================================
         OPÉRATIONS RÉCENTES
    ============================================================= --}}

    <div class="col-lg-7">

        <div class="card-wari p-4 h-100">

            <div class="d-flex justify-content-between align-items-center mb-3">

                <div>

                    <h6 class="fw-bold mb-1">
                        Opérations récentes
                    </h6>

                    <div class="small text-secondary">
                        Vos dernières ventes et dépenses.
                    </div>

                </div>

                <i
                    class="bi bi-clock-history fs-4"
                    style="color:var(--wari-indigo);"
                ></i>

            </div>


            @forelse($recentes as $op)

                <div
                    class="d-flex justify-content-between align-items-center py-3 border-bottom"
                >

                    <div class="min-width-0">

                        <div class="small fw-semibold text-truncate">
                            {{ $op->produit ?? ucfirst($op->type) }}
                        </div>

                        <div class="small text-secondary">
                            {{ $op->date_operation->format('d/m/Y') }}
                        </div>

                    </div>


                    <span
                        class="fw-semibold small text-nowrap ms-3"
                        style="
                            color:{{ $op->type === 'vente'
                                ? 'var(--wari-succes)'
                                : 'var(--wari-terre)' }};
                        "
                    >
                        {{ $op->type === 'vente' ? '+' : '-' }}{{ number_format($op->montant, 0, ',', ' ') }} F
                    </span>

                </div>

            @empty

                <div class="text-center py-4">

                    <i
                        class="bi bi-inbox fs-3 text-secondary"
                    ></i>

                    <p class="text-secondary small mb-0 mt-2">
                        Aucune opération pour l'instant.
                    </p>

                </div>

            @endforelse

        </div>

    </div>

</div>

{{-- ================================================================
ACTIONS RAPIDES
================================================================ --}}

<div class="card-wari p-3 mb-4">

    <div class="d-flex align-items-center gap-2 mb-3">

        <i
            class="bi bi-grid fs-5"
            style="color:var(--wari-indigo);"
        ></i>

        <h6 class="fw-bold mb-0">
            Actions rapides
        </h6>

    </div>


    <div class="d-flex flex-wrap gap-2">

        <a
            class="btn btn-outline-secondary btn-sm"
            data-bs-toggle="collapse"
            href="#toutesOperations"
            role="button"
        >
            <i class="bi bi-table me-1"></i>
            Voir les opérations
        </a>


        <a
            href="{{ route('bilan.index') }}"
            class="btn btn-wari-primary btn-sm"
        >
            <i class="bi bi-file-earmark-bar-graph me-1"></i>
            Vos bilans & PDF
        </a>


        <a
            href="{{ route('factures.index') }}"
            class="btn btn-outline-primary btn-sm"
        >
            <i class="bi bi-receipt me-1"></i>
            Mes factures
        </a>


        @if(auth()->user()->aAccesActif())

            <a
                href="{{ route('factures.create') }}"
                class="btn btn-wari-primary btn-sm"
            >
                <i class="bi bi-plus-circle me-1"></i>
                Nouvelle facture
            </a>

        @endif

    </div>

</div>

{{-- ================================================================
HISTORIQUE
================================================================ --}}

<div
    class="collapse {{ request()->has('periode') ? 'show' : '' }}"
    id="toutesOperations"
>

    <div class="card-wari p-4">

        <div
            class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4"
        >

            <div>

                <h6 class="fw-bold mb-1">
                    Historique des opérations
                </h6>

                <div class="small text-secondary">
                    Consultez vos opérations selon la période choisie.
                </div>

            </div>


            <div class="d-flex align-items-center gap-2 flex-wrap">

                <div
                    class="btn-group btn-group-sm"
                    role="group"
                >

                    <a
                        href="{{ route('dashboard', ['periode' => 'jour']) }}#toutesOperations"
                        class="btn {{ $periode === 'jour'
                            ? 'btn-wari-primary'
                            : 'btn-outline-secondary' }}"
                    >
                        Jour
                    </a>


                    <a
                        href="{{ route('dashboard', ['periode' => 'semaine']) }}#toutesOperations"
                        class="btn {{ $periode === 'semaine'
                            ? 'btn-wari-primary'
                            : 'btn-outline-secondary' }}"
                    >
                        Semaine
                    </a>


                    <a
                        href="{{ route('dashboard', ['periode' => 'mois']) }}#toutesOperations"
                        class="btn {{ $periode === 'mois' && !$mois_selectionne
                            ? 'btn-wari-primary'
                            : 'btn-outline-secondary' }}"
                    >
                        Ce mois
                    </a>

                </div>


                @if($mois_disponibles->count() > 1)

                    <select
                        class="form-select form-select-sm"
                        style="width:auto;"
                        onchange="if(this.value) window.location.href=this.value + '#toutesOperations'"
                    >

                        <option value="">
                            Archives...
                        </option>


                        @foreach($mois_disponibles as $ym)

                            <option
                                value="{{ route('dashboard', [
                                    'periode' => 'mois',
                                    'mois' => $ym
                                ]) }}"
                                {{ $mois_selectionne === $ym ? 'selected' : '' }}
                            >
                                {{ \Carbon\Carbon::createFromFormat('Y-m', $ym)->translatedFormat('F Y') }}
                            </option>

                        @endforeach

                    </select>

                @endif

            </div>

        </div>


        <div class="table-responsive">

            <table class="table table-sm align-middle">

                <thead>

                    <tr class="text-secondary small">

                        <th>Date</th>
                        <th>Type</th>
                        <th>Produit</th>
                        <th>Qté</th>
                        <th class="text-end">
                            Montant
                        </th>

                    </tr>

                </thead>


                <tbody>

                    @forelse($operations_periode as $op)

                        <tr>

                            <td class="small">
                                {{ $op->date_operation->format('d/m/Y') }}
                            </td>


                            <td class="small">

                                <span
                                    class="badge rounded-pill"
                                    style="
                                        background:{{ $op->type === 'vente'
                                            ? 'rgba(62,124,89,0.12)'
                                            : 'rgba(168,72,46,0.12)' }};

                                        color:{{ $op->type === 'vente'
                                            ? 'var(--wari-succes)'
                                            : 'var(--wari-terre)' }};
                                    "
                                >
                                    {{ $op->type === 'vente'
                                        ? 'Vente'
                                        : 'Dépense' }}
                                </span>

                            </td>


                            <td class="small">
                                {{ $op->produit ?? '—' }}
                            </td>


                            <td class="small">
                                {{ $op->quantite ?? '—' }}
                            </td>


                            <td
                                class="text-end small fw-semibold"
                                style="
                                    color:{{ $op->type === 'vente'
                                        ? 'var(--wari-succes)'
                                        : 'var(--wari-terre)' }};
                                "
                            >
                                {{ $op->type === 'vente' ? '+' : '-' }}{{ number_format($op->montant, 0, ',', ' ') }} F
                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td
                                colspan="5"
                                class="text-center text-secondary small py-4"
                            >
                                Aucune opération sur cette période.
                            </td>

                        </tr>

                    @endforelse

                </tbody>


                <tfoot>

                    <tr class="border-top">

                        <td
                            colspan="4"
                            class="small fw-semibold"
                        >
                            Total ventes
                        </td>

                        <td
                            class="text-end small fw-bold"
                            style="color:var(--wari-succes);"
                        >
                            {{ number_format($total_ventes_periode, 0, ',', ' ') }} F
                        </td>

                    </tr>


                    <tr>

                        <td
                            colspan="4"
                            class="small fw-semibold"
                        >
                            Total dépenses
                        </td>

                        <td
                            class="text-end small fw-bold"
                            style="color:var(--wari-terre);"
                        >
                            {{ number_format($total_depenses_periode, 0, ',', ' ') }} F
                        </td>

                    </tr>


                    <tr class="border-top">

                        <td
                            colspan="4"
                            class="fw-bold"
                        >
                            Solde restant
                        </td>

                        <td
                            class="text-end fw-bold"
                            style="color:var(--wari-indigo);"
                        >
                            {{ number_format($solde_periode, 0, ',', ' ') }} F
                        </td>

                    </tr>

                </tfoot>

            </table>

        </div>

    </div>

</div>

@endsection