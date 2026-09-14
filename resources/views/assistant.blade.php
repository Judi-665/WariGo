@extends('layouts.app')
@section('title', 'Assistant IA — WariGo')

@section('content')

<div class="row justify-content-center">
    <div class="col-lg-7">

        <div class="card-wari p-4 mb-3">
            <h6 class="fw-bold mb-3"><i class="bi bi-chat-dots me-1"></i>Mon assistant WariGo</h6>
            <p class="text-secondary small mb-3">Écrivez vôtre vente ou vôtre dépense normalement, comme à un ami.</p>

            <div class="input-group mb-2">
                <textarea id="messageInput" class="form-control" rows="2" placeholder="Ex: J'ai vendu 3 chemises à 5000 F et payé 2000 F de transport"></textarea>
            </div>
            <button id="btnAnalyser" class="btn btn-wari-primary" onclick="analyserMessage()">
                <span id="btnText"><i class="bi bi-send me-1"></i>Envoyer</span>
                <span id="btnLoading" style="display:none;"><span class="spinner-border spinner-border-sm me-1"></span>Analyse...</span>
            </button>
        </div>

        <div id="resultatZone"></div>

    </div>
</div>

<div class="toast-container position-fixed bottom-0 end-0 p-3">
    <div id="toastSucces" class="toast align-items-center text-white border-0" style="background:var(--wari-succes);" role="alert">
        <div class="d-flex">
            <div class="toast-body">Opération enregistrée.</div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    </div>
</div>

<script>
async function analyserMessage() {
    const input = document.getElementById('messageInput');
    const message = input.value.trim();
    if (!message) return;

    document.getElementById('btnText').style.display = 'none';
    document.getElementById('btnLoading').style.display = 'inline';
    document.getElementById('btnAnalyser').disabled = true;

    try {
        const res = await fetch("{{ route('assistant.analyser') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
            },
            body: JSON.stringify({ message })
        });
        const data = await res.json();
        afficherResultat(data);
        input.value = '';
    } catch (e) {
        afficherErreur("Erreur réseau. Vérifie ta connexion et réessaie.");
    }

    document.getElementById('btnText').style.display = 'inline';
    document.getElementById('btnLoading').style.display = 'none';
    document.getElementById('btnAnalyser').disabled = false;
}

function afficherResultat(data) {
    const zone = document.getElementById('resultatZone');

    if (data.erreur) {
        afficherErreur(data.message);
        return;
    }

    let html = '';

    if (data.clarification) {
        html += `<div class="card-wari p-3 mb-2" style="border-color:var(--wari-or);">
            <div class="small"><i class="bi bi-question-circle me-1" style="color:var(--wari-or);"></i>${data.clarification}</div>
        </div>`;
    }

    (data.operations || []).forEach((op, i) => {
        const couleur = op.type === 'vente' ? 'var(--wari-succes)' : 'var(--wari-terre)';
        const signe = op.type === 'vente' ? '+' : '-';
        html += `
        <div class="card-wari p-3 mb-2" id="op-${i}">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <div>
                    <span class="badge rounded-pill mb-1" style="background:${op.type === 'vente' ? 'rgba(62,124,89,0.12)' : 'rgba(168,72,46,0.12)'}; color:${couleur};">
                        ${op.type === 'vente' ? 'Vente' : 'Dépense'}
                    </span>
                    <div class="fw-semibold">${op.produit ?? 'Non précisé'}${op.quantite ? ' × ' + op.quantite : ''}</div>
                    <div class="small text-secondary">${op.date}</div>
                </div>
                <div class="fw-bold" style="color:${couleur};">${signe}${Number(op.montant).toLocaleString('fr-FR')} F</div>
            </div>
            <button class="btn btn-wari-primary btn-sm w-100" onclick="confirmerOperation(${i}, this)"
                data-type="${op.type}" data-produit="${op.produit ?? ''}" data-quantite="${op.quantite ?? ''}"
                data-montant="${op.montant}" data-date="${op.date}">
                <i class="bi bi-check-circle me-1"></i>Confirmer et enregistrer
            </button>
        </div>`;
    });

    zone.innerHTML = html || zone.innerHTML;
}

function afficherErreur(msg) {
    document.getElementById('resultatZone').innerHTML =
        `<div class="alert alert-danger py-2 small">${msg}</div>`;
}

async function confirmerOperation(i, btn) {
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span>';

    const payload = {
        type: btn.dataset.type,
        produit: btn.dataset.produit || null,
        quantite: btn.dataset.quantite || null,
        montant: btn.dataset.montant,
        date: btn.dataset.date,
    };

    try {
        const res = await fetch("{{ route('assistant.confirmer') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
            },
            body: JSON.stringify(payload)
        });
        const data = await res.json();

        if (data.success) {
            document.getElementById('op-' + i).remove();
            new bootstrap.Toast(document.getElementById('toastSucces')).show();
        }
    } catch (e) {
        btn.disabled = false;
        btn.innerHTML = '<i class="bi bi-check-circle me-1"></i>Confirmer et enregistrer';
    }
}
</script>

@endsection