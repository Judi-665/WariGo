@extends('layouts.guest')
@section('title', 'Mot de passe oublié — WariGo')

@section('content')

<h5 class="fw-bold mb-1">Mot de passe oublié</h5>
<p class="text-secondary small mb-4">
    Indique ton adresse email, on t'enverra un lien pour choisir un nouveau mot de passe.
</p>

@if (session('status'))
    <div class="alert alert-success py-2 small">{{ session('status') }}</div>
@endif

@if ($errors->any())
    <div class="alert alert-danger py-2 small">{{ $errors->first() }}</div>
@endif

<form method="POST" action="{{ route('password.email') }}">
    @csrf

    <div class="mb-3">
        <label for="email" class="form-label small fw-semibold">Adresse email</label>
        <input type="email" name="email" id="email" class="form-control" value="{{ old('email') }}" required autofocus>
    </div>

    <button type="submit" class="btn btn-wari-primary w-100">Envoyer le lien de réinitialisation</button>
</form>

<p class="text-center small text-secondary mt-4 mb-0">
    <a href="{{ route('login') }}" class="link-wari">Retour à la connexion</a>
</p>

@endsection