@extends('layouts.app')
@section('title', 'Tableau de bord — WariGo')

@section('content')

@if (session('status'))
    <div class="alert alert-success py-2 small">{{ session('status') }}</div>
@endif

@if(!auth()->user()->aAccesActif())
<div class="alert py-2 small mb-3" style="background:rgba(168,72,46,0.1); border:1px solid var(--wari-terre); color:#7a2f1c;">
    <i class="bi bi-lock me-1"></i>
    Votre abonnement a expiré. Vous pouvez consulter votre historique, mais pour ajouter une opération ou utiliser l'assistant,
    <a href="{{ route('abonnement.index') }}" class="fw-semibold" style="color:#7a2f1c;">renouvelez votre abonnement</a>.
</div>
@endif

<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card-wari p-3">
            <div class="stat-label">Bénéfice aujourd'hui</div>
            <div class="stat-value" style="color:var(--wari-indigo);">{{ number_format($benefice_jour, 0, ',', ' ') }} F</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card-wari p-3">
            <div class="stat-label">Ventes du jour</div>
            <div class="stat-value" style="color:var(--wari-succes);">{{ number_format($ventes_jour, 0, ',', ' ') }} F</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card-wari p-3">
            <div class="stat-label">Dépenses du jour</div>
            <div class="stat-value" style="color:var(--wari-terre);">{{ number_format($depenses_jour, 0, ',', ' ') }} F</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card-wari p-3">
            <div class="stat-label">Bénéfice du mois</div>
            <div class="stat-value">{{ number_format($benefice_mois, 0, ',', ' ') }} F</div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-5">
        <div class="card-wari p-4">
            <h6 class="fw-bold mb-3">Ajouter une opération</h6>
            <form method="POST" action="{{ route('operations.store') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Type</label>
                    <select name="type" class="form-select" required>
                        <option value="vente">Vente</option>
                        <option value="depense">Dépense</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Produit</label>
                    <input type="text" name="produit" class="form-control" placeholder="Ex: Chemises">
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Quantité</label>
                        <input type="number" name="quantite" class="form-control" min="1">
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Montant (FCFA)</label>
                        <input type="number" name="montant" class="form-control" min="1" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Date</label>
                    <input type="date" name="date_operation" class="form-control" value="{{ now()->toDateString() }}" required>
                </div>
                <button type="submit" class="btn btn-wari-primary w-100">Enregistrer</button>
            </form>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card-wari p-4">
            <h6 class="fw-bold mb-3">Opérations récentes</h6>
            @forelse($recentes as $op)
                <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                    <div>
                        <div class="small fw-semibold">{{ $op->produit ?? ucfirst($op->type) }}</div>
                        <div class="small text-secondary">{{ $op->date_operation->format('d/m/Y') }}</div>
                    </div>
                    <span class="fw-semibold" style="color:{{ $op->type === 'vente' ? 'var(--wari-succes)' : 'var(--wari-terre)' }};">
                        {{ $op->type === 'vente' ? '+' : '-' }}{{ number_format($op->montant, 0, ',', ' ') }} F
                    </span>
                </div>
            @empty
                <p class="text-secondary small mb-0">Aucune opération pour l'instant.</p>
            @endforelse
        </div>
    </div>
</div>
<div class="text-center mt-4">
    <a class="btn btn-outline-secondary btn-sm" data-bs-toggle="collapse" href="#toutesOperations" role="button">
        <i class="bi bi-table me-1"></i>Voir la totalité des opérations
    </a>
</div>

<div class="collapse mt-4 {{ request()->has('periode') ? 'show' : '' }}" id="toutesOperations">
    <div class="card-wari p-4">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <h6 class="fw-bold mb-0">Historique des opérations</h6>
    <div class="d-flex align-items-center gap-2 flex-wrap">
        <div class="btn-group btn-group-sm" role="group">
            <a href="{{ route('dashboard', ['periode' => 'jour']) }}#toutesOperations"
               class="btn {{ $periode === 'jour' ? 'btn-wari-primary' : 'btn-outline-secondary' }}">Jour</a>
            <a href="{{ route('dashboard', ['periode' => 'semaine']) }}#toutesOperations"
               class="btn {{ $periode === 'semaine' ? 'btn-wari-primary' : 'btn-outline-secondary' }}">Semaine</a>
            <a href="{{ route('dashboard', ['periode' => 'mois']) }}#toutesOperations"
               class="btn {{ $periode === 'mois' && !$mois_selectionne ? 'btn-wari-primary' : 'btn-outline-secondary' }}">Ce mois</a>
        </div>

        @if($mois_disponibles->count() > 1)
        <select class="form-select form-select-sm" style="width:auto;" onchange="if(this.value) window.location.href=this.value + '#toutesOperations'">
            <option value="">Archives...</option>
            @foreach($mois_disponibles as $ym)
                <option value="{{ route('dashboard', ['periode' => 'mois', 'mois' => $ym]) }}"
                    {{ $mois_selectionne === $ym ? 'selected' : '' }}>
                    {{ \Carbon\Carbon::createFromFormat('Y-m', $ym)->translatedFormat('F Y') }}
                </option>
            @endforeach
        </select>
        @endif
    </div>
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
                        <th class="text-end">Montant</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($operations_periode as $op)
                        <tr>
                            <td class="small">{{ $op->date_operation->format('d/m/Y') }}</td>
                            <td class="small">
                                <span class="badge rounded-pill" style="background:{{ $op->type === 'vente' ? 'rgba(62,124,89,0.12)' : 'rgba(168,72,46,0.12)' }}; color:{{ $op->type === 'vente' ? 'var(--wari-succes)' : 'var(--wari-terre)' }};">
                                    {{ $op->type === 'vente' ? 'Vente' : 'Dépense' }}
                                </span>
                            </td>
                            <td class="small">{{ $op->produit ?? '—' }}</td>
                            <td class="small">{{ $op->quantite ?? '—' }}</td>
                            <td class="text-end small fw-semibold" style="color:{{ $op->type === 'vente' ? 'var(--wari-succes)' : 'var(--wari-terre)' }};">
                                {{ $op->type === 'vente' ? '+' : '-' }}{{ number_format($op->montant, 0, ',', ' ') }} F
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-secondary small py-3">Aucune opération sur cette période.</td></tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr class="border-top">
                        <td colspan="4" class="small fw-semibold">Total ventes</td>
                        <td class="text-end small fw-bold" style="color:var(--wari-succes);">{{ number_format($total_ventes_periode, 0, ',', ' ') }} F</td>
                    </tr>
                    <tr>
                        <td colspan="4" class="small fw-semibold">Total dépenses</td>
                        <td class="text-end small fw-bold" style="color:var(--wari-terre);">{{ number_format($total_depenses_periode, 0, ',', ' ') }} F</td>
                    </tr>
                    <tr class="border-top">
                        <td colspan="4" class="fw-bold">Solde restant</td>
                        <td class="text-end fw-bold" style="color:var(--wari-indigo);">{{ number_format($solde_periode, 0, ',', ' ') }} F</td>
                    </tr>
                </tfoot>
            </table>
        </div>

    </div>
</div>
@endsection