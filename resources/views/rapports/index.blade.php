@extends('layouts.app')
@section('titre', $types[$type])
@section('contenu')
<form class="d-flex flex-wrap gap-2 mb-3 d-print-none">
    <select name="type" class="form-select w-auto" aria-label="Rapport" onchange="this.form.submit()">
        @foreach ($types as $k => $v)
            @if ($k !== 'remunerations' || auth()->user()->can('paie.voir')) <option value="{{ $k }}" @selected($type === $k)>{{ $v }}</option> @endif
        @endforeach
    </select>
    @include('partials.societe')
    @if (in_array($type, ['absences', 'conges', 'embauches', 'departs', 'formations']))
        <input type="date" name="du" value="{{ $du }}" class="form-control w-auto" aria-label="Du">
        <input type="date" name="au" value="{{ $au }}" class="form-control w-auto" aria-label="Au">
    @elseif (in_array($type, ['presences', 'remunerations']))
        <input type="month" name="mois" value="{{ $mois }}" class="form-control w-auto" aria-label="Mois">
    @endif
    <button class="btn btn-outline-primary">Afficher</button>
    <button class="btn btn-success" name="export" value="excel">Excel (CSV)</button>
    <button type="button" class="btn btn-danger" onclick="window.print()">PDF / Imprimer</button>
</form>
<p>Généré le {{ now('Indian/Antananarivo')->format('d/m/Y à H:i') }} : {{ count($lignes) }} ligne(s)</p>
<div class="table-responsive bg-white border rounded"><table class="table table-sm mb-0">
    <thead><tr>@foreach ($entetes as $t) <th>{{ $t }}</th> @endforeach</tr></thead>
    <tbody>
    @forelse ($lignes as $ligne) <tr>@foreach ($ligne as $v) <td>{{ $v }}</td> @endforeach</tr>
    @empty <tr><td colspan="{{ count($entetes) }}">Aucune donnée.</td></tr> @endforelse
    </tbody>
</table></div>
@endsection
