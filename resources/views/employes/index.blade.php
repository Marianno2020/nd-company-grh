@extends('layouts.app')
@section('titre', 'Employés')
@section('contenu')
<form class="row g-2 mb-3">
    <div class="col-md"><input name="q" type="search" class="form-control" placeholder="Matricule, nom ou prénom" value="{{ request('q') }}"></div>
    <div class="col-md-auto">@include('partials.societe')</div>
    <div class="col-md-3">
        <select name="statut" class="form-select" aria-label="Statut">
            <option value="">Non archivés</option>
            @foreach (['actif', 'suspendu', 'archive'] as $s) <option value="{{ $s }}" @selected(request('statut') === $s)>{{ ucfirst($s) }}</option> @endforeach
        </select>
    </div>
    <div class="col-md-auto">
        <button class="btn btn-outline-primary">Rechercher</button>
        @can('employes.gerer') <a class="btn btn-primary" href="{{ route('employes.create') }}">Ajouter un employé</a> @endcan
    </div>
</form>
<div class="table-responsive bg-white border rounded">
    <table class="table align-middle mb-0">
        <thead><tr><th>Matricule</th><th>Nom et prénom</th><th>Société</th><th>Département</th><th>Poste</th><th>Contrat</th><th>Statut</th><th>Actions</th></tr></thead>
        <tbody>
        @forelse ($employes as $e)
            <tr>
                <td>{{ $e->matricule }}</td><td>{{ $e->nom }} {{ $e->prenom }}</td>
                <td>{{ $e->poste->departement->societe->nom }}</td><td>{{ $e->poste->departement->nom }}</td><td>{{ $e->poste->intitule }}</td>
                <td>{{ $e->type_contrat }}</td><td>{{ ucfirst($e->statut) }}</td>
                <td class="text-nowrap">
                    <a class="btn btn-sm btn-outline-secondary" href="{{ route('employes.show', $e) }}">Consulter</a>
                    @can('employes.gerer') <a class="btn btn-sm btn-outline-primary" href="{{ route('employes.edit', $e) }}">Modifier</a> @endcan
                </td>
            </tr>
        @empty
            <tr><td colspan="8">Aucun employé trouvé.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-3">{{ $employes->links('pagination::bootstrap-5') }}</div>
@endsection
