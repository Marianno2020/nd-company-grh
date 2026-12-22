<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Utilisateurs | ND COMPANY GRH</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<main class="container py-4">
    <a href="{{ route('dashboard') }}">Retour au tableau de bord</a>
    <h1 class="h3 my-3">Utilisateurs et rôles</h1>

    @if (session('succes'))
        <div class="alert alert-success">{{ session('succes') }}</div>
    @endif

    <div class="table-responsive bg-white border rounded">
        <table class="table align-middle mb-0">
            <thead><tr><th>Matricule</th><th>Nom</th><th>Rôle et statut</th></tr></thead>
            <tbody>
            @foreach ($utilisateurs as $u)
                <tr>
                    <td>{{ $u->matricule }}</td>
                    <td>{{ $u->name }}</td>
                    <td>
                        @if ($u->is(auth()->user()))
                            Votre compte
                        @else
                            <form method="POST" action="{{ route('utilisateurs.update', $u) }}" class="d-flex gap-2">
                                @csrf @method('PUT')
                                <select name="role_id" class="form-select" aria-label="Rôle">
                                    @foreach ($roles as $r)
                                        <option value="{{ $r->id }}" @selected($u->role_id == $r->id)>{{ $r->libelle }}</option>
                                    @endforeach
                                </select>
                                <select name="actif" class="form-select" aria-label="Statut">
                                    <option value="1" @selected($u->actif)>Actif</option>
                                    <option value="0" @selected(! $u->actif)>Désactivé</option>
                                </select>
                                <button class="btn btn-primary">Enregistrer</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $utilisateurs->links('pagination::bootstrap-5') }}</div>
</main>
</body>
</html>
