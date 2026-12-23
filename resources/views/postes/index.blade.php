@extends('layouts.app')
@section('titre', 'Postes')
@section('contenu')
@can('employes.gerer')
<form method="POST" action="{{ $edition ? route('postes.update', $edition) : route('postes.store') }}" class="row g-2 mb-3">
    @csrf @if ($edition) @method('PUT') @endif
    <div class="col-md"><input name="intitule" class="form-control" placeholder="Intitulé du poste" value="{{ old('intitule', $edition?->intitule) }}" required></div>
    <div class="col-md">
        <select name="departement_id" class="form-select" aria-label="Département" required>
            <option value="">Choisir un département</option>
            @foreach ($departements as $d)
                <option value="{{ $d->id }}" @selected(old('departement_id', $edition?->departement_id) == $d->id)>{{ $d->societe->nom }} : {{ $d->nom }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-auto"><button class="btn btn-primary">{{ $edition ? 'Modifier' : 'Ajouter' }}</button></div>
</form>
@endcan
<form class="row g-2 mb-3">
    <div class="col-md"><input name="q" type="search" class="form-control" placeholder="Rechercher un poste" value="{{ request('q') }}"></div>
    <div class="col-md">
        <select name="departement" class="form-select" aria-label="Filtrer par département">
            <option value="">Tous les départements</option>
            @foreach ($departements as $d) <option value="{{ $d->id }}" @selected(request('departement') == $d->id)>{{ $d->societe->nom }} : {{ $d->nom }}</option> @endforeach
        </select>
    </div>
    <div class="col-md-auto"><button class="btn btn-outline-primary">Filtrer</button></div>
</form>
<div class="table-responsive bg-white border rounded">
    <table class="table align-middle mb-0">
        <thead><tr><th>Poste</th><th>Département</th><th>Actions</th></tr></thead>
        <tbody>
        @forelse ($postes as $p)
            <tr><td>{{ $p->intitule }}</td><td>{{ $p->departement->societe->nom }} : {{ $p->departement->nom }}</td><td>
                @can('employes.gerer')
                    <a class="btn btn-sm btn-outline-primary" href="{{ route('postes.index', ['edit' => $p->id]) }}">Modifier</a>
                    <form method="POST" action="{{ route('postes.destroy', $p) }}" class="d-inline" onsubmit="return confirm('Supprimer ce poste ?')">
                        @csrf @method('DELETE') <button class="btn btn-sm btn-outline-danger">Supprimer</button>
                    </form>
                @endcan
            </td></tr>
        @empty
            <tr><td colspan="3">Aucun poste trouvé.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-3">{{ $postes->links('pagination::bootstrap-5') }}</div>
@endsection
