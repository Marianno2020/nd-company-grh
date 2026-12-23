@extends('layouts.app')
@section('titre', 'Rapport mensuel des présences')
@section('contenu')
<form class="d-flex flex-wrap gap-2 mb-3">
    <input type="month" name="mois" value="{{ $mois }}" class="form-control w-auto" aria-label="Mois">
    @include('partials.societe')
    <button class="btn btn-outline-primary">Afficher</button>
    <a class="btn btn-success" href="{{ route('presences.exporter', ['mois' => $mois, 'societe' => request('societe')]) }}">Exporter pour Excel (CSV)</a>
</form>
<div class="table-responsive bg-white border rounded">
    <table class="table mb-0">
        <thead><tr><th>Matricule</th><th>Nom</th><th>Présent (j)</th><th>Abs. just.</th><th>Abs. injust.</th><th>Retards</th><th>Min.</th><th>Heures</th><th>H. sup.</th></tr></thead>
        <tbody>
        @foreach ($lignes as $l) <tr>@foreach ($l as $v) <td>{{ $v }}</td> @endforeach</tr> @endforeach
        </tbody>
    </table>
</div>
@endsection
