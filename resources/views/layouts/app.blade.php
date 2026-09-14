<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="utf-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1, viewport-fit=cover">

    <title>@yield('title', 'WariGo')</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
    >

    <style>

        :root{

            --wari-indigo:#22345A;
            --wari-or:#E3A23C;
            --wari-bg:#FAF6EC;
            --wari-card:#FFFDF8;
            --wari-line:#E7E0CE;
            --wari-text:#251F1A;
            --wari-muted:#78705F;
            --wari-succes:#3E7C59;
            --wari-terre:#A8482E;

        }


        body{

            background:var(--wari-bg);
            color:var(--wari-text);

        }


        .navbar-wari{

            background:var(--wari-card);
            border-bottom:1px solid var(--wari-line);

        }


        .brand-wari{

            font-weight:800;
            font-size:1.3rem;
            color:var(--wari-indigo)!important;

        }


        .card-wari{

            background:var(--wari-card);
            border:1px solid var(--wari-line);
            border-radius:12px;

        }


        .btn-wari-primary{

            background:var(--wari-indigo);
            border-color:var(--wari-indigo);
            color:#fff;
            font-weight:600;

        }


        .btn-wari-primary:hover{

            background:#1a2846;
            border-color:#1a2846;
            color:#fff;

        }


        .btn-wari-outline{

            border:1px solid var(--wari-indigo);
            color:var(--wari-indigo);
            background:transparent;

        }


        .btn-wari-outline:hover{

            background:var(--wari-indigo);
            color:#fff;

        }


        .stat-label{

            font-size:12px;
            color:var(--wari-muted);
            font-weight:600;
            text-transform:uppercase;
            letter-spacing:0.03em;

        }


        .stat-value{

            font-weight:800;
            font-size:1.5rem;

        }


        .form-control:focus{

            border-color:var(--wari-or);

            box-shadow:
                0 0 0 0.2rem
                rgba(227,162,60,0.18);

        }


        .profile-avatar{

            width:34px;
            height:34px;

            border-radius:50%;

            background:var(--wari-indigo);
            color:#fff;

            display:flex;
            align-items:center;
            justify-content:center;

            font-weight:700;
            font-size:14px;

            flex-shrink:0;

        }


        /* =====================================================
           ASSISTANT FLOTTANT
        ===================================================== */

        #btnAssistantFloat{

            position:fixed;

            width:56px;
            height:56px;

            border-radius:50%;

            background:var(--wari-indigo);
            color:#fff;

            border:none;

            box-shadow:
                0 6px 18px
                rgba(34,52,90,0.35);

            font-size:22px;

            z-index:1050;

            display:flex;
            align-items:center;
            justify-content:center;

            cursor:grab;

            touch-action:none;

            user-select:none;

        }


        #btnAssistantFloat:active{

            cursor:grabbing;

        }


        #btnAssistantFloat.dragging{

            cursor:grabbing;

            transform:scale(1.08);

            box-shadow:
                0 10px 25px
                rgba(34,52,90,0.45);

        }


        /* =====================================================
           PANNEAU ASSISTANT
        ===================================================== */

        #panelAssistant{

            display:none;

            position:fixed;

            width:340px;

            max-width:calc(100vw - 30px);

            max-height:60vh;

            background:var(--wari-card);

            border:1px solid var(--wari-line);

            border-radius:14px;

            box-shadow:
                0 12px 32px
                rgba(0,0,0,0.18);

            z-index:1049;

            flex-direction:column;

            overflow:hidden;

        }


        #resultatZoneFloat{

            overflow-y:auto;

            flex:1;

        }


        /* =====================================================
           MOBILE
        ===================================================== */

        @media(max-width:576px){

            .container{

                padding-left:12px !important;
                padding-right:12px !important;

            }

            .row{

                --bs-gutter-x:0.75rem !important;
                --bs-gutter-y:0.75rem !important;

            }

            .card-wari{

                padding:15px !important;
                border-radius:8px !important;

            }

            .stat-value{

                font-size:1.15rem !important;

            }

            .stat-label{

                font-size:10px !important;

            }

            main.container{

                padding-bottom:100px !important;
                padding-left:12px !important;
                padding-right:12px !important;

            }


            #btnAssistantFloat{

                width:50px !important;
                height:50px !important;

                font-size:20px !important;

            }


            #panelAssistant{

                width:calc(100vw - 24px) !important;

                max-width:none !important;

                max-height:55vh !important;

            }

        }

    </style>


    {{-- =====================================================
         PWA
         Le manifest est généré en Data URI directement en PHP
         plutôt que servi comme fichier /manifest.json séparé.
         Raison : sur l'hébergement actuel (InfinityFree), toute
         requête HTTP distincte vers un fichier statique passe
         par une protection anti-bot qui intercepte la requête
         avec une page de défi JS avant de servir le vrai
         contenu. Le vérificateur d'installabilité PWA de Chrome
         fait un fetch() du manifest SANS exécuter de JS, donc
         il reçoit la page de défi au lieu du JSON, et
         l'installation échoue. En intégrant le manifest dans le
         HTML de la page elle-même (Data URI), plus aucune
         requête séparée n'est faite, donc plus rien à
         intercepter.
    ===================================================== --}}

    @php
        $manifestArray = [
            'name' => 'WariGo — Gestion simple de votre activité',
            'short_name' => 'WariGo',
            'description' => "Enregistrez vos ventes et dépenses, créez vos factures et consultez vos bilans, même via un simple message.",
            'start_url' => '/dashboard',
            'scope' => '/',
            'display' => 'standalone',
            'orientation' => 'portrait',
            'background_color' => '#FAF6EC',
            'theme_color' => '#22345A',
            'lang' => 'fr',
            'icons' => [
                [
                    'src' => asset('icons/icon-192.png'),
                    'sizes' => '192x192',
                    'type' => 'image/png',
                ],
                [
                    'src' => asset('icons/icon-512.png'),
                    'sizes' => '512x512',
                    'type' => 'image/png',
                ],
                [
                    'src' => asset('icons/icon-512-maskable.png'),
                    'sizes' => '512x512',
                    'type' => 'image/png',
                    'purpose' => 'maskable',
                ],
            ],
        ];

        $manifestJson = json_encode(
            $manifestArray,
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
        );

        $manifestDataUri =
            'data:application/manifest+json;base64,' .
            base64_encode($manifestJson);
    @endphp

    <link rel="manifest" href="{{ $manifestDataUri }}">

    <meta name="theme-color" content="#22345A">

    {{-- Correction PWA --}}
    <meta name="mobile-web-app-capable" content="yes">

    {{-- Compatibilité iPhone/iPad --}}
    <meta name="apple-mobile-web-app-capable" content="yes">

    <meta
        name="apple-mobile-web-app-status-bar-style"
        content="black-translucent"
    >

    <meta
        name="apple-mobile-web-app-title"
        content="WariGo"
    >

    <link
        rel="apple-touch-icon"
        href="{{ asset('icons/apple-touch-icon.png') }}"
    >

    <link
        rel="icon"
        type="image/png"
        sizes="32x32"
        href="{{ asset('icons/favicon-32.png') }}"
    >

    <link
        rel="icon"
        type="image/png"
        sizes="16x16"
        href="{{ asset('icons/favicon-16.png') }}"
    >

</head>


<body>


@php

    $user = auth()->user();

    /*
     * Abonnement réellement actif.
     */
    $abonnementActif = $user->abonnementActif;

    /*
     * Essai uniquement si aucun abonnement actif
     * n'existe.
     */
    $enEssai =
        !$abonnementActif &&
        $user->estEnEssai();

    /*
     * Accès global.
     */
    $accesActif =
        $user->aAccesActif();

    /*
     * Nombre de jours restants.
     */
    $joursRestants =
        $user->joursAvantExpiration();

@endphp


{{-- =========================================================
     NAVIGATION
========================================================= --}}

<nav class="navbar navbar-wari py-3">

    <div class="container d-flex justify-content-between align-items-center">

        <span class="brand-wari">
            WariGo
        </span>


        <div class="d-flex align-items-center gap-2">


            {{-- Navigation principale --}}

            @if(request()->routeIs('abonnement.index'))

                <a
                    href="{{ route('dashboard') }}"
                    class="btn btn-wari-outline btn-sm d-flex align-items-center"
                >

                    <i class="bi bi-speedometer2 me-1"></i>

                    Tableau de bord

                </a>

            @else

                <a
                    href="{{ route('abonnement.index') }}"
                    class="btn btn-wari-outline btn-sm d-flex align-items-center"
                >

                    <i class="bi bi-credit-card me-1"></i>

                    Abonnement

                </a>

            @endif


            {{-- Profil --}}

            <a
                href="{{ route('profile.edit') }}"
                class="d-flex align-items-center gap-2 text-decoration-none"
            >

                <div class="profile-avatar">

                    {{ strtoupper(
                        substr(
                            $user->boutique_nom ?? $user->name,
                            0,
                            1
                        )
                    ) }}

                </div>

                <span class="small fw-semibold text-dark">

                    {{ $user->boutique_nom ?? $user->name }}

                </span>

            </a>


            {{-- Déconnexion --}}

            <form
                method="POST"
                action="{{ route('logout') }}"
                class="ms-1"
            >

                @csrf

                <button
                    type="submit"
                    class="btn btn-outline-secondary btn-sm"
                    title="Se déconnecter"
                >

                    <i class="bi bi-box-arrow-right"></i>

                </button>

            </form>

        </div>

    </div>

</nav>


<main class="container py-4">


{{-- =========================================================
     ESSAI GRATUIT
========================================================= --}}

@if(
    $enEssai &&
    !is_null($joursRestants) &&
    $joursRestants <= 3
)

    <div
        class="alert d-flex
               justify-content-between
               align-items-center
               flex-wrap gap-2
               py-2 mb-3"

        style="
            background:rgba(227,162,60,0.12);
            border:1px solid var(--wari-or);
            color:#6e4d0e;
        "
    >

        <span class="small">

            <i class="bi bi-clock-history me-1"></i>

            @if($joursRestants <= 0)

                Votre essai gratuit a expiré.

            @elseif($joursRestants === 1)

                Votre essai gratuit expire demain.

            @else

                Votre essai gratuit expire dans
                {{ $joursRestants }} jours.

            @endif

        </span>


        <a
            href="{{ route('abonnement.index') }}"
            class="btn btn-wari-primary btn-sm"
        >

            Choisir un abonnement

        </a>

    </div>

@endif


{{-- =========================================================
     ABONNEMENT ACTIF
========================================================= --}}

@if(
    $abonnementActif &&
    !is_null($joursRestants) &&
    $joursRestants <= 3
)

    <div
        class="alert d-flex
               justify-content-between
               align-items-center
               flex-wrap gap-2
               py-2 mb-3"

        style="
            background:rgba(62,124,89,0.10);
            border:1px solid var(--wari-succes);
            color:#28553b;
        "
    >

        <span class="small">

            <i class="bi bi-check-circle me-1"></i>

            @if($joursRestants <= 0)

                Votre abonnement expire aujourd'hui.

            @elseif($joursRestants === 1)

                Votre abonnement expire demain.

            @else

                Votre abonnement expire dans
                {{ $joursRestants }} jours.

            @endif

        </span>


        <a
            href="{{ route('abonnement.index') }}"
            class="btn btn-wari-primary btn-sm"
        >

            Renouveler

        </a>

    </div>

@endif


{{-- =========================================================
     CONTENU
========================================================= --}}

@yield('content')


</main>


{{-- =========================================================
     ASSISTANT
========================================================= --}}

@if($accesActif)


    {{-- Bouton --}}

    <button
        id="btnAssistantFloat"
        type="button"
        title="Ouvrir l'assistant"
        aria-label="Ouvrir l'assistant"
    >

        <i
            class="bi bi-chat-dots-fill"
            id="iconAssistant"
        ></i>

    </button>


    {{-- Panneau --}}

    <div id="panelAssistant">


        {{-- En-tête --}}

        <div
            class="d-flex
                   justify-content-between
                   align-items-center
                   px-3 py-2"

            style="
                background:var(--wari-indigo);
            "
        >

            <span
                class="text-white small fw-semibold"
            >

                <i class="bi bi-chat-dots me-1"></i>

                Mon assistant WariGo

            </span>


            <button
                onclick="toggleAssistant()"
                class="btn-close btn-close-white btn-sm"
                type="button"
            ></button>

        </div>


        {{-- Résultats --}}

        <div
            id="resultatZoneFloat"
            class="p-3"
        >

            <p class="text-secondary small mb-0">

                Écrivez votre vente ou votre dépense,
                par exemple :
                « 3 chemises à 5 000 F »

            </p>

        </div>


        {{-- Saisie --}}

        <div
            class="p-2
                   border-top
                   d-flex
                   gap-2"
        >

            <textarea
                id="messageInputFloat"
                class="form-control form-control-sm"
                rows="1"
                placeholder="Écrivez votre opération..."
                onkeydown="
                    if(event.key==='Enter' && !event.shiftKey){
                        event.preventDefault();
                        analyserMessageFloat();
                    }
                "
            ></textarea>


            <button
                id="btnAnalyserFloat"
                class="btn btn-wari-primary btn-sm flex-shrink-0"
                onclick="analyserMessageFloat()"
            >

                <i class="bi bi-send"></i>

            </button>

        </div>

    </div>


    {{-- Toast --}}

    <div
        class="toast-container
               position-fixed
               bottom-0
               end-0
               p-3"

        style="z-index:1060;"
    >

        <div
            id="toastSuccesFloat"
            class="toast
                   align-items-center
                   text-white
                   border-0"

            style="
                background:var(--wari-succes);
            "

            role="alert"
        >

            <div class="d-flex">

                <div class="toast-body">

                    Opération enregistrée.

                </div>


                <button
                    type="button"
                    class="btn-close btn-close-white me-2 m-auto"
                    data-bs-dismiss="toast"
                ></button>

            </div>

        </div>

    </div>

@endif


{{-- =========================================================
     PROFIL
========================================================= --}}

@if(!$user->boutique_nom)

    <div
        class="modal fade"
        id="completeProfileModal"
        tabindex="-1"
        data-bs-backdrop="static"
        data-bs-keyboard="false"
    >

        <div class="modal-dialog modal-dialog-centered">

            <div
                class="modal-content"
                style="
                    border-radius:12px;
                    border:1px solid var(--wari-line);
                "
            >

                <div class="modal-body p-4">

                    <h6 class="fw-bold mb-1">

                        Complétez votre profil

                    </h6>


                    <p class="text-secondary small mb-3">

                        Ces informations nous permettent
                        de personnaliser votre espace.
                        Cela ne prend que quelques secondes.

                    </p>


                    <form
                        method="POST"
                        action="{{ route('profile.complete') }}"
                    >

                        @csrf


                        <div class="mb-3">

                            <label
                                class="form-label small fw-semibold"
                            >

                                Nom complet

                            </label>


                            <input
                                type="text"
                                name="name"
                                class="form-control"

                                value="{{
                                    $user->name === 'Commerçant'
                                        ? ''
                                        : $user->name
                                }}"

                                required
                                autofocus
                            >

                        </div>


                        <div class="mb-3">

                            <label
                                class="form-label small fw-semibold"
                            >

                                Nom de la boutique

                            </label>


                            <input
                                type="text"
                                name="boutique_nom"
                                class="form-control"
                                placeholder="Ex : Boutique Chez Awa"
                                required
                            >

                        </div>


                        <button
                            type="submit"
                            class="btn btn-wari-primary w-100"
                        >

                            Valider

                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

@endif


<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
</script>


{{-- =========================================================
     MODAL PROFIL
========================================================= --}}

@if(!$user->boutique_nom)

<script>

document.addEventListener(
    'DOMContentLoaded',
    function(){

        const modalElement =
            document.getElementById(
                'completeProfileModal'
            );

        if(modalElement){

            new bootstrap.Modal(
                modalElement
            ).show();

        }

    }
);

</script>

@endif


{{-- =========================================================
     ASSISTANT JAVASCRIPT
========================================================= --}}

@if($accesActif)

<script>

/* ==========================================================
   ÉLÉMENTS
========================================================== */

const assistantButton =
    document.getElementById(
        'btnAssistantFloat'
    );

const assistantPanel =
    document.getElementById(
        'panelAssistant'
    );


/* ==========================================================
   POSITION PAR DÉFAUT
========================================================== */

const defaultPosition = {

    right:18,
    bottom:18

};


/* ==========================================================
   CHARGEMENT POSITION
========================================================== */

function loadAssistantPosition(){

    const saved =
        localStorage.getItem(
            'warigo_assistant_position'
        );

    if(saved){

        try{

            const position =
                JSON.parse(saved);

            setAssistantPosition(
                position.left,
                position.top
            );

            return;

        }catch(e){

            console.warn(
                'Position assistant invalide.'
            );

        }

    }

    assistantButton.style.right =
        defaultPosition.right + 'px';

    assistantButton.style.bottom =
        defaultPosition.bottom + 'px';

}


/* ==========================================================
   POSITION
========================================================== */

function setAssistantPosition(
    left,
    top
){

    const buttonWidth =
        assistantButton.offsetWidth;

    const buttonHeight =
        assistantButton.offsetHeight;

    const maxLeft =
        window.innerWidth -
        buttonWidth -
        8;

    const maxTop =
        window.innerHeight -
        buttonHeight -
        8;

    left =
        Math.max(
            8,
            Math.min(left, maxLeft)
        );

    top =
        Math.max(
            8,
            Math.min(top, maxTop)
        );

    assistantButton.style.left =
        left + 'px';

    assistantButton.style.top =
        top + 'px';

    assistantButton.style.right =
        'auto';

    assistantButton.style.bottom =
        'auto';

    updateAssistantPanelPosition();

}


/* ==========================================================
   POSITION PANNEAU
========================================================== */

function updateAssistantPanelPosition(){

    if(!assistantPanel){

        return;

    }

    const rect =
        assistantButton.getBoundingClientRect();

    const panelWidth =
        Math.min(
            340,
            window.innerWidth - 30
        );

    assistantPanel.style.width =
        panelWidth + 'px';

    let left =
        rect.left +
        rect.width -
        panelWidth;

    let top =
        rect.top -
        10;

    left =
        Math.max(
            15,
            Math.min(
                left,
                window.innerWidth -
                panelWidth -
                15
            )
        );

    const panelHeight =
        assistantPanel.offsetHeight || 400;

    if(
        top -
        panelHeight <
        10
    ){

        top =
            rect.bottom +
            10;

    }else{

        top =
            top -
            panelHeight;

    }

    top =
        Math.max(
            10,
            Math.min(
                top,
                window.innerHeight -
                panelHeight -
                10
            )
        );

    assistantPanel.style.left =
        left + 'px';

    assistantPanel.style.top =
        top + 'px';

    assistantPanel.style.right =
        'auto';

    assistantPanel.style.bottom =
        'auto';

}


/* ==========================================================
   OUVERTURE / FERMETURE
========================================================== */

function toggleAssistant(){

    if(!assistantPanel){

        return;

    }

    const ouvert =
        assistantPanel.style.display === 'flex';

    if(ouvert){

        assistantPanel.style.display =
            'none';

        return;

    }

    assistantPanel.style.display =
        'flex';

    requestAnimationFrame(
        function(){

            updateAssistantPanelPosition();

        }
    );

}


/* ==========================================================
   DÉPLACEMENT
========================================================== */

let dragging = false;

let moved = false;

let startX = 0;

let startY = 0;

let startLeft = 0;

let startTop = 0;


assistantButton.addEventListener(
    'pointerdown',
    function(event){

        dragging = true;

        moved = false;

        assistantButton.classList.add(
            'dragging'
        );

        const rect =
            assistantButton.getBoundingClientRect();

        startX =
            event.clientX;

        startY =
            event.clientY;

        startLeft =
            rect.left;

        startTop =
            rect.top;

        assistantButton.setPointerCapture(
            event.pointerId
        );

        event.preventDefault();

    }
);


assistantButton.addEventListener(
    'pointermove',
    function(event){

        if(!dragging){

            return;

        }

        const dx =
            event.clientX -
            startX;

        const dy =
            event.clientY -
            startY;

        if(
            Math.abs(dx) > 5 ||
            Math.abs(dy) > 5
        ){

            moved = true;

        }

        setAssistantPosition(
            startLeft + dx,
            startTop + dy
        );

        event.preventDefault();

    }
);


assistantButton.addEventListener(
    'pointerup',
    function(event){

        if(!dragging){

            return;

        }

        dragging = false;

        assistantButton.classList.remove(
            'dragging'
        );

        const rect =
            assistantButton.getBoundingClientRect();

        localStorage.setItem(
            'warigo_assistant_position',
            JSON.stringify({

                left:
                    rect.left,

                top:
                    rect.top

            })
        );

        assistantButton.releasePointerCapture(
            event.pointerId
        );

        if(!moved){

            toggleAssistant();

        }

    }
);


/* ==========================================================
   REDIMENSIONNEMENT
========================================================== */

window.addEventListener(
    'resize',
    function(){

        const rect =
            assistantButton.getBoundingClientRect();

        setAssistantPosition(
            rect.left,
            rect.top
        );

    }
);


/* ==========================================================
   INITIALISATION
========================================================== */

document.addEventListener(
    'DOMContentLoaded',
    function(){

        loadAssistantPosition();

    }
);


/* ==========================================================
   ANALYSER MESSAGE
========================================================== */

async function analyserMessageFloat(){

    const input =
        document.getElementById(
            'messageInputFloat'
        );

    const message =
        input.value.trim();

    if(!message){

        return;

    }

    const btn =
        document.getElementById(
            'btnAnalyserFloat'
        );

    btn.disabled = true;

    btn.innerHTML =
        '<span class="spinner-border spinner-border-sm"></span>';

    try{

        const res =
            await fetch(
                "{{ route('assistant.analyser') }}",
                {

                    method:'POST',

                    headers:{

                        'Content-Type':
                            'application/json',

                        'X-CSRF-TOKEN':
                            '{{ csrf_token() }}',

                        'Accept':
                            'application/json'

                    },

                    body:
                        JSON.stringify({
                            message
                        })

                }
            );


        if(
            res.status === 403 ||
            res.status === 302
        ){

            document
                .getElementById(
                    'resultatZoneFloat'
                )
                .innerHTML = `

                    <div
                        class="alert
                               alert-warning
                               py-2
                               small
                               mb-0"
                    >

                        Votre accès a expiré.

                        <br>

                        Veuillez renouveler
                        votre abonnement
                        pour continuer.

                    </div>

                `;

            btn.disabled = false;

            btn.innerHTML =
                '<i class="bi bi-send"></i>';

            return;

        }


        if(res.status === 429){

            document
                .getElementById(
                    'resultatZoneFloat'
                )
                .innerHTML = `

                    <div
                        class="alert
                               alert-warning
                               py-2
                               small
                               mb-0"
                    >

                        Trop de messages ont été envoyés.

                        Veuillez patienter
                        une minute avant
                        de réessayer.

                    </div>

                `;

            btn.disabled = false;

            btn.innerHTML =
                '<i class="bi bi-send"></i>';

            return;

        }


        const data =
            await res.json();

        afficherResultatFloat(
            data
        );

        input.value = '';

    }catch(e){

        document
            .getElementById(
                'resultatZoneFloat'
            )
            .innerHTML = `

                <div
                    class="alert
                           alert-warning
                           py-2
                           small
                           mb-0"
                >

                    Une erreur est survenue.

                    Veuillez réessayer
                    dans quelques instants.

                </div>

            `;

    }

    btn.disabled = false;

    btn.innerHTML =
        '<i class="bi bi-send"></i>';

}


/* ==========================================================
   AFFICHAGE RÉSULTATS
========================================================== */

function afficherResultatFloat(data){

    const zone =
        document.getElementById(
            'resultatZoneFloat'
        );

    if(data.erreur){

        zone.innerHTML = `

            <div
                class="alert
                       alert-danger
                       py-2
                       small
                       mb-0"
            >

                ${data.message}

            </div>

        `;

        return;

    }

    let html = '';

    if(data.clarification){

        html += `

            <div
                class="p-2
                       rounded-3
                       mb-2
                       small"

                style="
                    background:
                        rgba(227,162,60,0.1);

                    border:
                        1px solid
                        var(--wari-or);
                "
            >

                <i
                    class="bi
                           bi-question-circle
                           me-1"

                    style="
                        color:var(--wari-or);
                    "
                ></i>

                ${data.clarification}

            </div>

        `;

    }


    (data.operations || [])
        .forEach(
            (op, i) => {

                const couleur =
                    op.type === 'vente'
                        ? 'var(--wari-succes)'
                        : 'var(--wari-terre)';

                const signe =
                    op.type === 'vente'
                        ? '+'
                        : '-';

                html += `

                    <div
                        class="border
                               rounded-3
                               p-2
                               mb-2"

                        id="opf-${i}"

                        style="
                            border-color:
                            var(--wari-line)
                            !important;
                        "
                    >

                        <div
                            class="d-flex
                                   justify-content-between
                                   align-items-start
                                   mb-1"
                        >

                            <div class="small">

                                <span class="fw-semibold">

                                    ${
                                        op.produit ??
                                        (
                                            op.type === 'vente'
                                                ? 'Vente'
                                                : 'Dépense'
                                        )
                                    }

                                </span>

                                ${
                                    op.quantite
                                        ? ' × ' +
                                          op.quantite
                                        : ''
                                }

                                <div
                                    class="text-secondary"
                                    style="
                                        font-size:11px;
                                    "
                                >

                                    ${op.date}

                                </div>

                            </div>


                            <span
                                class="fw-bold small"

                                style="
                                    color:${couleur};
                                "
                            >

                                ${signe}

                                ${
                                    Number(
                                        op.montant
                                    ).toLocaleString(
                                        'fr-FR'
                                    )
                                }

                                F

                            </span>

                        </div>


                        <button
                            class="btn
                                   btn-wari-primary
                                   btn-sm
                                   w-100"

                            onclick="
                                confirmerOperationFloat(
                                    ${i},
                                    this
                                )
                            "

                            data-type="${op.type}"

                            data-produit="${
                                op.produit ?? ''
                            }"

                            data-quantite="${
                                op.quantite ?? ''
                            }"

                            data-montant="${
                                op.montant
                            }"

                            data-date="${
                                op.date
                            }"

                            style="
                                font-size:12px;
                            "
                        >

                            <i
                                class="bi
                                       bi-check-circle
                                       me-1"
                            ></i>

                            Confirmer

                        </button>

                    </div>

                `;

            }
        );


    zone.innerHTML =
        html ||
        `
            <p
                class="text-secondary
                       small
                       mb-0"
            >

                Aucune opération à confirmer.

            </p>
        `;

}


/* ==========================================================
   CONFIRMATION
========================================================== */

async function confirmerOperationFloat(
    i,
    btn
){

    btn.disabled = true;

    btn.innerHTML =
        '<span class="spinner-border spinner-border-sm"></span>';


    const payload = {

        type:
            btn.dataset.type,

        produit:
            btn.dataset.produit || null,

        quantite:
            btn.dataset.quantite || null,

        montant:
            btn.dataset.montant,

        date:
            btn.dataset.date

    };


    try{

        const res =
            await fetch(
                "{{ route('assistant.confirmer') }}",
                {

                    method:'POST',

                    headers:{

                        'Content-Type':
                            'application/json',

                        'X-CSRF-TOKEN':
                            '{{ csrf_token() }}',

                        'Accept':
                            'application/json'

                    },

                    body:
                        JSON.stringify(
                            payload
                        )

                }
            );


        if(
            res.status === 403 ||
            res.status === 302
        ){

            btn.disabled = false;

            btn.innerHTML =
                '<i class="bi bi-lock me-1"></i>Abonnement requis';

            return;

        }


        const data =
            await res.json();


        if(data.success){

            const operation =
                document.getElementById(
                    'opf-' + i
                );

            if(operation){

                operation.remove();

            }


            new bootstrap.Toast(
                document.getElementById(
                    'toastSuccesFloat'
                )
            ).show();


            if(
                window.location.pathname ===
                '{{ route('dashboard', [], false) }}'
            ){

                setTimeout(
                    () =>
                        window.location.reload(),
                    900
                );

            }

        }else{

            btn.disabled = false;

            btn.innerHTML =
                '<i class="bi bi-check-circle me-1"></i>Confirmer';

        }


    }catch(e){

        btn.disabled = false;

        btn.innerHTML =
            '<i class="bi bi-check-circle me-1"></i>Confirmer';

    }

}

</script>

@endif


{{-- =========================================================
     SERVICE WORKER PWA
========================================================= --}}

<script>

if ('serviceWorker' in navigator) {

    window.addEventListener('load', function () {

        navigator.serviceWorker
            .register('/sw.js')
            .then(function (registration) {

                console.log(
                    'WariGo : Service Worker actif',
                    registration.scope
                );

            })
            .catch(function (error) {

                console.error(
                    'WariGo : erreur Service Worker',
                    error
                );

            });

    });

}

</script>


</body>

</html>