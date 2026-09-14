@extends('layouts.admin')
@section('title', 'Admin — WariGo')

@section('content')

<h5 class="fw-bold mb-4">Tableau de bord admin</h5>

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
            <div class="stat-label">Revenu ce mois</div>
            <div class="stat-value" style="color:var(--wari-indigo);">{{ number_format($revenuMois, 0, ',', ' ') }} F</div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card-wari p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0">Derniers inscrits</h6>
                <a href="{{ route('admin.utilisateurs') }}" class="btn btn-wari-outline btn-sm">Voir tous les utilisateurs</a>
            </div>
            @foreach($recents as $u)
                <div class="d-flex justify-content-between align-items-center py-2 border-bottom small">
                    <span>{{ $u->boutique_nom ?? $u->name }}</span>
                    <span class="text-secondary">{{ $u->created_at->format('d/m/Y') }}</span>
                </div>
            @endforeach
        </div>
    </div>
</div>

@endsection