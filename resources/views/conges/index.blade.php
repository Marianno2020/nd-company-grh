@extends('layouts.app')
@section('titre', 'Mes congés')
@section('contenu')
@if (! $employe)
    <div class="alert alert-warning">Aucune fiche employé n’a le même matricule que votre compte.</div>
@else
<div class="row g-3 mb-3">
    @foreach (['Solde disponible' => 'disponible', 'Congés pris' => 'pris', 'En attente' => 'attente'] as $libelle => $cle)
        <div class="col-sm-4"><div class="card card-body"><span>{{ $libelle }}</span><strong class="fs-4">{{ $solde[$cle] }} jours</strong></div></div>
    @endforeach
</div>
<form method="POST" action="{{ route('conges.store') }}" class="row g-3 bg-white border rounded p-3 mb-3">
    @csrf
    <div class="col-md-4"><label class="form-label" for="type">Type</label>
        <select id="type" name="type" class="form-select">@foreach (config('conges.types') as $k => $v) <option value="{{ $k }}" @selected(old('type') === $k)>{{ $v }}</option> @endforeach</select></div>
    <div class="col-md-4"><label class="form-label" for="date_debut">Date de début</label><input type="date" id="date_debut" name="date_debut" value="{{ old('date_debut') }}" class="form-control" required></div>
    <div class="col-md-4"><label class="form-label" for="date_fin">Date de fin</label><input type="date" id="date_fin" name="date_fin" value="{{ old('date_fin') }}" class="form-control" required></div>
    <div class="col-12"><label class="form-label" for="motif">Motif</label><input id="motif" name="motif" value="{{ old('motif') }}" class="form-control"></div>
    <div class="col-12"><button class="btn btn-primary">Envoyer la demande</button></div>
</form>
<div class="table-responsive bg-white border rounded"><table class="table align-middle mb-0">
    <thead><tr><th>Période</th><th>Type</th><th>Jours</th><th>Statut</th><th></th></tr></thead>
    <tbody>
    @forelse ($demandes as $d)
        <tr><td>{{ $d->date_debut->format('d/m/Y') }} au {{ $d->date_fin->format('d/m/Y') }}</td><td>{{ config("conges.types.{$d->type}") }}</td><td>{{ $d->jours }}</td><td>{{ $d::STATUTS[$d->statut] }}</td>
        <td>@if (in_array($d->statut, ['attente_chef', 'attente_rh']))
            <form method="POST" action="{{ route('conges.annuler', $d) }}">@csrf <button class="btn btn-sm btn-outline-danger">Annuler</button></form>
        @endif</td></tr>
    @empty <tr><td colspan="5">Aucune demande.</td></tr> @endforelse
    </tbody>
</table></div>
@endif
@endsection
