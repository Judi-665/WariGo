<!DOCTYPE html>
<html lang="fr">
<head>
    <link rel="manifest" href="/manifest.json">
<meta name="theme-color" content="#22345A">
<link rel="apple-touch-icon" href="/icons/icon-192.png">
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title', 'WariGo')</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<style>
  :root{
    --wari-indigo:#22345A;
    --wari-or:#E3A23C;
    --wari-bg:#FAF6EC;
    --wari-card:#FFFDF8;
    --wari-line:#E7E0CE;
    --wari-text:#251F1A;
    --wari-muted:#78705F;
    --wari-succes:#3E7C59;
    --wari-terre:#A8482E;
  }
  body{ background:var(--wari-bg); color:var(--wari-text); }
  .navbar-wari{ background:var(--wari-card); border-bottom:1px solid var(--wari-line); }
  .brand-wari{ font-weight:800; font-size:1.3rem; color:var(--wari-indigo)!important; }
  .card-wari{ background:var(--wari-card); border:1px solid var(--wari-line); border-radius:12px; }
  .btn-wari-primary{ background:var(--wari-indigo); border-color:var(--wari-indigo); color:#fff; font-weight:600; }
  .btn-wari-primary:hover{ background:#1a2846; border-color:#1a2846; color:#fff; }
  .stat-label{ font-size:12px; color:var(--wari-muted); font-weight:600; text-transform:uppercase; letter-spacing:0.03em; }
  .stat-value{ font-weight:800; font-size:1.5rem; }
  .form-control:focus{ border-color:var(--wari-or); box-shadow:0 0 0 0.2rem rgba(227,162,60,0.18); }
  .profile-avatar{
    width:34px; height:34px; border-radius:50%; background:var(--wari-indigo); color:#fff;
    display:flex; align-items:center; justify-content:center; font-weight:700; font-size:14px; flex-shrink:0;
  }
</style>
</head>
<body>

<nav class="navbar navbar-wari py-3">
  <div class="container d-flex justify-content-between align-items-center">
    <span class="brand-wari">WariGo</span>
    <div class="d-flex align-items-center gap-2">

      @if(request()->routeIs('abonnement.index'))
          <a href="{{ route('dashboard') }}" class="btn btn-wari-outline btn-sm">
              <i class="bi bi-speedometer2 me-1"></i><span class="d-none d-sm-inline">Tableau de bord</span>
          </a>
      @else
          <a href="{{ route('abonnement.index') }}" class="btn btn-wari-outline btn-sm">
              <i class="bi bi-credit-card me-1"></i><span class="d-none d-sm-inline">Abonnement</span>
          </a>
      @endif

      <a href="{{ route('profile.edit') }}" class="d-flex align-items-center gap-2 text-decoration-none">
    <div class="profile-avatar">{{ strtoupper(substr(auth()->user()->boutique_nom ?? auth()->user()->name, 0, 1)) }}</div>
    <span class="small fw-semibold d-none d-sm-inline text-dark">{{ auth()->user()->boutique_nom ?? auth()->user()->name }}</span>
</a>
      <form method="POST" action="{{ route('logout') }}" class="ms-1">
        @csrf
        <button type="submit" class="btn btn-outline-secondary btn-sm">
          <i class="bi bi-box-arrow-right"></i>
        </button>
      </form>
    </div>
  </div>
</nav>

<main class="container py-4">

@php
    $joursRestants = auth()->user()->joursAvantExpiration();
@endphp

@if(!is_null($joursRestants) && $joursRestants <= 3)
<div class="alert d-flex justify-content-between align-items-center flex-wrap gap-2 py-2 mb-3"
     style="background:rgba(227,162,60,0.12); border:1px solid var(--wari-or); color:#6e4d0e;">
    <span class="small">
        <i class="bi bi-clock-history me-1"></i>
        @if($joursRestants <= 0)
            Ton accès a expiré aujourd'hui.
        @elseif($joursRestants === 1)
            Ton accès expire demain.
        @else
            Ton accès expire dans {{ $joursRestants }} jours.
        @endif
    </span>
    <a href="{{ route('abonnement.index') }}" class="btn btn-wari-primary btn-sm">Renouveler mon abonnement</a>
</div>
@endif

@yield('content')
</main>

{{-- Bouton flottant --}}
<button id="btnAssistantFloat" onclick="toggleAssistant()"
    style="position:fixed; bottom:22px; right:22px; width:56px; height:56px; border-radius:50%;
           background:var(--wari-indigo); color:#fff; border:none; box-shadow:0 6px 18px rgba(34,52,90,0.35);
           font-size:22px; z-index:1050;">
    <i class="bi bi-chat-dots-fill" id="iconAssistant"></i>
</button>

{{-- Panneau chat --}}
<div id="panelAssistant"
    style="display:none; position:fixed; bottom:90px; right:22px; width:340px; max-width:92vw;
           max-height:70vh; background:var(--wari-card); border:1px solid var(--wari-line);
           border-radius:14px; box-shadow:0 12px 32px rgba(0,0,0,0.18); z-index:1050;
           display:flex; flex-direction:column; overflow:hidden;">

    <div class="d-flex justify-content-between align-items-center px-3 py-2" style="background:var(--wari-indigo);">
        <span class="text-white small fw-semibold"><i class="bi bi-chat-dots me-1"></i>Mon assistant WariGo</span>
        <button onclick="toggleAssistant()" class="btn-close btn-close-white btn-sm"></button>
    </div>

    <div id="resultatZoneFloat" class="p-3" style="overflow-y:auto; flex:1;">
        <p class="text-secondary small mb-0">Écrivez votre vente ou votre dépense, ex : "3 chemises à 5000 F"</p>
    </div>

    <div class="p-2 border-top d-flex gap-2">
    <textarea id="messageInputFloat" class="form-control form-control-sm" rows="1"
        placeholder="Écrivez ici..." onkeydown="if(event.key==='Enter' && !event.shiftKey){event.preventDefault(); analyserMessageFloat();}"></textarea>
        <button id="btnAnalyserFloat" class="btn btn-wari-primary btn-sm flex-shrink-0" onclick="analyserMessageFloat()">
            <i class="bi bi-send"></i>
        </button>
    </div>
</div>

<div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index:1060;">
    <div id="toastSuccesFloat" class="toast align-items-center text-white border-0" style="background:var(--wari-succes);" role="alert">
        <div class="d-flex">
            <div class="toast-body">Opération enregistrée.</div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    </div>
</div>

@if (!auth()->user()->boutique_nom)
<div class="modal fade" id="completeProfileModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content" style="border-radius:12px; border:1px solid var(--wari-line);">
      <div class="modal-body p-4">
        <h6 class="fw-bold mb-1">Complétez votre profil</h6>
<p class="text-secondary small mb-3">Ces infos nous aident à personnaliser votre espace. Ça prend 10 secondes.</p>
        <form method="POST" action="{{ route('profile.complete') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label small fw-semibold">Nom complet</label>
                <input type="text" name="name" class="form-control" value="{{ auth()->user()->name === 'Commerçant' ? '' : auth()->user()->name }}" required autofocus>
            </div>
            <div class="mb-3">
                <label class="form-label small fw-semibold">Nom de la boutique</label>
                <input type="text" name="boutique_nom" class="form-control" placeholder="Ex: Boutique Chez Awa" required>
            </div>
            <button type="submit" class="btn btn-wari-primary w-100">Valider</button>
        </form>
      </div>
    </div>
  </div>
</div>
@endif

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@if (!auth()->user()->boutique_nom)
<script>
document.addEventListener('DOMContentLoaded', function() {
    new bootstrap.Modal(document.getElementById('completeProfileModal')).show();
});
</script>
@endif
<script>
function toggleAssistant() {
    const panel = document.getElementById('panelAssistant');
    panel.style.display = (panel.style.display === 'none') ? 'flex' : 'none';
}

async function analyserMessageFloat() {
    const input = document.getElementById('messageInputFloat');
    const message = input.value.trim();
    if (!message) return;

    const btn = document.getElementById('btnAnalyserFloat');
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span>';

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

        if (res.status === 429) {
            document.getElementById('resultatZoneFloat').innerHTML =
                '<div class="alert alert-warning py-2 small mb-0">Trop de messages envoyés d\'un coup. Attends une minute et réessaie.</div>';
        } else {
            const data = await res.json();
            afficherResultatFloat(data);
            input.value = '';
        }
    } catch (e) {
        document.getElementById('resultatZoneFloat').innerHTML =
    '<div class="alert alert-warning py-2 small mb-0">Trop de messages envoyés d\'un coup. Attendez une minute et réessayez.</div>';
    }

    btn.disabled = false;
    btn.innerHTML = '<i class="bi bi-send"></i>';
}

function afficherResultatFloat(data) {
    const zone = document.getElementById('resultatZoneFloat');

    if (data.erreur) {
        zone.innerHTML = `<div class="alert alert-danger py-2 small mb-0">${data.message}</div>`;
        return;
    }

    let html = '';

    if (data.clarification) {
        html += `<div class="p-2 rounded-3 mb-2 small" style="background:rgba(227,162,60,0.1); border:1px solid var(--wari-or);">
            <i class="bi bi-question-circle me-1" style="color:var(--wari-or);"></i>${data.clarification}
        </div>`;
    }

    (data.operations || []).forEach((op, i) => {
        const couleur = op.type === 'vente' ? 'var(--wari-succes)' : 'var(--wari-terre)';
        const signe = op.type === 'vente' ? '+' : '-';
        html += `
        <div class="border rounded-3 p-2 mb-2" id="opf-${i}" style="border-color:var(--wari-line)!important;">
            <div class="d-flex justify-content-between align-items-start mb-1">
                <div class="small">
                    <span class="fw-semibold">${op.produit ?? (op.type === 'vente' ? 'Vente' : 'Dépense')}</span>
                    ${op.quantite ? ' × ' + op.quantite : ''}
                    <div class="text-secondary" style="font-size:11px;">${op.date}</div>
                </div>
                <span class="fw-bold small" style="color:${couleur};">${signe}${Number(op.montant).toLocaleString('fr-FR')} F</span>
            </div>
            <button class="btn btn-wari-primary btn-sm w-100" onclick="confirmerOperationFloat(${i}, this)"
                data-type="${op.type}" data-produit="${op.produit ?? ''}" data-quantite="${op.quantite ?? ''}"
                data-montant="${op.montant}" data-date="${op.date}" style="font-size:12px;">
                <i class="bi bi-check-circle me-1"></i>Confirmer
            </button>
        </div>`;
    });

    zone.innerHTML = html || '<p class="text-secondary small mb-0">Rien à confirmer.</p>';
}

async function confirmerOperationFloat(i, btn) {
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
            document.getElementById('opf-' + i).remove();
            new bootstrap.Toast(document.getElementById('toastSuccesFloat')).show();

            // Recharge le dashboard si on y est, pour mettre à jour les totaux
            if (window.location.pathname === '{{ route('dashboard', [], false) }}') {
                setTimeout(() => window.location.reload(), 900);
            }
        }
    } catch (e) {
        btn.disabled = false;
        btn.innerHTML = '<i class="bi bi-check-circle me-1"></i>Confirmer';
    }
}
</script>
<script>
if ('serviceWorker' in navigator) {
    navigator.serviceWorker.register('/sw.js').catch(console.error);
}
</script>

</body>
</html>