@extends('layouts.guest')
@section('title', 'Administration — WariGo')

@section('content')

<h5 class="fw-bold mb-1">Espace administrateur</h5>
<p class="text-secondary small mb-4">Accès réservé.</p>

@if ($errors->any())
    <div class="alert alert-danger py-2 small">{{ $errors->first() }}</div>
@endif

<form method="POST" action="{{ route('admin.connecter') }}">
    @csrf
    <div class="mb-3">
        <label class="form-label small fw-semibold">Email</label>
        <input type="email" name="email" class="form-control" required autofocus>
    </div>
    <div class="mb-3">
        <label class="form-label small fw-semibold">Mot de passe</label>
        <input type="password" name="password" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-wari-primary w-100">Se connecter</button>
</form>

@endsection