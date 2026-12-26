<!doctype html>
<html lang="fr">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Offres d’emploi | ND COMPANY</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="bg-light"><main class="container py-4" style="max-width:50rem">
    <h1 class="h3">Offres d’emploi du groupe ND COMPANY</h1>
    @forelse ($offres as $o)
        <div class="card card-body mb-3"><h2 class="h5">{{ $o->titre }}</h2>
            <p class="text-secondary mb-2">{{ $o->poste->departement->societe->nom }} · avant le {{ $o->date_limite->format('d/m/Y') }}</p>
            <p class="mb-0" style="white-space: pre-line">{{ $o->description }}</p></div>
    @empty <p>Aucune offre pour le moment.</p> @endforelse
</main></body>
</html>
