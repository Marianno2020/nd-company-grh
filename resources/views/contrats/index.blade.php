@extends('layouts.app')
@section('titre', 'Contrats')
@section('contenu')
<form class="d-flex flex-wrap gap-2 mb-3">
    @include('partials.societe')
    <select name="filtre" class="form-select w-auto" aria-label="Filtre">
        <option value="">En cours</option>
        <option value="alerte" @selected(request('filtre') === 'alerte')>Expirés ou à moins de {{ config('contrats.alerte_jours') }} jours</option>
        <option value="archive" @selected(request('filtre') === 'archive')>Archivés</option>
    </select>
    <button class="btn btn-outline-primary">Filtrer</button>
    @can('employes.gerer') <a class="btn btn-primary" href="{{ route('contrats.create') }}">Ajouter un contrat</a> @endcan
</form>
<div class="table-responsive bg-white border rounded"><table class="table align-middle mb-0">
    <thead><tr><th>Employé</th><th>Nature</th><th>Type</th><th>Début</th><th>Fin</th><th>État</th><th>Actions</th></tr></thead>
    <tbody>
    @forelse ($contrats as $c)
        @php $etat = $c->etat(); @endphp
        <tr><td>{{ $c->employe->matricule }} {{ $c->employe->nom }}</td><td>{{ ucfirst($c->nature) }}</td><td>{{ $c->type }}</td>
        <td>{{ $c->date_debut->format('d/m/Y') }}</td><td>{{ $c->date_fin?->format('d/m/Y') ?? '-' }}</td>
        <td><span @class(['badge', 'text-bg-danger' => $etat === 'Expiré', 'text-bg-warning' => $etat === 'Expire bientôt', 'text-bg-success' => $etat === 'En cours', 'text-bg-secondary' => $etat === 'Archivé'])>{{ $etat }}</span></td>
        <td>@can('employes.gerer')
            @if ($c->fichier) <a class="btn btn-sm btn-outline-secondary" href="{{ route('contrats.fichier', $c) }}">Fichier</a> @endif
            <a class="btn btn-sm btn-outline-primary" href="{{ route('contrats.edit', $c) }}">Modifier</a>
            @if (! $c->archive && $c->nature !== 'avenant')
                <a class="btn btn-sm btn-outline-primary" href="{{ route('contrats.create', ['parent' => $c->id]) }}">Renouveler</a>
                <a class="btn btn-sm btn-outline-primary" href="{{ route('contrats.create', ['parent' => $c->id, 'nature' => 'avenant']) }}">Avenant</a>
            @endif
            @if (! $c->archive)
                <form method="POST" action="{{ route('contrats.archiver', $c) }}" class="d-inline" onsubmit="return confirm('Archiver ce contrat ?')">@csrf <button class="btn btn-sm btn-outline-danger">Archiver</button></form>
            @endif
        @endcan</td></tr>
    @empty <tr><td colspan="7">Aucun contrat.</td></tr> @endforelse
    </tbody>
</table></div>
<div class="mt-3">{{ $contrats->links('pagination::bootstrap-5') }}</div>
@endsection
