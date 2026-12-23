@extends('layouts.app')
@section('titre', 'Départements et organigramme')
@section('contenu')
@can('employes.gerer')
<form method="POST" action="{{ $edition ? route('departements.update', $edition) : route('departements.store') }}" class="row g-2 mb-3">
    @csrf @if ($edition) @method('PUT') @endif
    <div class="col-md">
        <select name="societe_id" class="form-select" aria-label="Société" required>
            <option value="">Société</option>
            @foreach (\App\Models\Societe::orderBy('id')->get() as $s)
                <option value="{{ $s->id }}" @selected(old('societe_id', $edition?->societe_id) == $s->id)>{{ $s->nom }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md"><input name="nom" class="form-control" placeholder="Nom du département" value="{{ old('nom', $edition?->nom) }}" required></div>
    <div class="col-md">
        <select name="responsable_id" class="form-select" aria-label="Responsable">
            <option value="">Sans responsable</option>
            @foreach ($responsables as $u)
                <option value="{{ $u->id }}" @selected(old('responsable_id', $edition?->responsable_id) == $u->id)>{{ $u->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-auto"><button class="btn btn-primary">{{ $edition ? 'Modifier' : 'Ajouter' }}</button></div>
</form>
@endcan
<form class="d-flex flex-wrap gap-2 mb-3">@include('partials.societe')<input name="q" type="search" class="form-control w-auto" placeholder="Rechercher" value="{{ request('q') }}"><button class="btn btn-outline-primary">Filtrer</button></form>
<div class="row g-3">
@forelse ($departements as $d)
    <div class="col-md-6 col-xl-4"><div class="card h-100"><div class="card-body">
        <span class="badge text-bg-primary mb-2">{{ $d->societe->nom }}</span>
        <h2 class="h5">{{ $d->nom }}</h2>
        <p class="text-secondary">Responsable : {{ $d->responsable?->name ?? 'non défini' }}</p>
        <ul>
            @foreach ($d->postes as $p) <li>{{ $p->intitule }}</li> @endforeach
        </ul>
        <a class="btn btn-sm btn-outline-secondary" href="{{ route('postes.index', ['departement' => $d->id]) }}">Consulter</a>
        @can('employes.gerer')
            <a class="btn btn-sm btn-outline-primary" href="{{ route('departements.index', ['edit' => $d->id]) }}">Modifier</a>
            <form method="POST" action="{{ route('departements.destroy', $d) }}" class="d-inline" onsubmit="return confirm('Supprimer ce département ?')">
                @csrf @method('DELETE') <button class="btn btn-sm btn-outline-danger">Supprimer</button>
            </form>
        @endcan
    </div></div></div>
@empty
    <p>Aucun département trouvé.</p>
@endforelse
</div>
@endsection
