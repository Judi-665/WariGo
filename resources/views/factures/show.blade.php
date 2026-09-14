@extends('layouts.app')

@section('content')

<div class="container-fluid py-4">

    <div class="row justify-content-center">

        <div class="col-12 col-lg-8">

            <div class="d-flex
                        justify-content-between
                        align-items-center
                        mb-4">

                <div>

                    <h3 class="fw-bold mb-1">
                        Facture {{ $facture->numero }}
                    </h3>

                    <p class="text-muted mb-0">
                        {{ $facture->date_facture->format('d/m/Y') }}
                    </p>

                </div>

                <div class="d-flex gap-2 flex-wrap">

    <a
        href="{{ route('factures.index') }}"
        class="btn btn-light"
    >
        <i class="bi bi-arrow-left me-1"></i>
        Retour
    </a>

    <a
        href="{{ route('factures.pdf', $facture) }}"
        class="btn btn-wari-primary"
    >
        <i class="bi bi-file-earmark-pdf me-1"></i>
        Télécharger PDF
    </a>

</div>

            </div>


            <div class="card border-0 shadow-sm">

                <div class="card-body p-4 p-md-5">

                    <div class="row mb-5">

                        <div class="col-12 col-md-6">

                            <div class="text-muted small">
                                CLIENT
                            </div>

                            <div class="fw-bold fs-5">
                                {{ $facture->client_nom }}
                            </div>

                            @if($facture->client_telephone)

                                <div>
                                    {{ $facture->client_telephone }}
                                </div>

                            @endif

                            @if($facture->client_email)

                                <div>
                                    {{ $facture->client_email }}
                                </div>

                            @endif

                            @if($facture->client_adresse)

                                <div class="mt-2">
                                    {{ $facture->client_adresse }}
                                </div>

                            @endif

                        </div>


                        <div class="col-12 col-md-6 text-md-end mt-4 mt-md-0">

                            <div class="text-muted small">
                                FACTURE
                            </div>

                            <div class="fw-bold fs-5">
                                {{ $facture->numero }}
                            </div>

                        </div>

                    </div>


                    <div class="table-responsive">

                        <table class="table align-middle">

                            <thead>

                                <tr>

                                    <th>
                                        Désignation
                                    </th>

                                    <th class="text-center">
                                        Qté
                                    </th>

                                    <th class="text-end">
                                        Prix unitaire
                                    </th>

                                    <th class="text-end">
                                        Total
                                    </th>

                                </tr>

                            </thead>

                            <tbody>

                                @foreach($facture->lignes as $ligne)

                                    <tr>

                                        <td>
                                            {{ $ligne->designation }}
                                        </td>

                                        <td class="text-center">
                                            {{ $ligne->quantite }}
                                        </td>

                                        <td class="text-end">
                                            {{ number_format(
                                                $ligne->prix_unitaire,
                                                0,
                                                ',',
                                                ' '
                                            ) }}
                                            FCFA
                                        </td>

                                        <td class="text-end fw-semibold">
                                            {{ number_format(
                                                $ligne->total,
                                                0,
                                                ',',
                                                ' '
                                            ) }}
                                            FCFA
                                        </td>

                                    </tr>

                                @endforeach

                            </tbody>

                        </table>

                    </div>


                    <div class="border-top pt-4 mt-3">

                        <div class="row justify-content-end">

                            <div class="col-12 col-md-6">

                                <div class="d-flex
                                            justify-content-between
                                            align-items-center">

                                    <span class="fw-semibold">
                                        TOTAL
                                    </span>

                                    <span class="fw-bold fs-3">

                                        {{ number_format(
                                            $facture->montant_total,
                                            0,
                                            ',',
                                            ' '
                                        ) }}

                                        FCFA

                                    </span>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection