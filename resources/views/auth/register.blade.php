@extends('layouts.guest')
@section('title', 'Créer un compte — WariGo')

@section('content')

<h5 class="fw-bold mb-1">Créer un compte</h5>
<p class="text-secondary small mb-4">Juste un email et un mot de passe pour commencer.</p>

@if ($errors->any())
    <div class="alert alert-danger py-2 small">{{ $errors->first() }}</div>
@endif

<form method="POST" action="{{ route('register') }}">
    @csrf

    <div class="mb-3">
        <label for="email" class="form-label small fw-semibold">Adresse email</label>
        <input type="email" name="email" id="email" class="form-control" placeholder="votre@email.com" value="{{ old('email') }}" required autofocus>
        @error('email') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
    </div>

    <div class="mb-3">
        <label for="password" class="form-label small fw-semibold">Mot de passe</label>
        <div class="input-group">
            <input type="password" name="password" id="password" class="form-control" placeholder="Minimum 8 caractères" required>
            <button class="btn btn-outline-secondary" type="button" onclick="togglePwd('password', this)"><i class="bi bi-eye-slash"></i></button>
        </div>
        @error('password') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
    </div>

    <div class="mb-3">
        <label for="password_confirmation" class="form-label small fw-semibold">Confirmer le mot de passe</label>
        <div class="input-group">
            <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" placeholder="Répétez le mot de passe" required>
            <button class="btn btn-outline-secondary" type="button" onclick="togglePwd('password_confirmation', this)"><i class="bi bi-eye-slash"></i></button>
        </div>
    </div>

    <details class="mb-4">
        <summary class="small fw-semibold" style="color:var(--wari-indigo); cursor:pointer;">
            <i class="bi bi-shop me-1"></i>Ajouter les infos de ma boutique (optionnel)
        </summary>
        <div class="mt-3">
            <div class="mb-3">
                <label for="name" class="form-label small fw-semibold">Nom complet</label>
                <input type="text" name="name" id="name" class="form-control" value="{{ old('name') }}">
            </div>
            <div class="mb-3">
                <label for="boutique_nom" class="form-label small fw-semibold">Nom de la boutique</label>
                <input type="text" name="boutique_nom" id="boutique_nom" class="form-control" value="{{ old('boutique_nom') }}">
            </div>
            <div>
                <label for="telephone" class="form-label small fw-semibold">Téléphone</label>
                <input type="tel" name="telephone" id="telephone" class="form-control" placeholder="+229 XX XX XX XX" value="{{ old('telephone') }}">
            </div>
        </div>
    </details>

    <button type="submit" class="btn btn-wari-primary w-100 py-2">Créer mon compte</button>
</form>

<p class="text-center small text-secondary mt-4 mb-0">
    Déjà inscrit ? <a href="{{ route('login') }}" class="link-wari">Se connecter</a>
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