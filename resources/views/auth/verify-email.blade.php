@extends('layouts.guest')
@section('title', 'Vérifier ton email — WariGo')

@section('content')

<h5 class="fw-bold mb-1">Vérifiez votre adresse email</h5>
<p class="text-secondary small mb-4">
    Merci de vous être inscrit ! Avant de continuer, pouvez-vous confirmer votre adresse email en cliquant sur le lien qu'on vient de vous envoyer ?
    Si vous ne l'avez pas reçu, cliquez sur le bouton ci-dessous pour en demander un nouveau.
</p>

@if (session('status') == 'verification-link-sent')
    <div class="alert alert-success py-2 small">
        Un nouveau lien de vérification a été envoyé à votre adresse email.
    </div>
@endif

<div class="d-flex align-items-center justify-content-between">
    <form method="POST" action="{{ route('verification.send') }}">
        @csrf
        <button type="submit" class="btn btn-wari-primary btn-sm">Renvoyer l'email de vérification</button>
    </form>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="btn btn-link btn-sm text-secondary text-decoration-none">Se déconnecter</button>
    </form>
</div>

@endsection