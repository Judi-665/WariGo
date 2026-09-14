@extends('layouts.admin')
@section('title', 'Admin — Utilisateurs — WariGo')

@section('content')

<h5 class="fw-bold mb-4">Utilisateurs</h5>

<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card-wari p-3">
            <div class="stat-label">Total inscrits</div>
            <div class="stat-value">{{ $stats['total'] }}</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card-wari p-3">
            <div class="stat-label">En essai</div>
            <div class="stat-value" style="color:var(--wari-or);">{{ $stats['en_essai'] }}</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card-wari p-3">
            <div class="stat-label">Abonnés actifs</div>
            <div class="stat-value" style="color:var(--wari-succes);">{{ $stats['actifs'] }}</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card-wari p-3">
            <div class="stat-label">Expirés</div>
            <div class="stat-value" style="color:var(--wari-terre);">{{ $stats['expires'] }}</div>
        </div>
    </div>
</div>

<div class="card-wari p-4">

    <form method="GET" class="mb-3">
        <input type="text" name="q" value="{{ $recherche }}" class="form-control form-control-sm" style="max-width:300px;"
               placeholder="Rechercher nom, boutique, téléphone, email...">
    </form>

    <div class="table-responsive">
        <table class="table table-sm align-middle">
            <thead>
                <tr class="text-secondary small">
                    <th>Nom / Boutique</th>
                    <th>Contact</th>
                    <th>Inscrit le</th>
                    <th>Statut</th>
                    <th>Abonné depuis</th>
                    <th>Expire le</th>
                </tr>
            </thead>
            <tbody>
                @forelse($utilisateurs as $u)
                    @php
                        $abonnementActif = $u->abonnements->firstWhere('statut', 'actif');
                        $enEssai = $u->trial_ends_at && $u->trial_ends_at->isFuture();
                        $dateExpiration = $enEssai ? $u->trial_ends_at : $abonnementActif?->expire_le;
                        $statut = $enEssai ? 'essai' : ($abonnementActif && $abonnementActif->expire_le->isFuture() ? 'actif' : 'expire');
                    @endphp
                    <tr>
                        <td class="small">
                            <div class="fw-semibold">{{ $u->boutique_nom ?? $u->name }}</div>
                            <div class="text-secondary" style="font-size:11px;">{{ $u->name }}</div>
                        </td>
                        <td class="small">
                            <div>{{ $u->email }}</div>
                            <div class="text-secondary" style="font-size:11px;">{{ $u->telephone ?? '—' }}</div>
                        </td>
                        <td class="small">{{ $u->created_at->format('d/m/Y') }}</td>
                        <td class="small">
                            @if($statut === 'essai')
                                <span class="badge rounded-pill" style="background:rgba(227,162,60,0.15); color:var(--wari-or);">Essai</span>
                            @elseif($statut === 'actif')
                                <span class="badge rounded-pill" style="background:rgba(62,124,89,0.15); color:var(--wari-succes);">Actif</span>
                            @else
                                <span class="badge rounded-pill" style="background:rgba(168,72,46,0.15); color:var(--wari-terre);">Expiré</span>
                            @endif
                        </td>
                        <td class="small">{{ $abonnementActif?->debute_le?->format('d/m/Y') ?? '—' }}</td>
                        <td class="small">{{ $dateExpiration?->format('d/m/Y') ?? '—' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-secondary small py-3">Aucun utilisateur trouvé.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {{ $utilisateurs->links() }}
    </div>

</div>

@endsection