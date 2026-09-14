@extends('layouts.app')
@section('title', 'Abonnement — WariGo')

@section('content')

@if (session('status'))
    <div class="alert alert-warning py-2 small">{{ session('status') }}</div>
@endif

@if ($errors->any())
    <div class="alert alert-danger py-2 small">{{ $errors->first() }}</div>
@endif

<div class="row justify-content-center g-4">

    <div class="col-lg-5">
        <div class="card-wari p-4">
            <h6 class="fw-bold mb-3">Activer mon abonnement</h6>
            <p class="text-secondary small mb-3">Vous avez déjà payé ? Collez votre clé d'activation ici.</p>

            <form method="POST" action="{{ route('abonnement.activer') }}">
                @csrf
                <div class="mb-3">
                    <input type="text" name="licence_key" class="form-control" placeholder="Ex: ABC-123-XYZ-789" required>
                </div>
                <button type="submit" class="btn btn-wari-primary w-100">Activer</button>
            </form>
        </div>
    </div>

    <div class="col-lg-7">
    <div class="card-wari p-4">
        <h6 class="fw-bold mb-3">Choisir une offre</h6>

        <div class="row row-cols-1 row-cols-md-2 g-3">

            <div class="col">
                <div class="border rounded-3 p-3 text-center h-100" style="border-color:var(--wari-line)!important;">
                    <div class="small fw-semibold mb-1">Hebdomadaire</div>
                    <div class="fw-bold mb-2" style="color:var(--wari-indigo); font-size:1.2rem;">600 F</div>
                    <button type="button" class="btn btn-wari-primary btn-sm w-100"
                        onclick="ouvrirPaiement('https://hdtavlqm.mychariow.com/prd_b5efsx4d')">Acheter maintenant</button>
                </div>
            </div>

            <div class="col">
                <div class="border rounded-3 p-3 text-center h-100" style="border-color:var(--wari-line)!important;">
                    <div class="small fw-semibold mb-1">15 jours</div>
                    <div class="fw-bold mb-2" style="color:var(--wari-indigo); font-size:1.2rem;">900 F</div>
                    <button type="button" class="btn btn-wari-primary btn-sm w-100"
                        onclick="ouvrirPaiement('https://hdtavlqm.mychariow.com/prd_1wnkv2n0')">Acheter maintenant</button>
                </div>
            </div>

            <div class="col">
                <div class="border rounded-3 p-3 text-center h-100" style="border-color:var(--wari-line)!important;">
                    <div class="small fw-semibold mb-1">Mensuel</div>
                    <div class="fw-bold mb-2" style="color:var(--wari-indigo); font-size:1.2rem;">1 650 F</div>
                    <button type="button" class="btn btn-wari-primary btn-sm w-100"
                        onclick="ouvrirPaiement('https://hdtavlqm.mychariow.com/prd_pyxp1k18')">Acheter maintenant</button>
                </div>
            </div>

            <div class="col">
                <div class="border rounded-3 p-3 text-center h-100" style="border-color:var(--wari-line)!important;">
                    <div class="small fw-semibold mb-1">3 mois</div>
                    <div class="fw-bold mb-2" style="color:var(--wari-indigo); font-size:1.2rem;">4 500 F</div>
                    <button type="button" class="btn btn-wari-primary btn-sm w-100"
                        onclick="ouvrirPaiement('https://hdtavlqm.mychariow.com/prd_rijheqip')">Acheter maintenant</button>
                </div>
            </div>

        </div>

        <p class="text-secondary small mt-4 mb-0">
    Après paiement, vous recevrez une clé d'activation à coller à gauche pour activer votre abonnement.
</p>
    </div>
</div>

{{-- Modal de paiement --}}
<div class="modal fade" id="modalPaiement" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content" style="border-radius:12px; overflow:hidden;">
            <div class="modal-header py-2">
                <h6 class="modal-title small fw-bold">Paiement</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0">
                <iframe id="iframePaiement" src="" style="width:100%; height:70vh; border:none;"></iframe>
            </div>
        </div>
    </div>
</div>

<script>
function ouvrirPaiement(url) {
    document.getElementById('iframePaiement').src = url;
    new bootstrap.Modal(document.getElementById('modalPaiement')).show();
}
</script>

@endsection