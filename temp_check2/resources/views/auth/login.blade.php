@extends('layouts.guest')
@section('title', 'Se connecter — Wari')

@section('content')

<h5 class="fw-bold mb-1">Se connecter</h5>
<p class="text-secondary small mb-4">Content de te revoir sur WariGo.</p>

@if (session('status'))
    <div class="alert alert-success py-2 small">{{ session('status') }}</div>
@endif

@if ($errors->any())
    <div class="alert alert-danger py-2 small">{{ $errors->first() }}</div>
@endif

<form method="POST" action="{{ route('login') }}">
    @csrf

    <div class="mb-3">
        <label for="email" class="form-label small fw-semibold">Adresse email</label>
        <input type="email" name="email" id="email" class="form-control" value="{{ old('email') }}" required autofocus>
    </div>

    <div class="mb-3">
        <label for="password" class="form-label small fw-semibold">Mot de passe</label>
        <div class="input-group">
            <input type="password" name="password" id="password" class="form-control" required>
            <button class="btn btn-outline-secondary" type="button" onclick="togglePwd('password', this)"><i class="bi bi-eye-slash"></i></button>
        </div>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="form-check">
            <input class="form-check-input" type="checkbox" name="remember" id="remember">
            <label class="form-check-label small" for="remember">Se souvenir de moi</label>
        </div>
        @if (Route::has('password.request'))
            <a href="{{ route('password.request') }}" class="link-wari small">Mot de passe oublié ?</a>
        @endif
    </div>

    <button type="submit" class="btn btn-wari-primary w-100 py-2">Se connecter</button>
</form>

<p class="text-center small text-secondary mt-4 mb-0">
    Pas encore de compte ? <a href="{{ route('register') }}" class="link-wari">S'inscrire</a>
</p>
<p class="text-center small mt-3 mb-0">
    <a href="{{ url('/') }}" class="text-secondary text-decoration-none">
        <i class="bi bi-arrow-left me-1"></i>Retour à l'accueil
    </a>
</p>
<script>
function togglePwd(id, btn){
    const input = document.getElementById(id);
    const icon = btn.querySelector('i');
    if(input.type === 'password'){ input.type = 'text'; icon.className = 'bi bi-eye'; }
    else { input.type = 'password'; icon.className = 'bi bi-eye-slash'; }
}
</script>
@endsection