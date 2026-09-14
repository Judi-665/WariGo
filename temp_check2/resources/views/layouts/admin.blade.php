<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title', 'Admin — WariGo')</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<style>
  :root{
    --wari-indigo:#22345A; --wari-or:#E3A23C; --wari-bg:#FAF6EC; --wari-card:#FFFDF8;
    --wari-line:#E7E0CE; --wari-text:#251F1A; --wari-muted:#78705F;
    --wari-succes:#3E7C59; --wari-terre:#A8482E;
  }
  body{ background:var(--wari-bg); color:var(--wari-text); }
  .navbar-wari{ background:var(--wari-card); border-bottom:1px solid var(--wari-line); }
  .brand-wari{ font-weight:800; font-size:1.3rem; color:var(--wari-indigo)!important; }
  .card-wari{ background:var(--wari-card); border:1px solid var(--wari-line); border-radius:12px; }
  .btn-wari-primary{ background:var(--wari-indigo); border-color:var(--wari-indigo); color:#fff; font-weight:600; }
  .btn-wari-outline{ border:1.5px solid var(--wari-indigo); color:var(--wari-indigo); font-weight:600; background:transparent; }
  .stat-label{ font-size:12px; color:var(--wari-muted); font-weight:600; text-transform:uppercase; letter-spacing:0.03em; }
  .stat-value{ font-weight:800; font-size:1.5rem; }
</style>
</head>
<body>

<nav class="navbar navbar-wari py-3">
  <div class="container d-flex justify-content-between align-items-center">
    <span class="brand-wari"><i class="bi bi-shield-lock me-1"></i>WariGo Admin</span>
    <form method="POST" action="{{ route('admin.logout') }}">
      @csrf
      <button type="submit" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-box-arrow-right"></i> Déconnexion
      </button>
    </form>
  </div>
</nav>

<main class="container py-4">
  @yield('content')
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>