@extends('layouts.app')
@section('titre', 'Recrutement')
@section('contenu')
<p><a href="{{ route('offres.publiques') }}" target="_blank">Voir la page publique des offres</a></p>
@can('employes.gerer')
<form method="POST" action="{{ route('offres.store') }}" class="row g-2 bg-white border rounded p-3 mb-3">
    @csrf
    <div class="col-md-4"><input name="titre" class="form-control" placeholder="Titre de l’offre" value="{{ old('titre') }}" required></div>
    <div class="col-md-5"><select name="poste_id" class="form-select" aria-label="Poste" required><option value="">Poste</option>
        @foreach ($postes as $p) <option value="{{ $p->id }}" @selected(old('poste_id') == $p->id)>{{ $p->departement->societe->nom }} : {{ $p->intitule }}</option> @endforeach</select></div>
    <div class="col-md-3"><input type="date" name="date_limite" class="form-control" aria-label="Date limite" value="{{ old('date_limite') }}" required></div>
    <div class="col-12"><textarea name="description" class="form-control" rows="3" placeholder="Missions et profil recherché" required>{{ old('description') }}</textarea></div>
    <div class="col-12"><button class="btn btn-primary">Créer l’offre</button></div>
</form>
@endcan
<div class="table-responsive bg-white border rounded"><table class="table align-middle mb-0">
    <thead><tr><th>Offre</th><th>Société</th><th>Date limite</th><th>Candidats</th><th>Actions</th></tr></thead>
    <tbody>
    @forelse ($offres as $o)
        <tr><td>{{ $o->titre }}</td><td>{{ $o->poste->departement->societe->nom }}</td><td>{{ $o->date_limite->format('d/m/Y') }}</td><td>{{ $o->candidats_count }}</td>
        <td class="text-nowrap"><a class="btn btn-sm btn-outline-secondary" href="{{ route('offres.show', $o) }}">Consulter</a>
            @can('employes.gerer')<form method="POST" action="{{ route('offres.publier', $o) }}" class="d-inline">@csrf <button class="btn btn-sm btn-outline-primary">{{ $o->publiee ? 'Retirer' : 'Publier' }}</button></form>@endcan</td></tr>
    @empty <tr><td colspan="5">Aucune offre.</td></tr> @endforelse
    </tbody>
</table></div>
@endsection
