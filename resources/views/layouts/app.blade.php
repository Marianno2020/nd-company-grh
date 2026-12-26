<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titre') | ND COMPANY GRH</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background: #f2f5f9; }
        .menu { --bs-offcanvas-width: 15rem; background: #06365c !important; }
        @media (min-width: 992px) { .menu { width: 15rem; min-height: 100vh; } }
        .menu a { color: #fff; border-radius: .4rem; }
        .menu a.active, .menu a:hover { background: #0a6fb0; color: #fff; }
        @media print { .menu, header, .d-print-none { display: none !important; } body { background: #fff; display: block !important; } .table-responsive { overflow: visible !important; } @page { size: A4 landscape; margin: 10mm; } }
    </style>
</head>
<body class="d-lg-flex">
<aside class="offcanvas-lg offcanvas-start menu flex-shrink-0" id="menu" tabindex="-1">
    <div class="p-3 w-100">
        <div class="text-white fw-bold fs-5 mb-3"><i class="bi bi-building me-2"></i>ND COMPANY</div>
        @php
            $liens = [
                ['dashboard', 'Tableau de bord', 'house', null],
                ['employes.index', 'Employés', 'person-badge', 'employes.voir'],
                ['presences.index', 'Présences', 'clock', 'employes.voir'],
                ['conges.index', 'Mes congés', 'airplane', 'conges.demander'],
                ['conges.validation', 'Valider les congés', 'check2-square', ['conges.valider_equipe', 'conges.valider_rh']],
                ['paie.index', 'Paie', 'cash-stack', 'paie.voir'],
                ['contrats.index', 'Contrats', 'file-earmark-text', 'employes.voir'],
                ['rapports.index', 'Rapports', 'bar-chart', 'rapports.voir'],
                ['offres.index', 'Recrutement', 'person-plus', 'employes.voir'],
                ['formations.index', 'Formations', 'mortarboard', 'employes.voir'],
                ['evaluations.index', 'Évaluations', 'star', ['employes.voir', 'conges.valider_equipe']],
                ['sanctions.index', 'Sanctions', 'shield-exclamation', 'employes.gerer'],
                ['departements.index', 'Départements', 'diagram-3', 'employes.voir'],
                ['postes.index', 'Postes', 'briefcase', 'employes.voir'],
                ['utilisateurs.index', 'Utilisateurs', 'people', 'utilisateurs.gerer'],
            ];
        @endphp
        <nav class="nav flex-column gap-1">
            @foreach ($liens as [$route, $libelle, $icone, $droit])
                @if (! $droit || auth()->user()->canAny((array) $droit))
                    <a class="nav-link @if (request()->routeIs($route === 'conges.index' ? $route : str_replace('.index', '.*', $route))) active @endif" href="{{ route($route) }}">
                        <i class="bi bi-{{ $icone }} me-2"></i>{{ $libelle }}</a>
                @endif
            @endforeach
        </nav>
    </div>
</aside>
<div class="flex-grow-1" style="min-width:0">
    <header class="d-flex align-items-center gap-3 bg-white border-bottom px-3 py-2">
        <button class="btn btn-outline-secondary d-lg-none" data-bs-toggle="offcanvas" data-bs-target="#menu" aria-label="Menu"><i class="bi bi-list"></i></button>
        <span class="ms-auto"><i class="bi bi-person-circle me-2"></i>{{ auth()->user()->name }}</span>
        <a class="btn btn-sm btn-link" href="{{ route('motdepasse.edit') }}">Mot de passe</a>
        <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn btn-sm btn-outline-primary">Se déconnecter</button></form>
    </header>
    <main class="p-3 p-md-4">
        <h1 class="h3 mb-3">@yield('titre')</h1>
        @if (session('succes')) <div class="alert alert-success">{{ session('succes') }}</div> @endif
        @if ($errors->any()) <div class="alert alert-danger">{{ $errors->first() }}</div> @endif
        @yield('contenu')
    </main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
