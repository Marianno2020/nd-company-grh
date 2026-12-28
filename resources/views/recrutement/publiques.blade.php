<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Offres d’emploi | ND COMPANY</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background: #f3f6fa; color: #1b2a3d; }
        .entete { background: linear-gradient(135deg, #06365c, #0a6fb0 60%, #12a3c9); color: #fff; padding: 3rem 0 4.5rem; }
        .recherche { margin-top: -2rem; }
        .offre { border: 0; border-radius: 1rem; box-shadow: 0 6px 20px rgba(6, 54, 92, .09); }
        .societe { background: #e3f0f8; color: #06365c; }
        summary { cursor: pointer; color: #0a6fb0; font-weight: 600; }
    </style>
</head>
<body>
<header class="entete text-center">
    <div class="container">
        <p class="mb-2"><i class="bi bi-building me-2"></i>Groupe ND COMPANY, Madagascar</p>
        <h1 class="fw-bold">Rejoignez nos équipes</h1>
        <p class="mb-0">{{ $offres->count() }} offre(s) ouverte(s) dans nos sociétés</p>
    </div>
</header>
<main class="container pb-5" style="max-width:62rem">
    <div class="recherche card card-body offre mb-4">
        <div class="row g-2">
            <div class="col-md-8"><input id="texte" type="search" class="form-control" placeholder="Rechercher un poste, une compétence..." aria-label="Rechercher"></div>
            <div class="col-md-4"><select id="societe" class="form-select" aria-label="Société"><option value="">Toutes les sociétés</option>
                @foreach ($offres->map(fn ($o) => $o->poste->departement->societe->nom)->unique() as $s) <option>{{ $s }}</option> @endforeach</select></div>
        </div>
    </div>
    <div class="row g-3">
        @foreach ($offres as $o)
            <div class="col-md-6 carte-offre" data-societe="{{ $o->poste->departement->societe->nom }}" data-texte="{{ $o->description }}">
                <article class="card offre h-100"><div class="card-body p-4">
                    <span class="badge societe mb-2">{{ $o->poste->departement->societe->nom }}</span>
                    <h2 class="h5 fw-bold">{{ $o->titre }}</h2>
                    <p class="small text-secondary">
                        <i class="bi bi-briefcase me-1"></i>{{ $o->poste->intitule }}<br>
                        <i class="bi bi-calendar-event me-1"></i>Candidatures jusqu’au {{ $o->date_limite->format('d/m/Y') }}
                    </p>
                    <a class="btn btn-primary btn-sm mb-3" href="{{ route('offres.postuler', $o) }}">Postuler</a>
                    <button type="button" class="btn btn-outline-primary btn-sm mb-3" data-bs-toggle="modal" data-bs-target="#offre-{{ $o->id }}">Voir le détail</button>
                </div></article>
            </div>
        @endforeach
    </div>
    <p id="vide" class="text-center text-secondary mt-4" @if ($offres->isNotEmpty()) hidden @endif>Aucune offre ne correspond pour le moment.</p>
</main>
@foreach ($offres as $o)
    <div class="modal fade" id="offre-{{ $o->id }}" tabindex="-1" aria-labelledby="titre-{{ $o->id }}" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable modal-fullscreen-sm-down">
            <div class="modal-content">
                <div class="modal-header">
                    <div>
                        <span class="badge societe mb-1">{{ $o->poste->departement->societe->nom }}</span>
                        <h2 class="modal-title h5 fw-bold" id="titre-{{ $o->id }}">{{ $o->titre }}</h2>
                        <div class="small text-secondary">{{ $o->poste->intitule }} · jusqu’au {{ $o->date_limite->format('d/m/Y') }}</div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                </div>
                <div class="modal-body" style="white-space: pre-line">{{ $o->description }}</div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Fermer</button>
                    <a class="btn btn-primary" href="{{ route('offres.postuler', $o) }}">Postuler</a>
                </div>
            </div>
        </div>
    </div>
@endforeach
<footer class="text-center text-secondary small pb-4">© {{ date('Y') }} ND COMPANY</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const texte = document.getElementById('texte'), societe = document.getElementById('societe');
    function filtrer() {
        let visibles = 0;
        document.querySelectorAll('.carte-offre').forEach(c => {
            const ok = (c.textContent + ' ' + c.dataset.texte).toLowerCase().includes(texte.value.trim().toLowerCase())
                && (!societe.value || c.dataset.societe === societe.value);
            c.hidden = !ok;
            if (ok) visibles++;
        });
        document.getElementById('vide').hidden = visibles > 0;
    }
    texte.addEventListener('input', filtrer);
    societe.addEventListener('change', filtrer);
</script>
</body>
</html>
