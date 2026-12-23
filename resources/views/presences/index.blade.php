@extends('layouts.app')
@section('titre', 'Présences et absences')
@section('contenu')
<form class="d-flex flex-wrap gap-2 mb-3">
    <input type="date" name="date" value="{{ $date }}" class="form-control w-auto" aria-label="Date">
    @include('partials.societe')
    <button class="btn btn-outline-primary">Afficher</button>
    <a class="btn btn-outline-secondary" href="{{ route('presences.rapport') }}">Rapport mensuel</a>
</form>
<form method="POST" action="{{ route('presences.store') }}">
    @csrf <input type="hidden" name="date" value="{{ $date }}">
    <div class="table-responsive bg-white border rounded">
        <table class="table table-sm align-middle mb-0 text-nowrap">
            <thead><tr><th>Employé</th><th>Arrivée matin</th><th>Départ matin</th><th>Arrivée a.-m.</th><th>Départ a.-m.</th><th>Justifiée</th><th>Motif</th><th>Heures</th><th>Retard</th><th>Statut</th></tr></thead>
            <tbody>
            @foreach ($employes as $e)
                @php $p = $presences->get($e->id); $r = $calcul->jour($date, $p?->toArray() ?? []); @endphp
                <tr>
                    <td>{{ $e->matricule }}<br>{{ $e->nom }}</td>
                    @foreach (\App\Models\Presence::HEURES as $c)
                        <td><input type="time" class="form-control form-control-sm" name="lignes[{{ $e->id }}][{{ $c }}]" value="{{ old("lignes.{$e->id}.{$c}", substr($p?->$c ?? '', 0, 5)) }}" aria-label="{{ str_replace('_', ' ', $c) }} {{ $e->nom }}"></td>
                    @endforeach
                    <td class="text-center"><input type="checkbox" class="form-check-input" name="lignes[{{ $e->id }}][justifie]" value="1" @checked($p?->justifie) aria-label="Absence justifiée"></td>
                    <td><input class="form-control form-control-sm" name="lignes[{{ $e->id }}][motif]" value="{{ $p?->motif }}" aria-label="Motif"></td>
                    <td>{{ $calcul::format($r['travail']) }}</td>
                    <td>{{ $r['retard'] }} min</td>
                    <td>{{ $r['statut'] }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    @can('employes.gerer') <button class="btn btn-primary mt-3">Enregistrer</button> @endcan
</form>
@endsection
