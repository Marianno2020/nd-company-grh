<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Postuler : {{ $offre->titre }} | ND COMPANY</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f3f6fa; color: #1b2a3d; }
        .entete { background: linear-gradient(135deg, #06365c, #0a6fb0 60%, #12a3c9); color: #fff; padding: 2rem 1rem 3.5rem; }
        .carte { max-width: 36rem; margin: -2rem auto 2rem; border: 0; border-radius: 1rem; box-shadow: 0 6px 20px rgba(6, 54, 92, .12); }
    </style>
</head>
<body>
<header class="entete text-center">
    <p class="mb-1">{{ $offre->poste->departement->societe->nom }}</p>
    <h1 class="h3 fw-bold mb-0">{{ $offre->titre }}</h1>
</header>
<main class="px-3">
    <div class="card carte"><div class="card-body p-4">
        @if (session('succes'))
            <div class="alert alert-success" role="status">{{ session('succes') }}</div>
            <a href="{{ route('offres.publiques') }}">Voir les autres offres</a>
        @else
            @if ($errors->any())
                <div class="alert alert-danger" role="alert">@foreach ($errors->all() as $erreur) <div>{{ $erreur }}</div> @endforeach</div>
            @endif
            <form method="POST" enctype="multipart/form-data" action="{{ route('offres.postuler.envoyer', $offre) }}" class="row g-3">
                @csrf
                {{-- Piège anti-robot : doit rester vide --}}
                <div class="d-none" aria-hidden="true"><input name="site_web" tabindex="-1" autocomplete="off"></div>
                <div class="col-sm-6"><label class="form-label" for="nom">Nom *</label><input id="nom" name="nom" class="form-control" value="{{ old('nom') }}" required></div>
                <div class="col-sm-6"><label class="form-label" for="prenom">Prénom</label><input id="prenom" name="prenom" class="form-control" value="{{ old('prenom') }}"></div>
                <div class="col-sm-6"><label class="form-label" for="telephone">Téléphone *</label><input id="telephone" name="telephone" type="tel" class="form-control" value="{{ old('telephone') }}" required></div>
                <div class="col-sm-6"><label class="form-label" for="email">E-mail</label><input id="email" name="email" type="email" class="form-control" value="{{ old('email') }}"></div>
                <div class="col-12"><label class="form-label" for="cv">CV * (PDF ou Word, 2 Mo maximum)</label><input id="cv" name="cv" type="file" accept=".pdf,.doc,.docx" class="form-control" required></div>
                <div class="col-12 form-check ms-2"><input class="form-check-input" type="checkbox" id="accord" name="accord" value="1" required>
                    <label class="form-check-label" for="accord">J’accepte que ND COMPANY utilise mes informations pour étudier ma candidature.</label></div>
                <div class="col-12 d-flex gap-2"><button class="btn btn-primary">Envoyer ma candidature</button><a class="btn btn-light" href="{{ route('offres.publiques') }}">Retour</a></div>
            </form>
        @endif
    </div></div>
</main>
</body>
</html>
