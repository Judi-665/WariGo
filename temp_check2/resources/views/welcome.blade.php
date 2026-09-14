<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>WariGo — Gère tes ventes et dépenses simplement</title>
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
  }
  body{ background:var(--wari-bg); color:var(--wari-text); overflow-x:hidden; }
  .navbar-wari{ background:var(--wari-bg); border-bottom:1px solid var(--wari-line); }
  .brand-wari{ font-weight:800; font-size:1.3rem; color:var(--wari-indigo)!important; }
  .btn-wari-primary{ background:var(--wari-indigo); border-color:var(--wari-indigo); color:#fff; font-weight:600; }
  .btn-wari-primary:hover{ background:#1a2846; border-color:#1a2846; color:#fff; }
  .btn-wari-outline{ border:1.5px solid var(--wari-indigo); color:var(--wari-indigo); font-weight:600; background:transparent; }
  .btn-wari-outline:hover{ background:var(--wari-indigo); color:#fff; }
  .hero-title{ font-weight:800; color:var(--wari-text); }
  .hero-title .accent{ color:var(--wari-indigo); }
  .card-wari{ background:var(--wari-card); border:1px solid var(--wari-line); border-radius:12px; }
  .icon-plain{ font-size:20px; color:var(--wari-indigo); }
  .pricing-card{ background:var(--wari-card); border:1px solid var(--wari-line); border-radius:12px; height:100%; }
  .pricing-featured{ border:2px solid var(--wari-or); position:relative; }
  .pricing-badge{
    position:absolute; top:-11px; left:50%; transform:translateX(-50%);
    background:var(--wari-or); color:#251F1A; font-size:10.5px; font-weight:700;
    padding:3px 12px; border-radius:20px; white-space:nowrap;
  }
  .price-amount{ font-weight:800; font-size:1.5rem; color:var(--wari-text); }
  .pricing-featured .price-amount{ color:var(--wari-indigo); }
  .price-unit{ font-size:12px; color:var(--wari-muted); }
  .section-title{ font-weight:800; color:var(--wari-text); }
  .footer-wari{ background:var(--wari-indigo); color:#c7d0e0; }
  @media (max-width:575.98px){
    .hero-title{ font-size:1.7rem; }
  }
</style>
</head>
<body>

<nav class="navbar navbar-wari py-3">
  <div class="container d-flex justify-content-between align-items-center flex-wrap gap-2">
    <span class="brand-wari">WariGo</span>
    <div class="d-flex gap-2 flex-wrap">
      <a href="{{ route('login') }}" class="btn btn-wari-outline btn-sm px-3">Se connecter</a>
      <a href="{{ route('register') }}" class="btn btn-wari-primary btn-sm px-3">S'inscrire</a>
    </div>
  </div>
</nav>

{{-- HERO --}}
<section class="py-5">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-12 col-lg-6">
        <span class="badge rounded-pill mb-3" style="background:var(--wari-card); border:1px solid var(--wari-line); color:var(--wari-muted); font-weight:600; padding:7px 14px;">
          5 jours d'essai gratuit
        </span>
        <h1 class="hero-title mb-3" style="font-size:2.3rem; line-height:1.2;">
          Tiens tes comptes <span class="accent">aussi simplement</span> qu'un message
        </h1>
        <p class="text-secondary mb-4" style="max-width:44ch; font-size:16px;">
          Écris ta vente ou ta dépense comme tu le ferais à un ami. WariGo enregistre
          l'opération, met à jour ton bénéfice et garde ton historique — sans notion
          de comptabilité nécessaire.
        </p>
        <div class="d-flex gap-2 flex-wrap">
          <a href="{{ route('register') }}" class="btn btn-wari-primary btn-lg px-4">S'inscrire gratuitement</a>
          <a href="{{ route('login') }}" class="btn btn-wari-outline btn-lg px-4">Se connecter</a>
        </div>
      </div>

      <div class="col-12 col-lg-6">
        <div class="card-wari p-3 p-md-4 shadow-sm mx-auto" style="max-width:420px;">
          <div class="d-flex align-items-center gap-2 mb-3">
            <i class="bi bi-chat-dots icon-plain"></i>
            <span class="fw-semibold small text-muted">Mon Assistant WariGo</span>
          </div>
          <div class="p-3 rounded-3 mb-3" style="background:var(--wari-bg); border:1px solid var(--wari-line); font-style:italic; font-size:14px;">
            « J'ai vendu 3 chemises à 5 000 F et payé 2 000 F de transport »
          </div>
          <div class="d-flex justify-content-between align-items-center py-2 border-bottom small">
            <span class="text-truncate me-2">Vente — Chemises</span>
            <span class="fw-semibold flex-shrink-0">+5 000 F</span>
          </div>
          <div class="d-flex justify-content-between align-items-center py-2 border-bottom small">
            <span class="text-truncate me-2">Dépense — Transport</span>
            <span class="fw-semibold flex-shrink-0">-2 000 F</span>
          </div>
          <div class="d-flex justify-content-between align-items-center pt-3">
            <span class="fw-semibold">Bénéfice</span>
            <span class="fw-bold" style="color:var(--wari-indigo);">3 000 F</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

{{-- CE QUE FAIT WariGo --}}
<section class="py-5" style="background:var(--wari-card); border-top:1px solid var(--wari-line); border-bottom:1px solid var(--wari-line);">
  <div class="container">
    <div class="row g-4">
      <div class="col-12 col-md-4">
        <i class="bi bi-chat-dots icon-plain d-block mb-2"></i>
        <h6 class="fw-bold mb-1">Un message suffit</h6>
        <p class="text-secondary small mb-0">Décris ta vente ou dépense normalement — l'assistant identifie tout automatiquement.</p>
      </div>
      <div class="col-12 col-md-4">
        <i class="bi bi-graph-up-arrow icon-plain d-block mb-2"></i>
        <h6 class="fw-bold mb-1">Bénéfice calculé pour toi</h6>
        <p class="text-secondary small mb-0">Résumés quotidien, hebdomadaire et mensuel mis à jour en temps réel.</p>
      </div>
      <div class="col-12 col-md-4">
        <i class="bi bi-phone icon-plain d-block mb-2"></i>
        <h6 class="fw-bold mb-1">Pensé pour ton smartphone</h6>
        <p class="text-secondary small mb-0">Interface claire, gros boutons, une opération enregistrée en quelques secondes.</p>
      </div>
    </div>
  </div>
</section>

{{-- OFFRES --}}
<section class="py-5">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="section-title mb-2">Des offres simples</h2>
      <p class="text-secondary">Commence gratuitement, continue au tarif qui te convient.</p>
    </div>

    <div class="row row-cols-2 row-cols-md-3 row-cols-lg-5 g-3 g-lg-4">

      <div class="col">
        <div class="pricing-card p-3 p-lg-4 text-center">
          <h6 class="fw-bold mb-2 small">Essai</h6>
          <div class="price-amount" style="font-size:1.2rem;">Gratuit</div>
          <div class="price-unit mb-2">5 jours</div>
          <p class="text-secondary small mb-0 d-none d-lg-block">Découvre Wari sans engagement</p>
        </div>
      </div>

      <div class="col">
        <div class="pricing-card p-3 p-lg-4 text-center">
          <h6 class="fw-bold mb-2 small">Hebdomadaire</h6>
          <div class="price-amount">500</div>
          <div class="price-unit mb-2">FCFA / 7j</div>
          <p class="text-secondary small mb-0 d-none d-lg-block">Pour tester en conditions réelles</p>
        </div>
      </div>

      <div class="col">
        <div class="pricing-card pricing-featured p-3 p-lg-4 text-center">
          <span class="pricing-badge">Populaire</span>
          <h6 class="fw-bold mb-2 small mt-1">15 jours</h6>
          <div class="price-amount">800</div>
          <div class="price-unit mb-2">FCFA</div>
          <p class="text-secondary small mb-0 d-none d-lg-block">Le bon compromis pour démarrer</p>
        </div>
      </div>

      <div class="col">
        <div class="pricing-card p-3 p-lg-4 text-center">
          <h6 class="fw-bold mb-2 small">Mensuel</h6>
          <div class="price-amount">1 500</div>
          <div class="price-unit mb-2">FCFA / mois</div>
          <p class="text-secondary small mb-0 d-none d-lg-block">Le choix des habitués</p>
        </div>
      </div>

      <div class="col">
        <div class="pricing-card p-3 p-lg-4 text-center">
          <h6 class="fw-bold mb-2 small">3 mois</h6>
          <div class="price-amount">4 000</div>
          <div class="price-unit mb-2">FCFA</div>
          <p class="text-secondary small mb-0 d-none d-lg-block">Le tarif le plus avantageux</p>
        </div>
      </div>

    </div>

    <div class="text-center mt-5">
      <a href="{{ route('register') }}" class="btn btn-wari-primary btn-lg px-5">Commencer gratuitement</a>
    </div>
  </div>
</section>

<footer class="footer-wari py-4 text-center small">
  <div class="container">
    &copy; {{ date('Y') }} WariGo — Gère tes ventes et dépenses simplement.
  </div>
</footer>

</body>
</html>