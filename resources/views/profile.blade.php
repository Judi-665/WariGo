@extends('layouts.app')
@section('title', 'Mon profil — WariGo')

@section('content')

@if (session('status'))
    <div class="alert alert-success py-2 small">{{ session('status') }}</div>
@endif

<div class="row justify-content-center">
    <div class="col-lg-5">
        <div class="card-wari p-4">
            <h6 class="fw-bold mb-3">Changer mon mot de passe</h6>

            @if ($errors->any())
                <div class="alert alert-danger py-2 small">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('profile.password') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Mot de passe actuel</label>
                    <input type="password" name="current_password" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Nouveau mot de passe</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Confirmer le nouveau mot de passe</label>
                    <input type="password" name="password_confirmation" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-wari-primary w-100">Mettre à jour</button>
            </form>
        </div>
    </div>
</div>

@endsection