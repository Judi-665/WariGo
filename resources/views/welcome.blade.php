<!DOCTYPE html>
<html lang="fr">

<head>

    {{-- =========================================================
         PWA
         Manifest généré en Data URI en PHP (même raison que sur
         le layout du dashboard) : sur InfinityFree, une requête
         HTTP séparée vers /manifest.json est interceptée par la
         protection anti-bot avant de servir le vrai fichier, ce
         qui casse la vérification d'installabilité de Chrome.
         En intégrant le manifest dans le HTML lui-même, aucune
         requête séparée n'est faite.
    ========================================================= --}}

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

    <link rel="apple-touch-icon" href="{{ asset('icons/apple-touch-icon.png') }}">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="WariGo">

    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('icons/favicon-32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('icons/favicon-16.png') }}">

    <meta charset="utf-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1"
    >

    <title>
        WariGo — Gérez vos ventes, dépenses et factures simplement
    </title>

    <!-- Bootstrap 5 -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <!-- Bootstrap Icons -->
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
    >


    <style>

        :root{

            --wari-indigo:#22345A;
            --wari-indigo-dark:#182744;
            --wari-indigo-light:#EAF0FA;

            --wari-or:#E3A23C;
            --wari-or-light:#FFF4DF;

            --wari-bg:#FAF6EC;
            --wari-card:#FFFDF8;
            --wari-line:#E7E0CE;

            --wari-text:#251F1A;
            --wari-muted:#78705F;

            --wari-success:#39805B;
            --wari-danger:#B9533C;

        }


        *{
            box-sizing:border-box;
        }


        html{
            scroll-behavior:smooth;
        }


        body{

            margin:0;

            background:var(--wari-bg);

            color:var(--wari-text);

            font-family:
                system-ui,
                -apple-system,
                BlinkMacSystemFont,
                "Segoe UI",
                sans-serif;

            overflow-x:hidden;

        }



        /* =====================================================
           NAVBAR
        ===================================================== */

        .navbar-wari{

            background:rgba(250,246,236,.95);

            backdrop-filter:blur(12px);

            border-bottom:
                1px solid
                var(--wari-line);

        }


        .brand-wari{

            color:
                var(--wari-indigo)!important;

            font-weight:800;

            font-size:1.35rem;

            letter-spacing:-.5px;

        }


        .btn-wari-primary{

            background:
                var(--wari-indigo);

            border:
                1px solid
                var(--wari-indigo);

            color:white;

            font-weight:700;

            border-radius:10px;

            transition:.2s ease;

        }


        .btn-wari-primary:hover{

            background:
                var(--wari-indigo-dark);

            border-color:
                var(--wari-indigo-dark);

            color:white;

            transform:
                translateY(-1px);

        }


        .btn-wari-outline{

            border:
                1px solid
                var(--wari-indigo);

            color:
                var(--wari-indigo);

            background:transparent;

            font-weight:700;

            border-radius:10px;

            transition:.2s ease;

        }


        .btn-wari-outline:hover{

            background:
                var(--wari-indigo);

            color:white;

        }


        /* =====================================================
           INSTALLATION PWA
        ===================================================== */

        @keyframes wariInstallPulse{

            0%{
                box-shadow:0 0 0 0 rgba(227,162,60,0.45);
            }

            70%{
                box-shadow:0 0 0 12px rgba(227,162,60,0);
            }

            100%{
                box-shadow:0 0 0 0 rgba(227,162,60,0);
            }

        }

        @keyframes wariInstallSlideIn{

            from{
                opacity:0;
                transform:translateY(-8px);
            }

            to{
                opacity:1;
                transform:translateY(0);
            }

        }

        #installWariGo .install-card{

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

            background:var(--wari-terre, var(--wari-danger));
            color:#fff;

            font-size:9px;
            font-weight:700;

            padding:2px 6px;

            border-radius:999px;

            line-height:1.4;

            box-shadow:0 1px 4px rgba(0,0,0,0.25);

        }

        @media(prefers-reduced-motion:reduce){

            #installWariGo .install-card,
            #installWariGo .install-icon-pulse{

                animation:none !important;

            }

        }



        /* =====================================================
           HERO
        ===================================================== */

        .hero{

            position:relative;

            padding:
                90px 0
                95px;

            overflow:hidden;

        }


        .hero::before{

            content:"";

            position:absolute;

            width:420px;
            height:420px;

            border-radius:50%;

            background:
                rgba(227,162,60,.08);

            top:-230px;
            right:-130px;

        }


        .hero::after{

            content:"";

            position:absolute;

            width:280px;
            height:280px;

            border-radius:50%;

            background:
                rgba(34,52,90,.05);

            bottom:-170px;
            left:-130px;

        }


        .hero-content{

            position:relative;

            z-index:2;

        }


        .hero-badge{

            display:inline-flex;

            align-items:center;

            gap:7px;

            padding:
                8px 15px;

            border-radius:50px;

            background:
                var(--wari-or-light);

            color:
                var(--wari-indigo);

            border:
                1px solid
                rgba(227,162,60,.35);

            font-size:.82rem;

            font-weight:700;

        }


        .hero-title{

            font-size:
                clamp(2.25rem,5vw,4rem);

            line-height:1.08;

            font-weight:850;

            letter-spacing:-2px;

            color:
                var(--wari-text);

        }


        .hero-title .accent{

            color:
                var(--wari-indigo);

        }


        .hero-text{

            color:
                var(--wari-muted);

            font-size:1.05rem;

            line-height:1.75;

            max-width:600px;

        }


        .hero-points{

            display:flex;

            flex-wrap:wrap;

            gap:18px;

            margin-top:25px;

        }


        .hero-point{

            display:flex;

            align-items:center;

            gap:7px;

            color:
                var(--wari-muted);

            font-size:.88rem;

        }


        .hero-point i{

            color:
                var(--wari-success);

        }



        /* =====================================================
           HERO ASSISTANT
        ===================================================== */

        .assistant-card{

            position:relative;

            background:
                var(--wari-card);

            border:
                1px solid
                var(--wari-line);

            border-radius:22px;

            padding:24px;

            box-shadow:
                0 25px 60px
                rgba(34,52,90,.10);

            max-width:480px;

            margin:auto;

        }


        .assistant-card::before{

            content:"";

            position:absolute;

            width:70px;
            height:70px;

            background:
                var(--wari-or);

            border-radius:50%;

            opacity:.12;

            top:-25px;
            right:-20px;

        }


        .assistant-top{

            display:flex;

            align-items:center;

            gap:13px;

            padding-bottom:18px;

            border-bottom:
                1px solid
                var(--wari-line);

        }


        .assistant-icon{

            width:45px;
            height:45px;

            display:flex;

            align-items:center;

            justify-content:center;

            background:
                var(--wari-indigo-light);

            color:
                var(--wari-indigo);

            border-radius:13px;

            font-size:21px;

        }


        .assistant-title{

            font-weight:800;

            color:
                var(--wari-indigo);

        }


        .online-dot{

            width:8px;
            height:8px;

            display:inline-block;

            background:
                var(--wari-success);

            border-radius:50%;

            margin-right:4px;

        }


        .message-box{

            background:
                var(--wari-bg);

            border:
                1px solid
                var(--wari-line);

            border-radius:14px;

            padding:15px;

            margin:20px 0;

        }


        .message-label{

            font-size:.72rem;

            text-transform:uppercase;

            letter-spacing:.7px;

            color:
                var(--wari-muted);

            font-weight:700;

            margin-bottom:6px;

        }


        .operation-row{

            display:flex;

            justify-content:space-between;

            align-items:center;

            padding:14px 0;

            border-bottom:
                1px solid
                var(--wari-line);

        }


        .operation-name{

            display:flex;

            align-items:center;

            gap:9px;

            font-size:.9rem;

        }


        .operation-value{

            font-weight:800;

        }


        .profit-row{

            display:flex;

            justify-content:space-between;

            align-items:center;

            padding-top:17px;

        }



        /* =====================================================
           SERVICES
        ===================================================== */

        .services-section{

            background:
                var(--wari-card);

            border-top:
                1px solid
                var(--wari-line);

            border-bottom:
                1px solid
                var(--wari-line);

            padding:
                75px 0;

        }


        .section-eyebrow{

            display:inline-block;

            background:
                var(--wari-or-light);

            color:
                var(--wari-indigo);

            border:
                1px solid
                rgba(227,162,60,.3);

            padding:
                7px 14px;

            border-radius:50px;

            font-size:.75rem;

            font-weight:800;

            letter-spacing:.5px;

        }


        .section-title{

            font-size:
                clamp(1.8rem,4vw,2.5rem);

            font-weight:850;

            letter-spacing:-1px;

        }


        .section-subtitle{

            color:
                var(--wari-muted);

            max-width:650px;

            margin:auto;

            line-height:1.7;

        }


        .service-card{

            height:100%;

            padding:25px;

            border:
                1px solid
                var(--wari-line);

            border-radius:17px;

            background:
                var(--wari-bg);

            transition:.2s ease;

        }


        .service-card:hover{

            transform:
                translateY(-4px);

            box-shadow:
                0 15px 35px
                rgba(34,52,90,.08);

        }


        .service-icon{

            width:48px;
            height:48px;

            display:flex;

            align-items:center;

            justify-content:center;

            border-radius:14px;

            background:
                var(--wari-or-light);

            color:
                var(--wari-indigo);

            font-size:21px;

            margin-bottom:17px;

        }


        .service-title{

            font-weight:800;

            margin-bottom:8px;

        }


        .service-text{

            color:
                var(--wari-muted);

            font-size:.9rem;

            line-height:1.65;

            margin:0;

        }



        /* =====================================================
           FACTURATION FEATURE
        ===================================================== */

        .billing-section{

            padding:
                85px 0;

        }


        .billing-box{

            background:
                var(--wari-indigo);

            border-radius:24px;

            padding:45px;

            color:white;

            overflow:hidden;

            position:relative;

        }


        .billing-box::after{

            content:"";

            position:absolute;

            width:280px;
            height:280px;

            border:
                1px solid
                rgba(227,162,60,.35);

            border-radius:50%;

            right:-130px;
            top:-130px;

        }


        .billing-content{

            position:relative;

            z-index:2;

        }


        .billing-title{

            font-size:
                clamp(1.7rem,4vw,2.4rem);

            font-weight:850;

            letter-spacing:-1px;

        }


        .billing-text{

            color:
                rgba(255,255,255,.75);

            line-height:1.7;

            max-width:600px;

        }


        .billing-list{

            list-style:none;

            padding:0;

            margin:25px 0 0;

        }


        .billing-list li{

            display:flex;

            align-items:flex-start;

            gap:10px;

            margin-bottom:13px;

            color:
                rgba(255,255,255,.9);

            font-size:.92rem;

        }


        .billing-list i{

            color:
                var(--wari-or);

            margin-top:2px;

        }


        .invoice-preview{

            background:
                var(--wari-card);

            color:
                var(--wari-text);

            border-radius:16px;

            padding:22px;

            box-shadow:
                0 20px 45px
                rgba(0,0,0,.18);

            position:relative;

            z-index:2;

        }


        .invoice-header{

            display:flex;

            justify-content:space-between;

            align-items:flex-start;

            padding-bottom:15px;

            border-bottom:
                1px solid
                var(--wari-line);

        }


        .invoice-title{

            color:
                var(--wari-indigo);

            font-weight:850;

        }


        .invoice-number{

            font-size:.75rem;

            color:
                var(--wari-muted);

        }


        .invoice-row{

            display:flex;

            justify-content:space-between;

            gap:15px;

            padding:11px 0;

            border-bottom:
                1px solid
                var(--wari-line);

            font-size:.82rem;

        }


        .invoice-total{

            display:flex;

            justify-content:space-between;

            padding-top:16px;

            font-weight:850;

        }



        /* =====================================================
           PRICING
        ===================================================== */

        .pricing-section{

            padding:
                90px 0;

        }


        .pricing-intro{

            max-width:720px;

            margin:
                0 auto 45px;

        }


        .pricing-note{

            display:flex;

            align-items:center;

            justify-content:center;

            gap:8px;

            color:
                var(--wari-muted);

            font-size:.88rem;

            margin-top:15px;

        }


        .pricing-card{

            position:relative;

            height:100%;

            background:
                var(--wari-card);

            border:
                1px solid
                var(--wari-line);

            border-radius:20px;

            padding:30px 26px;

            transition:
                all .22s ease;

            overflow:visible;

        }


        .pricing-card:hover{

            transform:
                translateY(-7px);

            box-shadow:
                0 20px 45px
                rgba(34,52,90,.10);

        }


        .pricing-featured{

            border:
                2px solid
                var(--wari-or);

            box-shadow:
                0 18px 45px
                rgba(227,162,60,.15);

        }


        .pricing-badge{

            position:absolute;

            top:-14px;

            left:50%;

            transform:
                translateX(-50%);

            background:
                var(--wari-or);

            color:
                #251F1A;

            padding:
                7px 17px;

            border-radius:50px;

            font-size:.72rem;

            font-weight:850;

            white-space:nowrap;

        }


        .plan-icon{

            width:52px;
            height:52px;

            display:flex;

            align-items:center;

            justify-content:center;

            background:
                var(--wari-bg);

            color:
                var(--wari-indigo);

            border-radius:15px;

            font-size:22px;

            margin-bottom:20px;

        }


        .pricing-featured .plan-icon{

            background:
                var(--wari-or-light);

        }


        .plan-name{

            font-weight:800;

            font-size:1.05rem;

        }


        .price-wrapper{

            display:flex;

            align-items:baseline;

            gap:5px;

            margin:
                17px 0 7px;

        }


        .price{

            color:
                var(--wari-indigo);

            font-size:2rem;

            line-height:1;

            font-weight:850;

            letter-spacing:-1px;

        }


        .pricing-featured .price{

            color:
                var(--wari-or);

        }


        .price-period{

            color:
                var(--wari-muted);

            font-size:.78rem;

        }


        .plan-description{

            color:
                var(--wari-muted);

            font-size:.84rem;

            min-height:45px;

        }


        .plan-divider{

            height:1px;

            background:
                var(--wari-line);

            margin:
                22px 0;

        }


        .plan-list{

            list-style:none;

            padding:0;

            margin:
                0 0 25px;

        }


        .plan-list li{

            display:flex;

            gap:9px;

            align-items:flex-start;

            color:#514b41;

            font-size:.84rem;

            margin-bottom:12px;

        }


        .plan-list i{

            color:
                var(--wari-success);

            margin-top:2px;

        }


        .plan-button{

            width:100%;

            padding:
                11px 15px;

            border-radius:10px;

            font-weight:750;

        }



        /* =====================================================
           MOBILE FEATURES DANS LES ABONNEMENTS
        ===================================================== */

        .mobile-plan-features{

            display:none;

        }



        /* =====================================================
           CTA
        ===================================================== */

        .cta-section{

            padding-bottom:80px;

        }


        .cta-box{

            position:relative;

            overflow:hidden;

            background:
                var(--wari-indigo);

            border-radius:24px;

            color:white;

            padding:50px;

        }


        .cta-box::after{

            content:"";

            position:absolute;

            width:240px;
            height:240px;

            border:
                1px solid
                rgba(227,162,60,.4);

            border-radius:50%;

            right:-100px;
            top:-110px;

        }


        .cta-content{

            position:relative;

            z-index:2;

        }


        .cta-title{

            font-weight:850;

            font-size:1.8rem;

        }


        .btn-wari-light{

            background:white;

            color:
                var(--wari-indigo);

            border:none;

            font-weight:800;

            border-radius:10px;

        }


        .btn-wari-light:hover{

            background:
                var(--wari-or-light);

            color:
                var(--wari-indigo);

        }



        /* =====================================================
           FOOTER
        ===================================================== */

        .footer-wari{

            background:
                var(--wari-indigo);

            color:
                #C7D0E0;

        }


        .footer-brand{

            color:white;

            font-weight:800;

        }



        /* =====================================================
           MOBILE
        ===================================================== */

        @media(max-width:991.98px){

            .billing-box{

                padding:35px 25px;

            }

        }



        @media(max-width:767.98px){

            .hero{

                padding:
                    55px 0
                    65px;

            }


            .hero-title{

                font-size:2.25rem;

                letter-spacing:-1.2px;

            }


            .hero-text{

                font-size:.98rem;

            }


            .hero-points{

                gap:
                    10px 16px;

            }


            .assistant-card{

                margin-top:15px;

            }


            .services-section{

                padding:
                    60px 0;

            }


            .billing-section{

                padding:
                    60px 0;

            }


            .billing-box{

                padding:
                    30px 20px;

                border-radius:19px;

            }


            .invoice-preview{

                margin-top:15px;

            }


            .pricing-section{

                padding:
                    65px 0;

            }


            /*
             * Abonnements mobiles
             */

            .pricing-grid{

                display:flex;

                flex-direction:column;

                gap:13px;

            }


            .pricing-grid .pricing-item{

                width:100%;

            }


            .pricing-card{

                min-height:0;

                height:auto;

                padding:
                    17px 17px;

                border-radius:15px;

                display:block;

                box-shadow:none;

            }


            .pricing-card:hover{

                transform:none;

                box-shadow:
                    0 8px 22px
                    rgba(34,52,90,.07);

            }


            .pricing-featured{

                border:
                    2px solid
                    var(--wari-or);

            }


            /*
             * Ligne principale
             */

            .pricing-main-row{

                display:flex;

                align-items:center;

                gap:12px;

            }


            .plan-icon{

                flex:
                    0 0 43px;

                width:43px;
                height:43px;

                margin:0;

                border-radius:12px;

                font-size:18px;

            }


            .pricing-card-content{

                flex:1;

                min-width:0;

            }


            .plan-name{

                font-size:.93rem;

                margin-bottom:3px;

            }


            .plan-description{

                min-height:0;

                margin:0;

                font-size:.73rem;

                white-space:nowrap;

                overflow:hidden;

                text-overflow:ellipsis;

            }


            .mobile-price{

                flex:
                    0 0 auto;

                text-align:right;

            }


            .price-wrapper{

                margin:0;

                display:block;

            }


            .price{

                font-size:1.15rem;

                white-space:nowrap;

            }


            .price-period{

                font-size:.68rem;

                margin:
                    2px 0 0!important;

            }


            /*
             * Bouton mobile
             */

            .mobile-plan-button{

                display:flex;

                align-items:center;

                justify-content:center;

                flex:
                    0 0 auto;

                width:36px;
                height:36px;

                padding:0;

                border-radius:10px;

                font-size:0;

            }


            .mobile-plan-button i{

                font-size:15px;

            }


            /*
             * Fonctionnalités visibles sur mobile
             */

            .mobile-plan-features{

                display:block;

                border-top:
                    1px solid
                    var(--wari-line);

                margin-top:15px;

                padding-top:13px;

            }


            .mobile-plan-features-title{

                font-size:.69rem;

                font-weight:800;

                color:
                    var(--wari-indigo);

                text-transform:uppercase;

                letter-spacing:.45px;

                margin-bottom:9px;

            }


            .mobile-feature-grid{

                display:grid;

                grid-template-columns:
                    repeat(2, minmax(0,1fr));

                gap:
                    7px 10px;

            }


            .mobile-feature{

                display:flex;

                align-items:flex-start;

                gap:6px;

                font-size:.69rem;

                line-height:1.3;

                color:#514b41;

            }


            .mobile-feature i{

                color:
                    var(--wari-success);

                font-size:.72rem;

                margin-top:1px;

                flex-shrink:0;

            }


            /*
             * On garde les éléments desktop cachés
             */

            .d-none-mobile-plan{

                display:none!important;

            }


            .pricing-badge{

                top:-9px;

                left:auto;

                right:12px;

                transform:none;

                padding:
                    4px 10px;

                font-size:.6rem;

            }


            .cta-box{

                padding:
                    35px 24px;

                text-align:center;

            }

        }



        /* =====================================================
           TRÈS PETIT ÉCRAN
        ===================================================== */

        @media(max-width:380px){

            .pricing-card{

                padding:
                    15px 13px;

            }


            .pricing-main-row{

                gap:9px;

            }


            .plan-icon{

                flex-basis:39px;

                width:39px;
                height:39px;

            }


            .plan-description{

                font-size:.68rem;

            }


            .price{

                font-size:1.05rem;

            }


            .mobile-plan-button{

                width:32px;
                height:32px;

            }


            .mobile-feature{

                font-size:.65rem;

            }

        }

    </style>

</head>


<body>



<!-- =========================================================
     NAVBAR
========================================================= -->

<nav class="navbar navbar-wari sticky-top">

    <div class="container py-2">

        <div class="d-flex
                    align-items-center
                    justify-content-between
                    w-100">

            <a
                href="/"
                class="navbar-brand brand-wari mb-0"
            >

                WariGo

            </a>


            <div class="d-flex gap-2">

                <a
                    href="{{ route('login') }}"
                    class="btn
                           btn-wari-outline
                           btn-sm
                           px-3"
                >

                    Se connecter

                </a>


                <a
                    href="{{ route('register') }}"
                    class="btn
                           btn-wari-primary
                           btn-sm
                           px-3"
                >

                    S'inscrire

                </a>

            </div>

        </div>

    </div>

</nav>

{{-- =========================================================
     INSTALLATION WariGo
     Visible dès la page d'accueil, avant même la connexion :
     n'importe quel visiteur peut installer l'app sur son
     écran d'accueil pour la (re)découvrir plus tard, même
     sans compte pour l'instant.
========================================================= --}}
<div id="installWariGo" class="container mt-3">
    <div class="card-wari p-3 install-card">
        <div class="d-flex align-items-center justify-content-between gap-3 flex-wrap flex-md-nowrap">
            <div class="d-flex align-items-center gap-3">
                <div class="d-flex align-items-center justify-content-center rounded-3 flex-shrink-0 install-icon-pulse"
                     style="width:44px; height:44px; background:rgba(227,162,60,.18); color:var(--wari-indigo);">
                    <i class="bi bi-phone fs-5"></i>
                </div>
                <div>
                    <div class="fw-bold small">Installer l'application WariGo</div>
                    <div class="text-secondary" style="font-size:12px;">Accédez rapidement à votre outil depuis votre écran d'accueil mobile.</div>
                </div>
            </div>
            <button type="button" id="btnInstallerWariGo" class="btn btn-wari-primary btn-sm flex-shrink-0" style="padding: 4px 14px; font-size: 12px; height: fit-content;">
                <span class="install-badge">Gratuit</span>
                <i class="bi bi-download me-1"></i> Installer
            </button>
        </div>
    </div>
</div>


<!-- =========================================================
     HERO
========================================================= -->

<section class="hero">

    <div class="container hero-content">

        <div class="row
                    align-items-center
                    g-5">


            <!-- TEXTE -->

            <div class="col-lg-6">

                <span class="hero-badge mb-4">

                    <i class="bi bi-stars"></i>

                    5 jours d'essai gratuit

                </span>


                <h1 class="hero-title mb-4">

                    Gérez votre commerce

                    <span class="accent">
                        aussi simplement
                    </span>

                    qu'un message

                </h1>


                <p class="hero-text mb-4">

                    Enregistrez vos ventes et vos dépenses,
                    suivez automatiquement vos bénéfices,
                    créez vos factures et conservez votre
                    historique dans un seul espace.

                    Avec l'Assistant WariGo,
                    certaines opérations peuvent même être
                    enregistrées à partir d'un simple message.

                </p>


                <div class="d-flex
                            gap-2
                            flex-wrap">

                    <a
                        href="{{ route('register') }}"
                        class="btn
                               btn-wari-primary
                               btn-lg
                               px-4"
                    >

                        <i class="bi bi-rocket-takeoff me-2"></i>

                        S'inscrire gratuitement

                    </a>


                    <a
                        href="#offres"
                        class="btn
                               btn-wari-outline
                               btn-lg
                               px-4"
                    >

                        Voir les offres

                    </a>

                </div>


                <div class="hero-points">

                    <div class="hero-point">

                        <i class="bi bi-check-circle-fill"></i>

                        Ventes et dépenses

                    </div>


                    <div class="hero-point">

                        <i class="bi bi-check-circle-fill"></i>

                        Facturation

                    </div>


                    <div class="hero-point">

                        <i class="bi bi-check-circle-fill"></i>

                        Assistant IA

                    </div>


                    <div class="hero-point">

                        <i class="bi bi-check-circle-fill"></i>

                        5 jours gratuits

                    </div>

                </div>

            </div>



            <!-- ASSISTANT -->

            <div class="col-lg-6">

                <div class="assistant-card">

                    <div class="assistant-top">

                        <div class="assistant-icon">

                            <i class="bi bi-robot"></i>

                        </div>


                        <div class="flex-grow-1">

                            <div class="assistant-title">

                                Mon Assistant WariGo

                            </div>


                            <small class="text-muted">

                                <span class="online-dot"></span>

                                Prêt à enregistrer

                            </small>

                        </div>


                        <i
                            class="bi
                                   bi-three-dots-vertical
                                   text-muted"
                        ></i>

                    </div>


                    <div class="message-box">

                        <div class="message-label">

                            Votre message

                        </div>


                        <div class="fst-italic">

                            « J'ai vendu 3 chemises à
                            5 000 F et payé 2 000 F
                            de transport »

                        </div>

                    </div>


                    <div class="operation-row">

                        <div class="operation-name">

                            <i
                                class="bi
                                       bi-arrow-up-circle-fill
                                       text-success"
                            ></i>

                            <span>
                                Vente — Chemises
                            </span>

                        </div>


                        <span
                            class="operation-value
                                   text-success"
                        >

                            +5 000 F

                        </span>

                    </div>


                    <div class="operation-row">

                        <div class="operation-name">

                            <i
                                class="bi
                                       bi-arrow-down-circle-fill
                                       text-danger"
                            ></i>

                            <span>
                                Dépense — Transport
                            </span>

                        </div>


                        <span
                            class="operation-value
                                   text-danger"
                        >

                            -2 000 F

                        </span>

                    </div>


                    <div class="profit-row">

                        <span class="fw-bold">

                            Bénéfice

                        </span>


                        <span
                            class="fw-bold fs-5"
                            style="
                                color:var(--wari-indigo);
                            "
                        >

                            3 000 F

                        </span>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>



<!-- =========================================================
     SERVICES
========================================================= -->

<section class="services-section">

    <div class="container">

        <div class="text-center mb-5">

            <span class="section-eyebrow">

                CE QUE WariGo VOUS PERMET DE FAIRE

            </span>


            <h2 class="section-title mt-3 mb-2">

                Plus qu'un simple carnet de comptes

            </h2>


            <p class="section-subtitle">

                WariGo rassemble les outils essentiels
                dont un commerçant a besoin pour suivre
                son activité sans rendre sa gestion compliquée.

            </p>

        </div>


        <div class="row g-3 g-lg-4">


            <!-- VENTES -->

            <div class="col-12 col-md-6 col-lg-4">

                <div class="service-card">

                    <div class="service-icon">

                        <i class="bi bi-cart-check"></i>

                    </div>


                    <h5 class="service-title">

                        Gestion des ventes

                    </h5>


                    <p class="service-text">

                        Enregistrez vos ventes rapidement
                        et gardez une trace de votre activité
                        commerciale.

                    </p>

                </div>

            </div>



            <!-- DEPENSES -->

            <div class="col-12 col-md-6 col-lg-4">

                <div class="service-card">

                    <div class="service-icon">

                        <i class="bi bi-wallet2"></i>

                    </div>


                    <h5 class="service-title">

                        Gestion des dépenses

                    </h5>


                    <p class="service-text">

                        Enregistrez vos dépenses et distinguez
                        clairement l'argent qui entre de celui
                        qui sort.

                    </p>

                </div>

            </div>



            <!-- BENEFICE -->

            <div class="col-12 col-md-6 col-lg-4">

                <div class="service-card">

                    <div class="service-icon">

                        <i class="bi bi-graph-up-arrow"></i>

                    </div>


                    <h5 class="service-title">

                        Bénéfice automatique

                    </h5>


                    <p class="service-text">

                        WariGo calcule vos résultats à partir
                        des opérations enregistrées afin de
                        vous permettre de suivre votre activité.

                    </p>

                </div>

            </div>



            <!-- ASSISTANT -->

            <div class="col-12 col-md-6 col-lg-4">

                <div class="service-card">

                    <div class="service-icon">

                        <i class="bi bi-robot"></i>

                    </div>


                    <h5 class="service-title">

                        Assistant WariGo

                    </h5>


                    <p class="service-text">

                        Décrivez votre opération avec vos propres
                        mots et l'assistant vous aide à identifier
                        les informations nécessaires.

                    </p>

                </div>

            </div>



            <!-- FACTURES -->

            <div class="col-12 col-md-6 col-lg-4">

                <div class="service-card">

                    <div class="service-icon">

                        <i class="bi bi-receipt"></i>

                    </div>


                    <h5 class="service-title">

                        Création de factures

                    </h5>


                    <p class="service-text">

                        Créez vos factures depuis votre espace
                        et conservez les informations de vos
                        documents commerciaux.

                    </p>

                </div>

            </div>



            <!-- PDF -->

            <div class="col-12 col-md-6 col-lg-4">

                <div class="service-card">

                    <div class="service-icon">

                        <i class="bi bi-file-earmark-pdf"></i>

                    </div>


                    <h5 class="service-title">

                        Factures PDF

                    </h5>


                    <p class="service-text">

                        Générez vos factures au format PDF
                        afin de pouvoir les utiliser et les
                        transmettre facilement.

                    </p>

                </div>

            </div>



            <!-- NUMERO -->

            <div class="col-12 col-md-6 col-lg-4">

                <div class="service-card">

                    <div class="service-icon">

                        <i class="bi bi-hash"></i>

                    </div>


                    <h5 class="service-title">

                        Numérotation des factures

                    </h5>


                    <p class="service-text">

                        Chaque facture peut disposer de son
                        numéro propre pour faciliter son
                        identification et son suivi.

                    </p>

                </div>

            </div>



            <!-- HISTORIQUE -->

            <div class="col-12 col-md-6 col-lg-4">

                <div class="service-card">

                    <div class="service-icon">

                        <i class="bi bi-clock-history"></i>

                    </div>


                    <h5 class="service-title">

                        Historique

                    </h5>


                    <p class="service-text">

                        Retrouvez vos opérations et vos
                        informations précédentes dans votre
                        espace de gestion.

                    </p>

                </div>

            </div>



            <!-- TABLEAU -->

            <div class="col-12 col-md-6 col-lg-4">

                <div class="service-card">

                    <div class="service-icon">

                        <i class="bi bi-speedometer2"></i>

                    </div>


                    <h5 class="service-title">

                        Tableau de bord

                    </h5>


                    <p class="service-text">

                        Visualisez rapidement les informations
                        importantes de votre activité depuis
                        un seul espace.

                    </p>

                </div>

            </div>

        </div>

    </div>

</section>



<!-- =========================================================
     FACTURATION
========================================================= -->

<section class="billing-section">

    <div class="container">

        <div class="billing-box">

            <div class="billing-content">

                <div class="row
                            align-items-center
                            g-5">


                    <div class="col-lg-6">

                        <span
                            class="badge
                                   rounded-pill
                                   px-3
                                   py-2
                                   mb-3"
                            style="
                                background:
                                rgba(227,162,60,.16);
                                color:
                                var(--wari-or);
                                border:
                                1px solid
                                rgba(227,162,60,.35);
                            "
                        >

                            FACTURATION

                        </span>


                        <h2 class="billing-title mb-3">

                            Créez vos factures
                            directement avec WariGo

                        </h2>


                        <p class="billing-text">

                            WariGo ne sert pas uniquement
                            à enregistrer vos ventes et vos
                            dépenses. Vous disposez également
                            d'un système de facturation intégré
                            à votre espace de gestion.

                        </p>


                        <ul class="billing-list">

                            <li>

                                <i class="bi bi-check-circle-fill"></i>

                                Création de factures

                            </li>


                            <li>

                                <i class="bi bi-check-circle-fill"></i>

                                Numéro de facture

                            </li>


                            <li>

                                <i class="bi bi-check-circle-fill"></i>

                                Informations client

                            </li>


                            <li>

                                <i class="bi bi-check-circle-fill"></i>

                                Génération au format PDF

                            </li>


                            <li>

                                <i class="bi bi-check-circle-fill"></i>

                                Conservation de l'historique

                            </li>

                        </ul>

                    </div>



                    <div class="col-lg-6">

                        <div class="invoice-preview">


                            <div class="invoice-header">

                                <div>

                                    <div class="invoice-title">

                                        FACTURE

                                    </div>


                                    <div class="invoice-number">

                                        N° WG-2026-001

                                    </div>

                                </div>


                                <i
                                    class="bi
                                           bi-file-earmark-pdf
                                           fs-3"
                                    style="
                                        color:
                                        var(--wari-danger);
                                    "
                                ></i>

                            </div>


                            <div class="invoice-row">

                                <span>

                                    Chemises

                                </span>


                                <strong>

                                    15 000 F

                                </strong>

                            </div>


                            <div class="invoice-row">

                                <span>

                                    Pantalons

                                </span>


                                <strong>

                                    20 000 F

                                </strong>

                            </div>


                            <div class="invoice-row">

                                <span>

                                    Accessoires

                                </span>


                                <strong>

                                    5 000 F

                                </strong>

                            </div>


                            <div class="invoice-total">

                                <span>

                                    TOTAL

                                </span>


                                <span
                                    style="
                                        color:
                                        var(--wari-indigo);
                                    "
                                >

                                    40 000 F

                                </span>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>



<!-- =========================================================
     OFFRES
========================================================= -->

<section
    id="offres"
    class="pricing-section"
>

    <div class="container">


        <div class="pricing-intro text-center">

            <span class="section-eyebrow">

                NOS OFFRES

            </span>


            <h2 class="section-title mt-3 mb-2">

                Toutes les fonctionnalités,
                un seul WariGo

            </h2>


            <p class="section-subtitle">

                Quel que soit l'abonnement choisi,
                vous retrouvez les fonctionnalités essentielles
                de WariGo. La différence principale est la
                durée d'accès à votre espace.

            </p>


            <div class="pricing-note">

                <i class="bi bi-shield-check"></i>

                5 jours gratuits pour découvrir WariGo

            </div>

        </div>



        <div
            class="row
                   g-3
                   g-lg-4
                   pricing-grid"
        >



            <!-- =================================================
                 ESSAI
            ================================================= -->

            <div
                class="col-12
                       col-lg
                       pricing-item"
            >

                <div class="pricing-card">


                    <div class="pricing-main-row">

                        <div class="plan-icon">

                            <i class="bi bi-gift"></i>

                        </div>


                        <div class="pricing-card-content">

                            <div class="plan-name">

                                Essai

                            </div>


                            <p class="plan-description">

                                Découvre WariGo sans engagement.

                            </p>

                        </div>


                        <div class="mobile-price">

                            <div class="price-wrapper">

                                <span class="price">

                                    Gratuit

                                </span>

                            </div>


                            <div class="price-period">

                                5 jours

                            </div>

                        </div>


                        <a
                            href="{{ route('register') }}"
                            class="btn
                                   btn-wari-outline
                                   mobile-plan-button
                                   d-lg-none"
                            aria-label="Commencer gratuitement"
                        >

                            <i class="bi bi-arrow-right"></i>

                        </a>

                    </div>



                    <!-- MOBILE -->

                    <div class="mobile-plan-features">

                        <div class="mobile-plan-features-title">

                            Fonctionnalités incluses

                        </div>


                        <div class="mobile-feature-grid">

                            <div class="mobile-feature">

                                <i class="bi bi-check-circle-fill"></i>

                                Ventes et dépenses

                            </div>


                            <div class="mobile-feature">

                                <i class="bi bi-check-circle-fill"></i>

                                Assistant IA

                            </div>


                            <div class="mobile-feature">

                                <i class="bi bi-check-circle-fill"></i>

                                Bénéfice automatique

                            </div>


                            <div class="mobile-feature">

                                <i class="bi bi-check-circle-fill"></i>

                                Tableau de bord

                            </div>


                            <div class="mobile-feature">

                                <i class="bi bi-check-circle-fill"></i>

                                Facturation

                            </div>


                            <div class="mobile-feature">

                                <i class="bi bi-check-circle-fill"></i>

                                Numérotation

                            </div>


                            <div class="mobile-feature">

                                <i class="bi bi-check-circle-fill"></i>

                                PDF

                            </div>


                            <div class="mobile-feature">

                                <i class="bi bi-check-circle-fill"></i>

                                Historique

                            </div>

                        </div>

                    </div>



                    <!-- DESKTOP -->

                    <div class="d-none d-lg-block w-100">

                        <div class="price-wrapper">

                            <span class="price">

                                Gratuit

                            </span>

                        </div>


                        <div class="price-period mb-3">

                            5 jours

                        </div>


                        <div class="plan-divider"></div>


                        <ul class="plan-list">

                            <li>
                                <i class="bi bi-check-circle-fill"></i>
                                Ventes et dépenses
                            </li>

                            <li>
                                <i class="bi bi-check-circle-fill"></i>
                                Assistant IA
                            </li>

                            <li>
                                <i class="bi bi-check-circle-fill"></i>
                                Bénéfice automatique
                            </li>

                            <li>
                                <i class="bi bi-check-circle-fill"></i>
                                Tableau de bord
                            </li>

                            <li>
                                <i class="bi bi-check-circle-fill"></i>
                                Facturation
                            </li>

                            <li>
                                <i class="bi bi-check-circle-fill"></i>
                                Numérotation des factures
                            </li>

                            <li>
                                <i class="bi bi-check-circle-fill"></i>
                                Génération PDF
                            </li>

                            <li>
                                <i class="bi bi-check-circle-fill"></i>
                                Historique
                            </li>

                        </ul>


                        <a
                            href="{{ route('register') }}"
                            class="btn
                                   btn-wari-outline
                                   plan-button"
                        >

                            Commencer gratuitement

                        </a>

                    </div>

                </div>

            </div>



            <!-- =================================================
                 7 JOURS
            ================================================= -->

            <div
                class="col-12
                       col-lg
                       pricing-item"
            >

                <div class="pricing-card">


                    <div class="pricing-main-row">

                        <div class="plan-icon">

                            <i class="bi bi-calendar-week"></i>

                        </div>


                        <div class="pricing-card-content">

                            <div class="plan-name">

                                Hebdomadaire

                            </div>


                            <p class="plan-description">

                                Utilise WariGo semaine après semaine.

                            </p>

                        </div>


                        <div class="mobile-price">

                            <div class="price-wrapper">

                                <span class="price">

                                    600

                                </span>

                            </div>


                            <div class="price-period">

                                / 7 jours

                            </div>

                        </div>


                        <a
                            href="{{ route('register') }}"
                            class="btn
                                   btn-wari-outline
                                   mobile-plan-button
                                   d-lg-none"
                            aria-label="Choisir cette offre"
                        >

                            <i class="bi bi-arrow-right"></i>

                        </a>

                    </div>



                    <div class="mobile-plan-features">

                        <div class="mobile-plan-features-title">

                            Fonctionnalités incluses

                        </div>


                        <div class="mobile-feature-grid">

                            <div class="mobile-feature">
                                <i class="bi bi-check-circle-fill"></i>
                                Ventes et dépenses
                            </div>

                            <div class="mobile-feature">
                                <i class="bi bi-check-circle-fill"></i>
                                Assistant IA
                            </div>

                            <div class="mobile-feature">
                                <i class="bi bi-check-circle-fill"></i>
                                Bénéfice automatique
                            </div>

                            <div class="mobile-feature">
                                <i class="bi bi-check-circle-fill"></i>
                                Tableau de bord
                            </div>

                            <div class="mobile-feature">
                                <i class="bi bi-check-circle-fill"></i>
                                Facturation
                            </div>

                            <div class="mobile-feature">
                                <i class="bi bi-check-circle-fill"></i>
                                Numérotation
                            </div>

                            <div class="mobile-feature">
                                <i class="bi bi-check-circle-fill"></i>
                                PDF
                            </div>

                            <div class="mobile-feature">
                                <i class="bi bi-check-circle-fill"></i>
                                Historique
                            </div>

                        </div>

                    </div>



                    <div class="d-none d-lg-block w-100">

                        <div class="price-wrapper">

                            <span class="price">

                                600

                            </span>

                        </div>


                        <div class="price-period mb-3">

                            FCFA / 7 jours

                        </div>


                        <div class="plan-divider"></div>


                        <ul class="plan-list">

                            <li>
                                <i class="bi bi-check-circle-fill"></i>
                                Ventes et dépenses
                            </li>

                            <li>
                                <i class="bi bi-check-circle-fill"></i>
                                Assistant IA
                            </li>

                            <li>
                                <i class="bi bi-check-circle-fill"></i>
                                Bénéfice automatique
                            </li>

                            <li>
                                <i class="bi bi-check-circle-fill"></i>
                                Tableau de bord
                            </li>

                            <li>
                                <i class="bi bi-check-circle-fill"></i>
                                Facturation
                            </li>

                            <li>
                                <i class="bi bi-check-circle-fill"></i>
                                Numérotation des factures
                            </li>

                            <li>
                                <i class="bi bi-check-circle-fill"></i>
                                Génération PDF
                            </li>

                            <li>
                                <i class="bi bi-check-circle-fill"></i>
                                Historique
                            </li>

                        </ul>


                        <a
                            href="{{ route('register') }}"
                            class="btn
                                   btn-wari-outline
                                   plan-button"
                        >

                            Choisir cette offre

                        </a>

                    </div>

                </div>

            </div>



            <!-- =================================================
                 15 JOURS
            ================================================= -->

            <div
                class="col-12
                       col-lg
                       pricing-item"
            >

                <div
                    class="pricing-card
                           pricing-featured"
                >


                    <span class="pricing-badge">

                        POPULAIRE

                    </span>


                    <div class="pricing-main-row">

                        <div class="plan-icon">

                            <i class="bi bi-calendar2-week"></i>

                        </div>


                        <div class="pricing-card-content">

                            <div class="plan-name">

                                15 jours

                            </div>


                            <p class="plan-description">

                                Le bon compromis pour démarrer.

                            </p>

                        </div>


                        <div class="mobile-price">

                            <div class="price-wrapper">

                                <span class="price">

                                    900

                                </span>

                            </div>


                            <div class="price-period">

                                / 15 jours

                            </div>

                        </div>


                        <a
                            href="{{ route('register') }}"
                            class="btn
                                   btn-wari-primary
                                   mobile-plan-button
                                   d-lg-none"
                            aria-label="Choisir cette offre"
                        >

                            <i class="bi bi-arrow-right"></i>

                        </a>

                    </div>



                    <div class="mobile-plan-features">

                        <div class="mobile-plan-features-title">

                            Fonctionnalités incluses

                        </div>


                        <div class="mobile-feature-grid">

                            <div class="mobile-feature">
                                <i class="bi bi-check-circle-fill"></i>
                                Ventes et dépenses
                            </div>

                            <div class="mobile-feature">
                                <i class="bi bi-check-circle-fill"></i>
                                Assistant IA
                            </div>

                            <div class="mobile-feature">
                                <i class="bi bi-check-circle-fill"></i>
                                Bénéfice automatique
                            </div>

                            <div class="mobile-feature">
                                <i class="bi bi-check-circle-fill"></i>
                                Tableau de bord
                            </div>

                            <div class="mobile-feature">
                                <i class="bi bi-check-circle-fill"></i>
                                Facturation
                            </div>

                            <div class="mobile-feature">
                                <i class="bi bi-check-circle-fill"></i>
                                Numérotation
                            </div>

                            <div class="mobile-feature">
                                <i class="bi bi-check-circle-fill"></i>
                                PDF
                            </div>

                            <div class="mobile-feature">
                                <i class="bi bi-check-circle-fill"></i>
                                Historique
                            </div>

                        </div>

                    </div>



                    <div class="d-none d-lg-block w-100">

                        <div class="price-wrapper">

                            <span class="price">

                                900

                            </span>

                        </div>


                        <div class="price-period mb-3">

                            FCFA / 15 jours

                        </div>


                        <div class="plan-divider"></div>


                        <ul class="plan-list">

                            <li>
                                <i class="bi bi-check-circle-fill"></i>
                                Ventes et dépenses
                            </li>

                            <li>
                                <i class="bi bi-check-circle-fill"></i>
                                Assistant IA
                            </li>

                            <li>
                                <i class="bi bi-check-circle-fill"></i>
                                Bénéfice automatique
                            </li>

                            <li>
                                <i class="bi bi-check-circle-fill"></i>
                                Tableau de bord
                            </li>

                            <li>
                                <i class="bi bi-check-circle-fill"></i>
                                Facturation
                            </li>

                            <li>
                                <i class="bi bi-check-circle-fill"></i>
                                Numérotation des factures
                            </li>

                            <li>
                                <i class="bi bi-check-circle-fill"></i>
                                Génération PDF
                            </li>

                            <li>
                                <i class="bi bi-check-circle-fill"></i>
                                Historique
                            </li>

                        </ul>


                        <a
                            href="{{ route('register') }}"
                            class="btn
                                   btn-wari-primary
                                   plan-button"
                        >

                            Choisir cette offre

                        </a>

                    </div>

                </div>

            </div>



            <!-- =================================================
                 MENSUEL
            ================================================= -->

            <div
                class="col-12
                       col-lg
                       pricing-item"
            >

                <div class="pricing-card">


                    <div class="pricing-main-row">

                        <div class="plan-icon">

                            <i class="bi bi-calendar-check"></i>

                        </div>


                        <div class="pricing-card-content">

                            <div class="plan-name">

                                Mensuel

                            </div>


                            <p class="plan-description">

                                Pour les utilisateurs réguliers.

                            </p>

                        </div>


                        <div class="mobile-price">

                            <div class="price-wrapper">

                                <span class="price">

                                    1 650

                                </span>

                            </div>


                            <div class="price-period">

                                / mois

                            </div>

                        </div>


                        <a
                            href="{{ route('register') }}"
                            class="btn
                                   btn-wari-primary
                                   mobile-plan-button
                                   d-lg-none"
                            aria-label="Choisir cette offre"
                        >

                            <i class="bi bi-arrow-right"></i>

                        </a>

                    </div>



                    <div class="mobile-plan-features">

                        <div class="mobile-plan-features-title">

                            Fonctionnalités incluses

                        </div>


                        <div class="mobile-feature-grid">

                            <div class="mobile-feature">
                                <i class="bi bi-check-circle-fill"></i>
                                Ventes et dépenses
                            </div>

                            <div class="mobile-feature">
                                <i class="bi bi-check-circle-fill"></i>
                                Assistant IA
                            </div>

                            <div class="mobile-feature">
                                <i class="bi bi-check-circle-fill"></i>
                                Bénéfice automatique
                            </div>

                            <div class="mobile-feature">
                                <i class="bi bi-check-circle-fill"></i>
                                Tableau de bord
                            </div>

                            <div class="mobile-feature">
                                <i class="bi bi-check-circle-fill"></i>
                                Facturation
                            </div>

                            <div class="mobile-feature">
                                <i class="bi bi-check-circle-fill"></i>
                                Numérotation
                            </div>

                            <div class="mobile-feature">
                                <i class="bi bi-check-circle-fill"></i>
                                PDF
                            </div>

                            <div class="mobile-feature">
                                <i class="bi bi-check-circle-fill"></i>
                                Historique
                            </div>

                        </div>

                    </div>



                    <div class="d-none d-lg-block w-100">

                        <div class="price-wrapper">

                            <span class="price">

                                1 650

                            </span>

                        </div>


                        <div class="price-period mb-3">

                            FCFA / mois

                        </div>


                        <div class="plan-divider"></div>


                        <ul class="plan-list">

                            <li>
                                <i class="bi bi-check-circle-fill"></i>
                                Ventes et dépenses
                            </li>

                            <li>
                                <i class="bi bi-check-circle-fill"></i>
                                Assistant IA
                            </li>

                            <li>
                                <i class="bi bi-check-circle-fill"></i>
                                Bénéfice automatique
                            </li>

                            <li>
                                <i class="bi bi-check-circle-fill"></i>
                                Tableau de bord
                            </li>

                            <li>
                                <i class="bi bi-check-circle-fill"></i>
                                Facturation
                            </li>

                            <li>
                                <i class="bi bi-check-circle-fill"></i>
                                Numérotation des factures
                            </li>

                            <li>
                                <i class="bi bi-check-circle-fill"></i>
                                Génération PDF
                            </li>

                            <li>
                                <i class="bi bi-check-circle-fill"></i>
                                Historique
                            </li>

                        </ul>


                        <a
                            href="{{ route('register') }}"
                            class="btn
                                   btn-wari-primary
                                   plan-button"
                        >

                            Choisir cette offre

                        </a>

                    </div>

                </div>

            </div>



            <!-- =================================================
                 3 MOIS
            ================================================= -->

            <div
                class="col-12
                       col-lg
                       pricing-item"
            >

                <div class="pricing-card">


                    <div class="pricing-main-row">

                        <div class="plan-icon">

                            <i class="bi bi-calendar3"></i>

                        </div>


                        <div class="pricing-card-content">

                            <div class="plan-name">

                                3 mois

                            </div>


                            <p class="plan-description">

                                Profite de WariGo plus longtemps.

                            </p>

                        </div>


                        <div class="mobile-price">

                            <div class="price-wrapper">

                                <span class="price">

                                    4 500

                                </span>

                            </div>


                            <div class="price-period">

                                / 3 mois

                            </div>

                        </div>


                        <a
                            href="{{ route('register') }}"
                            class="btn
                                   btn-wari-outline
                                   mobile-plan-button
                                   d-lg-none"
                            aria-label="Choisir cette offre"
                        >

                            <i class="bi bi-arrow-right"></i>

                        </a>

                    </div>



                    <div class="mobile-plan-features">

                        <div class="mobile-plan-features-title">

                            Fonctionnalités incluses

                        </div>


                        <div class="mobile-feature-grid">

                            <div class="mobile-feature">
                                <i class="bi bi-check-circle-fill"></i>
                                Ventes et dépenses
                            </div>

                            <div class="mobile-feature">
                                <i class="bi bi-check-circle-fill"></i>
                                Assistant IA
                            </div>

                            <div class="mobile-feature">
                                <i class="bi bi-check-circle-fill"></i>
                                Bénéfice automatique
                            </div>

                            <div class="mobile-feature">
                                <i class="bi bi-check-circle-fill"></i>
                                Tableau de bord
                            </div>

                            <div class="mobile-feature">
                                <i class="bi bi-check-circle-fill"></i>
                                Facturation
                            </div>

                            <div class="mobile-feature">
                                <i class="bi bi-check-circle-fill"></i>
                                Numérotation
                            </div>

                            <div class="mobile-feature">
                                <i class="bi bi-check-circle-fill"></i>
                                PDF
                            </div>

                            <div class="mobile-feature">
                                <i class="bi bi-check-circle-fill"></i>
                                Historique
                            </div>

                        </div>

                    </div>



                    <div class="d-none d-lg-block w-100">

                        <div class="price-wrapper">

                            <span class="price">

                                4 500

                            </span>

                        </div>


                        <div class="price-period mb-3">

                            FCFA / 3 mois

                        </div>


                        <div class="plan-divider"></div>


                        <ul class="plan-list">

                            <li>
                                <i class="bi bi-check-circle-fill"></i>
                                Ventes et dépenses
                            </li>

                            <li>
                                <i class="bi bi-check-circle-fill"></i>
                                Assistant IA
                            </li>

                            <li>
                                <i class="bi bi-check-circle-fill"></i>
                                Bénéfice automatique
                            </li>

                            <li>
                                <i class="bi bi-check-circle-fill"></i>
                                Tableau de bord
                            </li>

                            <li>
                                <i class="bi bi-check-circle-fill"></i>
                                Facturation
                            </li>

                            <li>
                                <i class="bi bi-check-circle-fill"></i>
                                Numérotation des factures
                            </li>

                            <li>
                                <i class="bi bi-check-circle-fill"></i>
                                Génération PDF
                            </li>

                            <li>
                                <i class="bi bi-check-circle-fill"></i>
                                Historique
                            </li>

                        </ul>


                        <a
                            href="{{ route('register') }}"
                            class="btn
                                   btn-wari-outline
                                   plan-button"
                        >

                            Choisir cette offre

                        </a>

                    </div>

                </div>

            </div>

        </div>



        <div class="text-center mt-4">

            <small class="text-muted">

                <i class="bi bi-shield-check me-1"></i>

                Paiement sécurisé
                •
                Aucun engagement
                •
                Choisissez votre durée

            </small>

        </div>

    </div>

</section>



<!-- =========================================================
     CTA
========================================================= -->

<section class="cta-section">

    <div class="container">

        <div class="cta-box">

            <div class="cta-content">

                <div class="row
                            align-items-center
                            g-4">


                    <div class="col-lg-8">

                        <h3 class="cta-title mb-2">

                            Prêt à simplifier votre commerce ?

                        </h3>


                        <p class="mb-0 opacity-75">

                            Essayez WariGo gratuitement pendant
                            5 jours et découvrez une manière plus
                            simple de gérer vos ventes, vos dépenses
                            et vos factures.

                        </p>

                    </div>


                    <div class="col-lg-4 text-lg-end">

                        <a
                            href="{{ route('register') }}"
                            class="btn
                                   btn-wari-light
                                   btn-lg
                                   px-4"
                        >

                            Commencer gratuitement

                            <i
                                class="bi
                                       bi-arrow-right
                                       ms-2"
                            ></i>

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>



<!-- =========================================================
     FOOTER
========================================================= -->

<footer class="footer-wari py-4">

    <div class="container">

        <div class="row
                    align-items-center
                    g-3">


            <div class="col-md-6">

                <div class="footer-brand mb-1">

                    WariGo

                </div>


                <small>

                    Gérez vos ventes,
                    dépenses et factures simplement.

                </small>

            </div>


            <div class="col-md-6 text-md-end">

                <small>

                    &copy; {{ date('Y') }} WariGo.
                    Tous droits réservés.

                </small>

            </div>

        </div>

    </div>

</footer>



<!-- Bootstrap JS -->

<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
></script>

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
     * on capture juste l'événement pour déclencher le prompt
     * natif au clic quand il est disponible.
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

    const isStandalone =
        window.matchMedia('(display-mode: standalone)').matches ||
        window.matchMedia('(display-mode: fullscreen)').matches ||
        window.navigator.standalone === true;

    if (isStandalone) {
        installBox.style.display = 'none';
        return;
    }

    const isIOS = /iphone|ipad|ipod/i.test(window.navigator.userAgent) && !window.MSStream;

    /*
    |--------------------------------------------------------------------------
    | Affichage par défaut
    |--------------------------------------------------------------------------
    | Le bouton reste visible que le navigateur juge (ou non) le
    | site installable pour le moment. Le clic propose alors le
    | vrai prompt natif s'il est disponible, sinon des
    | instructions manuelles.
    |--------------------------------------------------------------------------
    */

    installBox.style.display = 'block';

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

<script>
if('serviceWorker' in navigator){
    navigator.serviceWorker
        .register("{{ asset('sw.js') }}")
        .catch(console.error);
}
</script>

</body>

</html>