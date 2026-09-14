<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Wari' }}</title>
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
        body{ background:var(--wari-bg); color:var(--wari-text); min-height:100vh; }
        .auth-wrap{ min-height:100vh; display:flex; align-items:center; justify-content:center; padding:32px 16px; }
        .brand-wari{ font-weight:800; font-size:1.5rem; color:var(--wari-indigo); text-decoration:none; }
        .card-wari{ background:var(--wari-card); border:1px solid var(--wari-line); border-radius:12px; max-width:420px; width:100%; }
        .btn-wari-primary{ background:var(--wari-indigo); border-color:var(--wari-indigo); color:#fff; font-weight:600; }
        .btn-wari-primary:hover{ background:#1a2846; border-color:#1a2846; color:#fff; }
        .form-control:focus{ border-color:var(--wari-or); box-shadow:0 0 0 0.2rem rgba(227,162,60,0.18); }
        .link-wari{ color:var(--wari-indigo); text-decoration:none; font-weight:600; }
        .link-wari:hover{ text-decoration:underline; }
    </style>
</head>
<body>
    <div class="auth-wrap">
        <div class="w-100" style="max-width:420px;">
            <div class="text-center mb-4">
                <a href="{{ route('welcome') }}" class="brand-wari">Wari</a>
            </div>
            <div class="card-wari p-4 p-md-5 shadow-sm mx-auto">
                {{ $slot }}
            </div>
        </div>
    </div>
</body>
</html>
