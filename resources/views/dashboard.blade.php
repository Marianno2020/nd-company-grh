<!doctype html>
<html lang="fr">
<head><meta charset="utf-8"><title>Tableau de bord</title></head>
<body>
    <p>Connecté en tant que {{ auth()->user()->name }}.</p>
    @can('utilisateurs.gerer')
        <p><a href="{{ route('utilisateurs.index') }}">Gérer les utilisateurs</a></p>
    @endcan
    <form method="POST" action="{{ route('logout') }}">@csrf<button>Se déconnecter</button></form>
</body>
</html>
