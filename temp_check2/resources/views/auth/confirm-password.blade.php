@extends('layouts.guest')
@section('title', 'Confirmer le mot de passe — WariGo')

@section('content')

<h5 class="fw-bold mb-1">Confirmation requise</h5>
<p class="text-secondary small mb-4">
    Ceci est une zone sécurisée. Merci de confirmer ton mot de passe avant de continuer.
</p>

@if ($errors->any())
    <div class="alert alert-danger py-2 small">{{ $errors->first() }}</div>
@endif

<form method="POST" action="{{ route('password.confirm') }}">
    @csrf

    <div class="mb-3">
        <label for="password" class="form-label small fw-semibold">Mot de passe</label>
        <input type="password" name="password" id="password" class="form-control" required autocomplete="current-password" autofocus>
    </div>

    <button type="submit" class="btn btn-wari-primary w-100">Confirmer</button>
</form>

@endsection