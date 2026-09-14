@extends('layouts.guest')
@section('title', 'Réinitialiser le mot de passe — WariGo')

@section('content')

<h5 class="fw-bold mb-1">Choisir un nouveau mot de passe</h5>
<p class="text-secondary small mb-4">Renseigne ton nouveau mot de passe ci-dessous.</p>

@if ($errors->any())
    <div class="alert alert-danger py-2 small">{{ $errors->first() }}</div>
@endif

<form method="POST" action="{{ route('password.store') }}">
    @csrf

    <input type="hidden" name="token" value="{{ $request->route('token') }}">

    <div class="mb-3">
        <label for="email" class="form-label small fw-semibold">Adresse email</label>
        <input type="email" name="email" id="email" class="form-control" value="{{ old('email', $request->email) }}" required autofocus autocomplete="username">
    </div>

    <div class="mb-3">
        <label for="password" class="form-label small fw-semibold">Nouveau mot de passe</label>
        <input type="password" name="password" id="password" class="form-control" required autocomplete="new-password">
    </div>

    <div class="mb-3">
        <label for="password_confirmation" class="form-label small fw-semibold">Confirmer le mot de passe</label>
        <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" required autocomplete="new-password">
    </div>

    <button type="submit" class="btn btn-wari-primary w-100">Réinitialiser le mot de passe</button>
</form>

@endsection