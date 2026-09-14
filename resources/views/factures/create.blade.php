@extends('layouts.app')

@section('content')

<div class="container-fluid py-4">

    <div class="row justify-content-center">

        <div class="col-12 col-md-10 col-lg-9 col-xl-8 col-xxl-7">

            {{-- En-tête --}}
            <div class="d-flex flex-column flex-md-row
                        justify-content-between
                        align-items-md-center
                        gap-3 mb-4">

                <div class="text-center text-md-start">
                    <h3 class="fw-bold mb-1">
                        Nouvelle facture
                    </h3>

                    <p class="text-muted mb-0">
                        Créez une facture pour votre client.
                    </p>
                </div>

                <div class="text-center text-md-end">

                    <span class="badge bg-primary-subtle text-primary fs-6 px-3 py-2">
                        {{ $quota['restantes'] }}
                        facture{{ $quota['restantes'] > 1 ? 's' : '' }}
                        restante{{ $quota['restantes'] > 1 ? 's' : '' }}
                    </span>

                    <div class="small text-muted mt-1">
                        {{ $quota['utilisees'] }}
                        / {{ $quota['limite'] }} utilisées
                    </div>

                </div>

            </div>


            {{-- Messages --}}
            @if(session('status'))

                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('status') }}

                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="alert">
                    </button>
                </div>

            @endif


            @if($errors->any())

                <div class="alert alert-danger">

                    <strong>
                        Vérifiez les informations saisies.
                    </strong>

                    <ul class="mb-0 mt-2">

                        @foreach($errors->all() as $error)

                            <li>{{ $error }}</li>

                        @endforeach

                    </ul>

                </div>

            @endif


            {{-- Carte principale --}}
            <div class="card border-0 shadow-sm">

                <div class="card-body p-3 p-sm-4 p-lg-5">

                    <form
                        method="POST"
                        action="{{ route('factures.store') }}"
                    >

                        @csrf


                        {{-- CLIENT --}}
                        <div class="mb-4">

                            <h5 class="fw-bold mb-3">
                                Informations du client
                            </h5>

                            <div class="row g-3">

                                <div class="col-12 col-md-6">

                                    <label class="form-label fw-semibold">
                                        Nom du client *
                                    </label>

                                    <input
                                        type="text"
                                        name="client_nom"
                                        class="form-control form-control-lg"
                                        value="{{ old('client_nom') }}"
                                        placeholder="Nom ou raison sociale"
                                        required
                                    >

                                </div>


                                <div class="col-12 col-md-6">

                                    <label class="form-label fw-semibold">
                                        Téléphone
                                    </label>

                                    <input
                                        type="text"
                                        name="client_telephone"
                                        class="form-control form-control-lg"
                                        value="{{ old('client_telephone') }}"
                                        placeholder="+229 XX XX XX XX"
                                    >

                                </div>


                                <div class="col-12 col-md-6">

                                    <label class="form-label fw-semibold">
                                        Email
                                    </label>

                                    <input
                                        type="email"
                                        name="client_email"
                                        class="form-control form-control-lg"
                                        value="{{ old('client_email') }}"
                                        placeholder="client@email.com"
                                    >

                                </div>


                                <div class="col-12 col-md-6">

                                    <label class="form-label fw-semibold">
                                        Date de facture *
                                    </label>

                                    <input
                                        type="date"
                                        name="date_facture"
                                        class="form-control form-control-lg"
                                        value="{{ old(
                                            'date_facture',
                                            now()->format('Y-m-d')
                                        ) }}"
                                        required
                                    >

                                </div>


                                <div class="col-12">

                                    <label class="form-label fw-semibold">
                                        Adresse
                                    </label>

                                    <textarea
                                        name="client_adresse"
                                        rows="2"
                                        class="form-control"
                                        placeholder="Adresse du client"
                                    >{{ old('client_adresse') }}</textarea>

                                </div>

                            </div>

                        </div>


                        <hr class="my-4">


                        {{-- ARTICLES --}}
                        <div>

                            <div class="d-flex
                                        flex-column flex-sm-row
                                        justify-content-between
                                        align-items-sm-center
                                        gap-2
                                        mb-3">

                                <h5 class="fw-bold mb-0">
                                    Produits / Services
                                </h5>

                                <button
                                    type="button"
                                    class="btn btn-outline-primary"
                                    id="ajouter-ligne"
                                >
                                    + Ajouter
                                </button>

                            </div>


                            <div id="lignes">

                                <div class="facture-ligne border rounded-3 p-3 mb-3">

                                    <div class="row g-3">

                                        <div class="col-12">

                                            <label class="form-label">
                                                Désignation *
                                            </label>

                                            <input
                                                type="text"
                                                name="designation[]"
                                                class="form-control"
                                                placeholder="Ex : Sac de riz"
                                                required
                                            >

                                        </div>


                                        <div class="col-6 col-sm-4">

                                            <label class="form-label">
                                                Quantité
                                            </label>

                                            <input
                                                type="number"
                                                name="quantite[]"
                                                class="form-control quantite"
                                                value="1"
                                                min="1"
                                                required
                                            >

                                        </div>


                                        <div class="col-6 col-sm-4">

                                            <label class="form-label">
                                                Prix unitaire
                                            </label>

                                            <div class="input-group">

                                                <input
                                                    type="number"
                                                    name="prix_unitaire[]"
                                                    class="form-control prix"
                                                    value="0"
                                                    min="0"
                                                    required
                                                >

                                                <span class="input-group-text">
                                                    FCFA
                                                </span>

                                            </div>

                                        </div>


                                        <div class="col-12 col-sm-4">

                                            <label class="form-label">
                                                Total ligne
                                            </label>

                                            <div class="ligne-total
                                                        fw-bold
                                                        fs-5
                                                        py-2
                                                        text-sm-center">
                                                0 FCFA
                                            </div>

                                        </div>


                                        <div class="col-12">

                                            <button
                                                type="button"
                                                class="btn btn-outline-danger btn-sm supprimer-ligne w-100 w-sm-auto float-sm-end"
                                            >
                                                Supprimer cette ligne
                                            </button>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>


                        {{-- TOTAL --}}
                        <div class="border-top mt-4 pt-4">

                            <div class="row justify-content-end">

                                <div class="col-12 col-md-7 col-lg-6">

                                    <div class="d-flex
                                                justify-content-between
                                                align-items-center
                                                bg-light
                                                rounded-3
                                                px-3
                                                py-3">

                                        <span class="fw-semibold">
                                            Total général
                                        </span>

                                        <span
                                            id="total-general"
                                            class="fw-bold fs-3"
                                        >
                                            0 FCFA
                                        </span>

                                    </div>

                                </div>

                            </div>

                        </div>


                        {{-- ACTIONS --}}
                        <div class="d-flex
                                    flex-column-reverse
                                    flex-sm-row
                                    justify-content-end
                                    gap-2
                                    mt-5">

                            <a
                                href="{{ route('factures.index') }}"
                                class="btn btn-light btn-lg px-4 w-100 w-sm-auto"
                            >
                                Annuler
                            </a>

                            <button
                                type="submit"
                                class="btn btn-primary btn-lg px-4 w-100 w-sm-auto"
                            >
                                Créer la facture
                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>


<script>

document.addEventListener('DOMContentLoaded', function () {

    const lignesContainer =
        document.getElementById('lignes');

    const boutonAjouter =
        document.getElementById('ajouter-ligne');

    const totalGeneral =
        document.getElementById('total-general');


    function formaterMontant(nombre) {

        return new Intl.NumberFormat('fr-FR')
            .format(nombre) + ' FCFA';

    }


    function calculerTotaux() {

        let totalGeneralValue = 0;

        document
            .querySelectorAll('.facture-ligne')
            .forEach(function (ligne) {

                const quantite =
                    parseInt(
                        ligne.querySelector('.quantite').value
                    ) || 0;

                const prix =
                    parseInt(
                        ligne.querySelector('.prix').value
                    ) || 0;

                const total =
                    quantite * prix;

                totalGeneralValue += total;

                ligne.querySelector('.ligne-total')
                    .textContent =
                    formaterMontant(total);

            });

        totalGeneral.textContent =
            formaterMontant(totalGeneralValue);
    }


    function connecterLigne(ligne) {

        const quantite =
            ligne.querySelector('.quantite');

        const prix =
            ligne.querySelector('.prix');

        quantite.addEventListener(
            'input',
            calculerTotaux
        );

        prix.addEventListener(
            'input',
            calculerTotaux
        );


        const supprimer =
            ligne.querySelector('.supprimer-ligne');

        supprimer.addEventListener(
            'click',
            function () {

                const toutesLesLignes =
                    document.querySelectorAll(
                        '.facture-ligne'
                    );

                if (toutesLesLignes.length <= 1) {

                    alert(
                        'La facture doit contenir au moins une ligne.'
                    );

                    return;
                }

                ligne.remove();

                calculerTotaux();
            }
        );
    }


    connecterLigne(
        document.querySelector('.facture-ligne')
    );


    boutonAjouter.addEventListener(
        'click',
        function () {

            const premiereLigne =
                document.querySelector('.facture-ligne');

            const nouvelleLigne =
                premiereLigne.cloneNode(true);


            nouvelleLigne
                .querySelectorAll('input')
                .forEach(function (input) {

                    if (input.classList.contains('quantite')) {

                        input.value = 1;

                    } else {

                        input.value = '';
                    }

                });


            nouvelleLigne.querySelector('.ligne-total')
                .textContent = '0 FCFA';


            lignesContainer.appendChild(
                nouvelleLigne
            );


            connecterLigne(
                nouvelleLigne
            );

            calculerTotaux();
        }
    );


    calculerTotaux();

});

</script>

@endsection