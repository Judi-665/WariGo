@extends('layouts.app')

@section('title', 'Bilans — WariGo')

@section('content')

<div class="container-fluid py-3">

    {{-- En-tête --}}
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Bilans</h4>
            <div class="text-secondary small">
                Consulte et exporte les résultats de ton activité.
            </div>
        </div>

        <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i>
            Retour au tableau de bord
        </a>
    </div>

    {{-- Erreurs --}}
    @if ($errors->any())
        <div class="alert alert-danger py-2 small">
            <i class="bi bi-exclamation-circle me-1"></i>
            {{ $errors->first() }}
        </div>
    @endif

    {{-- Sélection de la période --}}
    <div class="card-wari p-3 p-md-4 mb-4">

        <h6 class="fw-bold mb-3">
            <i class="bi bi-funnel me-1"></i>
            Choisir une période
        </h6>

        <form method="GET" action="{{ route('bilan.index') }}">

            <div class="row g-3">

                {{-- Type --}}
                <div class="col-12 col-md-4">
                    <label class="form-label small fw-semibold">
                        Type de bilan
                    </label>

                    <select name="type" id="typeBilan" class="form-select">
                        <option value="journalier" {{ $type === 'journalier' ? 'selected' : '' }}>
                            Journalier
                        </option>

                        <option value="hebdomadaire" {{ $type === 'hebdomadaire' ? 'selected' : '' }}>
                            Hebdomadaire
                        </option>

                        <option value="mensuel" {{ $type === 'mensuel' ? 'selected' : '' }}>
                            Mensuel
                        </option>

                        <option value="trimestriel" {{ $type === 'trimestriel' ? 'selected' : '' }}>
                            Trimestriel
                        </option>

                        <option value="semestriel" {{ $type === 'semestriel' ? 'selected' : '' }}>
                            Semestriel
                        </option>

                        <option value="annuel" {{ $type === 'annuel' ? 'selected' : '' }}>
                            Annuel
                        </option>

                        <option value="personnalise" {{ $type === 'personnalise' ? 'selected' : '' }}>
                            Période personnalisée
                        </option>
                    </select>
                </div>

                {{-- Date --}}
                <div class="col-12 col-md-4" id="champDate">
                    <label class="form-label small fw-semibold">
                        Date
                    </label>

                    <input
                        type="date"
                        name="date"
                        class="form-control"
                        value="{{ $date ?? now()->format('Y-m-d') }}"
                    >
                </div>

                {{-- Mois --}}
                <div class="col-12 col-md-4" id="champMois">
                    <label class="form-label small fw-semibold">
                        Mois
                    </label>

                    <input
                        type="month"
                        name="mois"
                        class="form-control"
                        value="{{ $mois ?? now()->format('Y-m') }}"
                    >
                </div>

                {{-- Année --}}
                <div class="col-12 col-md-4" id="champAnnee">
                    <label class="form-label small fw-semibold">
                        Année
                    </label>

                    <select name="annee" class="form-select">
                        @for($a = now()->year; $a >= now()->year - 5; $a--)
                            <option value="{{ $a }}" {{ (int)$annee === $a ? 'selected' : '' }}>
                                {{ $a }}
                            </option>
                        @endfor
                    </select>
                </div>

                {{-- Trimestre --}}
                <div class="col-12 col-md-4" id="champTrimestre">
                    <label class="form-label small fw-semibold">
                        Trimestre
                    </label>

                    <select name="trimestre" class="form-select">
                        <option value="1" {{ (int)$trimestre === 1 ? 'selected' : '' }}>
                            1er trimestre
                        </option>

                        <option value="2" {{ (int)$trimestre === 2 ? 'selected' : '' }}>
                            2e trimestre
                        </option>

                        <option value="3" {{ (int)$trimestre === 3 ? 'selected' : '' }}>
                            3e trimestre
                        </option>

                        <option value="4" {{ (int)$trimestre === 4 ? 'selected' : '' }}>
                            4e trimestre
                        </option>
                    </select>
                </div>

                {{-- Semestre --}}
                <div class="col-12 col-md-4" id="champSemestre">
                    <label class="form-label small fw-semibold">
                        Semestre
                    </label>

                    <select name="semestre" class="form-select">
                        <option value="1" {{ (int)$semestre === 1 ? 'selected' : '' }}>
                            1er semestre
                        </option>

                        <option value="2" {{ (int)$semestre === 2 ? 'selected' : '' }}>
                            2e semestre
                        </option>
                    </select>
                </div>

                {{-- Date début personnalisée --}}
                <div class="col-12 col-md-4" id="champDateDebut">
                    <label class="form-label small fw-semibold">
                        Date de début
                    </label>

                    <input
                        type="date"
                        name="date_debut"
                        class="form-control"
                        value="{{ $date_debut }}"
                    >
                </div>

                {{-- Date fin personnalisée --}}
                <div class="col-12 col-md-4" id="champDateFin">
                    <label class="form-label small fw-semibold">
                        Date de fin
                    </label>

                    <input
                        type="date"
                        name="date_fin"
                        class="form-control"
                        value="{{ $date_fin }}"
                    >
                </div>

                {{-- Bouton --}}
                <div class="col-12 col-md-4 d-flex align-items-end">
                    <button type="submit" class="btn btn-wari-primary w-100">
                        <i class="bi bi-bar-chart-line me-1"></i>
                        Afficher le bilan
                    </button>
                </div>

            </div>

        </form>
    </div>


    {{-- Résumé --}}
    <div class="card-wari p-3 p-md-4 mb-4">

        <div class="d-flex flex-column flex-md-row justify-content-between gap-3 mb-4">

            <div>
                <h5 class="fw-bold mb-1">
                    {{ $bilan['titre'] }}
                </h5>

                {{-- Dates uniquement, sans heures --}}
                <div class="text-secondary small">
                    Du {{ $bilan['debut']->translatedFormat('d/m/Y') }}
                    au {{ $bilan['fin']->translatedFormat('d/m/Y') }}
                </div>
            </div>

            <div class="d-flex flex-column align-items-start align-items-md-end gap-2">

                {{-- Quota PDF --}}
                <div class="small text-secondary">
                    <i class="bi bi-file-earmark-pdf me-1"></i>

                    Exports PDF :
                    <strong>{{ $exports_utilises }}</strong>
                    /
                    <strong>{{ $limite_pdf }}</strong>

                    @if($exports_restants > 0)
                        <span class="text-success ms-1">
                            — {{ $exports_restants }} restant(s)
                        </span>
                    @else
                        <span class="text-danger ms-1">
                            — Limite atteinte
                        </span>
                    @endif
                </div>

                {{-- Bouton PDF --}}
                @if($exports_restants > 0)

                    <a
                        href="{{ route('bilan.pdf', request()->query()) }}"
                        class="btn btn-danger btn-sm"
                    >
                        <i class="bi bi-file-earmark-pdf me-1"></i>
                        Télécharger le PDF
                    </a>

                @else

                    <button
                        type="button"
                        class="btn btn-secondary btn-sm"
                        disabled
                    >
                        <i class="bi bi-lock me-1"></i>
                        Limite PDF atteinte
                    </button>

                @endif

            </div>

        </div>


        {{-- Cartes statistiques --}}
        <div class="row g-3 mb-4">

            {{-- Ventes --}}
            <div class="col-6 col-md-3">
                <div class="border rounded-3 p-3 h-100">

                    <div class="text-secondary small mb-1">
                        Ventes
                    </div>

                    <div class="fw-bold fs-6 fs-md-5">
                        {{ number_format($bilan['ventes'], 0, ',', ' ') }} F
                    </div>

                    <div class="text-secondary small mt-1">
                        {{ $bilan['nombre_ventes'] }} vente(s)
                    </div>

                </div>
            </div>


            {{-- Dépenses --}}
            <div class="col-6 col-md-3">
                <div class="border rounded-3 p-3 h-100">

                    <div class="text-secondary small mb-1">
                        Dépenses
                    </div>

                    <div class="fw-bold fs-6 fs-md-5">
                        {{ number_format($bilan['depenses'], 0, ',', ' ') }} F
                    </div>

                    <div class="text-secondary small mt-1">
                        {{ $bilan['nombre_depenses'] }} dépense(s)
                    </div>

                </div>
            </div>


            {{-- Bénéfice --}}
            <div class="col-6 col-md-3">
                <div class="border rounded-3 p-3 h-100">

                    <div class="text-secondary small mb-1">
                        Bénéfice
                    </div>

                    <div class="fw-bold fs-6 fs-md-5 {{ $bilan['benefice'] >= 0 ? 'text-success' : 'text-danger' }}">
                        {{ number_format($bilan['benefice'], 0, ',', ' ') }} F
                    </div>

                    <div class="text-secondary small mt-1">
                        Ventes − dépenses
                    </div>

                </div>
            </div>


            {{-- Opérations --}}
            <div class="col-6 col-md-3">
                <div class="border rounded-3 p-3 h-100">

                    <div class="text-secondary small mb-1">
                        Opérations
                    </div>

                    <div class="fw-bold fs-6 fs-md-5">
                        {{ $bilan['nombre_operations'] }}
                    </div>

                    <div class="text-secondary small mt-1">
                        Opération(s) confirmée(s)
                    </div>

                </div>
            </div>

        </div>


        {{-- Répartition mensuelle --}}
        @if($bilan['repartition_mensuelle']->count())

            <h6 class="fw-bold mb-3">
                Répartition mensuelle
            </h6>

            {{-- ---------- Vue TABLEAU (écrans md et plus) ---------- --}}
            <div class="table-responsive mb-4 d-none d-md-block">

                <table class="table table-sm align-middle">

                    <thead>
                        <tr>
                            <th>Mois</th>
                            <th>Ventes</th>
                            <th>Dépenses</th>
                            <th>Bénéfice</th>
                            <th>Opérations</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($bilan['repartition_mensuelle'] as $ligne)

                            <tr>

                                <td class="fw-semibold">
                                    {{ ucfirst($ligne['mois']) }}
                                </td>

                                <td>
                                    {{ number_format($ligne['ventes'], 0, ',', ' ') }} F
                                </td>

                                <td>
                                    {{ number_format($ligne['depenses'], 0, ',', ' ') }} F
                                </td>

                                <td class="{{ $ligne['benefice'] >= 0 ? 'text-success' : 'text-danger' }}">
                                    {{ number_format($ligne['benefice'], 0, ',', ' ') }} F
                                </td>

                                <td>
                                    {{ $ligne['nombre_operations'] ?? 0 }}
                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

            {{-- ---------- Vue CARTES (mobile) ---------- --}}
            <div class="d-block d-md-none mb-4">

                @foreach($bilan['repartition_mensuelle'] as $ligne)

                    <div class="border rounded-3 p-3 mb-2">

                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="fw-semibold">
                                {{ ucfirst($ligne['mois']) }}
                            </span>
                            <span class="text-secondary small">
                                {{ $ligne['nombre_operations'] ?? 0 }} opération(s)
                            </span>
                        </div>

                        <div class="d-flex justify-content-between small mb-1">
                            <span class="text-secondary">Ventes</span>
                            <span>{{ number_format($ligne['ventes'], 0, ',', ' ') }} F</span>
                        </div>

                        <div class="d-flex justify-content-between small mb-1">
                            <span class="text-secondary">Dépenses</span>
                            <span>{{ number_format($ligne['depenses'], 0, ',', ' ') }} F</span>
                        </div>

                        <div class="d-flex justify-content-between small fw-semibold {{ $ligne['benefice'] >= 0 ? 'text-success' : 'text-danger' }}">
                            <span>Bénéfice</span>
                            <span>{{ number_format($ligne['benefice'], 0, ',', ' ') }} F</span>
                        </div>

                    </div>

                @endforeach

            </div>

        @endif


        {{-- Détail des opérations --}}
        <div class="d-flex justify-content-between align-items-center mb-3">

            <h6 class="fw-bold mb-0">
                Détail des opérations
            </h6>

            <span class="badge text-bg-light">
                {{ $bilan['nombre_operations'] }} opération(s)
            </span>

        </div>


        @if($bilan['operations']->count())

            {{-- ---------- Vue TABLEAU (écrans md et plus) ---------- --}}
            <div class="table-responsive d-none d-md-block">

                <table class="table table-hover align-middle">

                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Type</th>
                            <th>Produit / Motif</th>
                            <th>Qté</th>
                            <th class="text-end">Montant</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($bilan['operations'] as $operation)

                            <tr>

                                {{-- Date uniquement --}}
                                <td class="small">
                                    {{ \Carbon\Carbon::parse($operation->date_operation)->format('d/m/Y') }}
                                </td>

                                <td>

                                    @if($operation->type === 'vente')

                                        <span class="badge bg-success-subtle text-success">
                                            Vente
                                        </span>

                                    @else

                                        <span class="badge bg-danger-subtle text-danger">
                                            Dépense
                                        </span>

                                    @endif

                                </td>

                                <td>
                                    {{ $operation->produit ?: '—' }}
                                </td>

                                <td>
                                    {{ $operation->quantite ?? '—' }}
                                </td>

                                <td class="text-end fw-semibold">
                                    {{ number_format($operation->montant, 0, ',', ' ') }} F
                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

            {{-- ---------- Vue CARTES (mobile) ---------- --}}
            <div class="d-block d-md-none">

                @foreach($bilan['operations'] as $operation)

                    <div class="border-bottom py-3">

                        <div class="d-flex justify-content-between align-items-start mb-2">

                            <div>
                                @if($operation->type === 'vente')
                                    <span class="badge bg-success-subtle text-success mb-1">
                                        Vente
                                    </span>
                                @else
                                    <span class="badge bg-danger-subtle text-danger mb-1">
                                        Dépense
                                    </span>
                                @endif

                                <div class="small text-secondary">
                                    {{ \Carbon\Carbon::parse($operation->date_operation)->format('d/m/Y') }}
                                </div>
                            </div>

                            <div class="fw-semibold">
                                {{ number_format($operation->montant, 0, ',', ' ') }} F
                            </div>

                        </div>

                        <div class="small">
                            <span class="text-secondary">Produit / Motif :</span>
                            {{ $operation->produit ?: '—' }}

                            @if($operation->quantite)
                                <span class="text-secondary ms-2">Qté :</span>
                                {{ $operation->quantite }}
                            @endif
                        </div>

                    </div>

                @endforeach

            </div>

        @else

            <div class="text-center py-5 text-secondary">

                <i class="bi bi-inbox fs-2 d-block mb-2"></i>

                <div class="fw-semibold">
                    Aucune opération
                </div>

                <div class="small">
                    Aucune opération confirmée pour cette période.
                </div>

            </div>

        @endif

    </div>

</div>


<script>
document.addEventListener('DOMContentLoaded', function () {

    const type = document.getElementById('typeBilan');

    const champs = {
        date: document.getElementById('champDate'),
        mois: document.getElementById('champMois'),
        annee: document.getElementById('champAnnee'),
        trimestre: document.getElementById('champTrimestre'),
        semestre: document.getElementById('champSemestre'),
        dateDebut: document.getElementById('champDateDebut'),
        dateFin: document.getElementById('champDateFin'),
    };

    function cacherTout() {

        Object.values(champs).forEach(function (champ) {

            if (champ) {
                champ.style.display = 'none';
            }

        });

    }

    function actualiserChamps() {

        cacherTout();

        switch (type.value) {

            case 'journalier':
            case 'hebdomadaire':

                champs.date.style.display = 'block';

                break;

            case 'mensuel':

                champs.mois.style.display = 'block';

                break;

            case 'trimestriel':

                champs.annee.style.display = 'block';
                champs.trimestre.style.display = 'block';

                break;

            case 'semestriel':

                champs.annee.style.display = 'block';
                champs.semestre.style.display = 'block';

                break;

            case 'annuel':

                champs.annee.style.display = 'block';

                break;

            case 'personnalise':

                champs.dateDebut.style.display = 'block';
                champs.dateFin.style.display = 'block';

                break;
        }

    }

    type.addEventListener('change', actualiserChamps);

    actualiserChamps();

});
</script>

@endsection