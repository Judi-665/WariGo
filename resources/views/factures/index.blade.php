@extends('layouts.app')

@section('title', 'Mes factures — WariGo')

@section('content')

<div class="container-fluid py-4">

    <div class="row justify-content-center">

        <div class="col-12 col-xl-10">

            {{-- =====================================================
                 EN-TÊTE
            ====================================================== --}}

            <div class="d-flex
                        flex-column
                        flex-md-row
                        justify-content-between
                        align-items-md-center
                        gap-3
                        mb-4">

                <div>
                    <h3 class="fw-bold mb-1">
                        Mes factures
                    </h3>
                    <p class="text-muted mb-0">
                        Gérez les factures de votre activité.
                    </p>
                </div>

                <div class="d-flex flex-wrap gap-2">

                    <a
                        href="{{ route('dashboard') }}"
                        class="btn btn-outline-secondary"
                    >
                        <i class="bi bi-arrow-left me-1"></i>
                        Tableau de bord
                    </a>

                    @if($quota['acces'] && $quota['restantes'] > 0)
                        <a
                            href="{{ route('factures.create') }}"
                            class="btn btn-primary"
                        >
                            <i class="bi bi-plus-lg me-1"></i>
                            Nouvelle facture
                        </a>
                    @endif

                </div>

            </div>


            {{-- =====================================================
                 QUOTA
            ====================================================== --}}

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">

                    @if($quota['acces'])

                        <div class="d-flex
                                    flex-column
                                    flex-sm-row
                                    justify-content-between
                                    align-items-sm-center
                                    gap-2">

                            <div>
                                <div class="fw-semibold mb-1">
                                    Quota de factures
                                </div>
                                <div class="text-muted small">
                                    {{ $quota['utilisees'] }} sur {{ $quota['limite'] }} factures utilisées
                                </div>
                            </div>

                            <span
                                class="badge
                                    {{ $quota['restantes'] > 0 ? 'bg-success' : 'bg-danger' }}
                                    fs-6
                                    px-3
                                    py-2
                                    align-self-start
                                    align-self-sm-center"
                            >
                                {{ $quota['restantes'] }} restante{{ $quota['restantes'] > 1 ? 's' : '' }}
                            </span>

                        </div>

                    @else

                        <div class="alert alert-warning mb-0">
                            Votre période d'accès est expirée.
                            <a href="{{ route('abonnement.index') }}" class="fw-semibold">
                                Activer un abonnement
                            </a>
                        </div>

                    @endif

                </div>
            </div>


            {{-- =====================================================
                 MESSAGE
            ====================================================== --}}

            @if(session('status'))
                <div class="alert alert-success">
                    {{ session('status') }}
                </div>
            @endif


            {{-- =====================================================
                 FACTURES
            ====================================================== --}}

            <div class="card border-0 shadow-sm">

                @if($factures->count())

                    {{-- ---------- Vue TABLEAU (écrans md et plus) ---------- --}}

                    <div class="card-body p-0 d-none d-md-block">

                        <div class="table-responsive">

                            <table class="table table-hover align-middle mb-0">

                                <thead>
                                    <tr>
                                        <th class="px-4">Numéro</th>
                                        <th>Client</th>
                                        <th>Date</th>
                                        <th>Total</th>
                                        <th>Abonnement</th>
                                        <th></th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach($factures as $facture)
                                        <tr>
                                            <td class="px-4 fw-semibold">
                                                {{ $facture->numero }}
                                            </td>
                                            <td>
                                                {{ $facture->client_nom }}
                                            </td>
                                            <td>
                                                {{ $facture->date_facture->format('d/m/Y') }}
                                            </td>
                                            <td class="fw-bold">
                                                {{ number_format($facture->montant_total, 0, ',', ' ') }} FCFA
                                            </td>
                                            <td>
                                                @if($facture->abonnement)
                                                    {{ strtoupper($facture->abonnement->type) }}
                                                @else
                                                    <span class="text-muted">Essai</span>
                                                @endif
                                            </td>
                                            <td class="text-end pe-4">
                                                <a
                                                    href="{{ route('factures.show', $facture) }}"
                                                    class="btn btn-sm btn-outline-primary"
                                                >
                                                    <i class="bi bi-eye me-1"></i>
                                                    Voir
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>

                            </table>

                        </div>

                    </div>


                    {{-- ---------- Vue CARTES (écrans < md, mobile) ---------- --}}

                    <div class="d-block d-md-none">

                        @foreach($factures as $facture)

                            <div class="border-bottom p-3">

                                <div class="d-flex justify-content-between align-items-start mb-2">

                                    <div>
                                        <div class="fw-semibold">
                                            {{ $facture->numero }}
                                        </div>
                                        <div class="text-muted small">
                                            {{ $facture->date_facture->format('d/m/Y') }}
                                        </div>
                                    </div>

                                    <span class="badge bg-light text-dark border">
                                        @if($facture->abonnement)
                                            {{ strtoupper($facture->abonnement->type) }}
                                        @else
                                            Essai
                                        @endif
                                    </span>

                                </div>

                                <div class="mb-2">
                                    <div class="text-muted small">Client</div>
                                    <div>{{ $facture->client_nom }}</div>
                                </div>

                                <div class="d-flex justify-content-between align-items-center">

                                    <div class="fw-bold">
                                        {{ number_format($facture->montant_total, 0, ',', ' ') }} FCFA
                                    </div>

                                    <a
                                        href="{{ route('factures.show', $facture) }}"
                                        class="btn btn-sm btn-outline-primary"
                                    >
                                        <i class="bi bi-eye me-1"></i>
                                        Voir
                                    </a>

                                </div>

                            </div>

                        @endforeach

                    </div>


                    {{-- Pagination --}}

                    <div class="p-3">
                        {{ $factures->links() }}
                    </div>

                @else

                    {{-- =================================================
                         AUCUNE FACTURE
                    ================================================== --}}

                    <div class="card-body">

                        <div class="text-center py-5 px-3">

                            <div class="mb-3" style="font-size:42px;">
                                <i class="bi bi-receipt text-secondary"></i>
                            </div>

                            <h5 class="fw-bold">
                                Aucune facture
                            </h5>

                            <p class="text-muted mb-4">
                                Vous n'avez encore créé aucune facture.
                            </p>

                            @if($quota['acces'] && $quota['restantes'] > 0)
                                <a
                                    href="{{ route('factures.create') }}"
                                    class="btn btn-primary"
                                >
                                    <i class="bi bi-plus-lg me-1"></i>
                                    Créer ma première facture
                                </a>
                            @endif

                        </div>

                    </div>

                @endif

            </div>

        </div>

    </div>

</div>

@endsection