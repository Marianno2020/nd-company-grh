<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titre') | ND COMPANY GRH</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        html { font-size: 14px; }
        body { background: #f3f6fa; color: #1b2a3d; }
        .menu { --bs-offcanvas-width: 14rem; background: linear-gradient(180deg, #06365c, #04233d) !important; }
        @media (min-width: 992px) { .menu { width: 13.5rem; height: 100vh; position: sticky; top: 0; overflow-y: auto; scrollbar-width: thin; } }
        .menu .groupe { color: #8fb3d1; font-size: .68rem; text-transform: uppercase; letter-spacing: .06em; margin: .55rem 0 .1rem .5rem; }
        .menu a { color: #e8f1f9; border-radius: .35rem; padding: .22rem .55rem; font-size: .92rem; }
        .menu a.active, .menu a:hover { background: #0a6fb0; color: #fff; }
        header { position: sticky; top: 0; z-index: 10; }
        h1.h3 { font-size: 1.25rem; font-weight: 600; }
        h2.h5 { font-size: 1.05rem; }
        .btn { --bs-btn-padding-y: .28rem; --bs-btn-padding-x: .65rem; --bs-btn-font-size: .9rem; }
        .btn-sm { --bs-btn-padding-y: .1rem; --bs-btn-padding-x: .45rem; --bs-btn-font-size: .8rem; }
        .btn-primary { --bs-btn-bg: #0a6fb0; --bs-btn-border-color: #0a6fb0; }
        .form-control, .form-select { padding-top: .28rem; padding-bottom: .28rem; font-size: .9rem; }
        .form-label { margin-bottom: .15rem; font-size: .85rem; color: #51657c; }
        .table { --bs-table-hover-bg: #eef6fc; font-size: .88rem; }
        .table > :not(caption) > * > * { padding: .32rem .6rem; }
        .table thead th { background: #e9f1f8; color: #06365c; font-weight: 600; white-space: nowrap; }
        .table tbody tr:hover > * { --bs-table-bg-state: var(--bs-table-hover-bg); }
        .border.rounded, .card { border-color: #dde6ef !important; border-radius: .6rem !important; box-shadow: 0 1px 4px rgba(6, 54, 92, .06); }
        .card-body { padding: .65rem .85rem; }
        .card .fs-4 { font-size: 1.25rem !important; color: #06365c; }
        .alert { padding: .5rem .85rem; }
        #evolution, #societes { max-height: 210px; }
        @media print { .menu, header, .d-print-none { display: none !important; } body { background: #fff; display: block !important; } .table-responsive { overflow: visible !important; } @page { size: A4 landscape; margin: 10mm; } }
    </style>
</head>
<body class="d-lg-flex">
<aside class="offcanvas-lg offcanvas-start menu flex-shrink-0" id="menu" tabindex="-1">
    <div class="p-2 w-100">
        <div class="text-white fw-bold px-2 py-1"><i class="bi bi-building me-2"></i>ND COMPANY</div>
        @php
            $groupes = [
                '' => [['dashboard', 'Tableau de bord', 'house', null]],
                'Personnel' => [['employes.index', 'Employés', 'person-badge', 'employes.voir'], ['contrats.index', 'Contrats', 'file-earmark-text', 'employes.voir'],
                    ['departements.index', 'Départements', 'diagram-3', 'employes.voir'], ['postes.index', 'Postes', 'briefcase', 'employes.voir']],
                'Temps et paie' => [['presences.index', 'Présences', 'clock', 'employes.voir'], ['conges.index', 'Mes congés', 'airplane', 'conges.demander'],
                    ['conges.validation', 'Valider les congés', 'check2-square', ['conges.valider_equipe', 'conges.valider_rh']], ['paie.index', 'Paie', 'cash-stack', 'paie.voir']],
                'Talents' => [['offres.index', 'Recrutement', 'person-plus', 'employes.voir'], ['formations.index', 'Formations', 'mortarboard', 'employes.voir'],
                    ['evaluations.index', 'Évaluations', 'star', ['employes.voir', 'conges.valider_equipe']], ['sanctions.index', 'Sanctions', 'shield-exclamation', 'employes.gerer']],
                'Gestion' => [['rapports.index', 'Rapports', 'bar-chart', 'rapports.voir'], ['utilisateurs.index', 'Utilisateurs', 'people', 'utilisateurs.gerer']],
            ];
        @endphp
        <nav class="nav flex-column">
            @foreach ($groupes as $groupe => $liens)
                @php $visibles = array_filter($liens, fn ($l) => ! $l[3] || auth()->user()->canAny((array) $l[3])); @endphp
                @if ($visibles && $groupe) <div class="groupe">{{ $groupe }}</div> @endif
                @foreach ($visibles as [$route, $libelle, $icone, $droit])
                    <a class="nav-link @if (request()->routeIs($route === 'conges.index' ? $route : str_replace('.index', '.*', $route))) active @endif" href="{{ route($route) }}"><i class="bi bi-{{ $icone }} me-2"></i>{{ $libelle }}</a>
                @endforeach
            @endforeach
        </nav>
    </div>
</aside>
<div class="flex-grow-1" style="min-width:0">
    <header class="d-flex align-items-center gap-2 bg-white border-bottom px-3 py-1">
        <button class="btn btn-outline-secondary d-lg-none" data-bs-toggle="offcanvas" data-bs-target="#menu" aria-label="Menu"><i class="bi bi-list"></i></button>
        <span class="ms-auto"><i class="bi bi-person-circle me-1"></i>{{ auth()->user()->name }}</span>
        <a class="btn btn-sm btn-link" href="{{ route('motdepasse.edit') }}">Mot de passe</a>
        <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn btn-sm btn-outline-primary">Se déconnecter</button></form>
    </header>
    <main class="p-2 p-md-3">
        <h1 class="h3 mb-2">@yield('titre')</h1>
        @if (session('succes')) <div class="alert alert-success">{{ session('succes') }}</div> @endif
        @if ($errors->any()) <div class="alert alert-danger">{{ $errors->first() }}</div> @endif
        @yield('contenu')
    </main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
