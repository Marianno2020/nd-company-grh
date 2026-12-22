<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Connexion | ND COMPANY GRH</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/login.css') }}" rel="stylesheet">
</head>
<body>
<main class="carte">
    <div class="contenu">
        <div class="text-center">
            <span class="logo"><i class="bi bi-building" aria-hidden="true"></i></span>
            <svg class="nom" viewBox="0 0 220 56" role="img" aria-label="ND COMPANY">
                <path id="arc" d="M10 22 Q110 62 210 22" fill="none"/>
                <text><textPath href="#arc" startOffset="50%" text-anchor="middle">ND COMPANY</textPath></text>
            </svg>
            <h1 class="titre">Système de Gestion des Ressources Humaines</h1>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger py-2" role="alert">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('login') }}" novalidate>
            @csrf
            <div class="champ">
                <span class="pastille"><i class="bi bi-person-fill" aria-hidden="true"></i></span>
                <div>
                    <label for="identifiant">E-mail ou matricule</label>
                    <input id="identifiant" name="identifiant" type="text" value="{{ old('identifiant') }}"
                           class="form-control @error('identifiant') is-invalid @enderror"
                           placeholder="Ex. : EMP001" autocomplete="username" required autofocus>
                </div>
            </div>

            <div class="champ">
                <span class="pastille"><i class="bi bi-lock-fill" aria-hidden="true"></i></span>
                <div>
                    <label for="password">Mot de passe</label>
                    <div class="position-relative">
                        <input id="password" name="password" type="password"
                               class="form-control pe-5 @error('password') is-invalid @enderror"
                               autocomplete="current-password" required>
                        <button type="button" id="oeil" class="oeil" aria-label="Afficher le mot de passe">
                            <i class="bi bi-eye-slash"></i>
                        </button>
                    </div>
                </div>
            </div>

            <button type="submit" class="btn connecter w-100">
                <i class="bi bi-box-arrow-in-right me-2" aria-hidden="true"></i>Se connecter
            </button>
        </form>

        <p class="date"><i class="bi bi-calendar3 me-2" aria-hidden="true"></i>Date : {{ now('Indian/Antananarivo')->format('Y-m-d') }}</p>
    </div>

    <svg class="vague" viewBox="0 0 520 80" preserveAspectRatio="none" aria-hidden="true">
        <path fill="#12c2dc" d="M0 20C120 75 260 75 520 10V80H0Z"/>
        <path fill="#0a5c8f" d="M0 38C90 70 170 75 260 80H0Z"/>
    </svg>
</main>
<script>
    const champ = document.getElementById('password');
    const oeil = document.getElementById('oeil');
    oeil.addEventListener('click', () => {
        const visible = champ.type === 'password';
        champ.type = visible ? 'text' : 'password';
        oeil.firstElementChild.className = visible ? 'bi bi-eye' : 'bi bi-eye-slash';
        oeil.setAttribute('aria-label', visible ? 'Masquer le mot de passe' : 'Afficher le mot de passe');
    });
</script>
</body>
</html>
