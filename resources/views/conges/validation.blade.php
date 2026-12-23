@extends('layouts.app')
@section('titre', 'Congés à valider')
@section('contenu')
<div class="table-responsive bg-white border rounded"><table class="table align-middle mb-0">
    <thead><tr><th>Employé</th><th>Département</th><th>Période</th><th>Type et motif</th><th>Jours</th><th>Étape</th><th>Décision</th></tr></thead>
    <tbody>
    @forelse ($demandes as $d)
        <tr><td>{{ $d->employe->nom }} {{ $d->employe->prenom }}</td><td>{{ $d->employe->poste->departement->societe->nom }} : {{ $d->employe->poste->departement->nom }}</td>
        <td>{{ $d->date_debut->format('d/m/Y') }} au {{ $d->date_fin->format('d/m/Y') }}</td><td>{{ config("conges.types.{$d->type}") }}<br><small>{{ $d->motif }}</small></td>
        <td>{{ $d->jours }}</td><td>{{ $d::STATUTS[$d->statut] }}</td>
        <td><form method="POST" action="{{ route('conges.decider', $d) }}" class="text-nowrap">@csrf
            <button name="decision" value="valider" class="btn btn-sm btn-success">Valider</button>
            <button name="decision" value="rejeter" class="btn btn-sm btn-outline-danger">Rejeter</button></form></td></tr>
    @empty <tr><td colspan="7">Aucune demande à traiter.</td></tr> @endforelse
    </tbody>
</table></div>
@endsection
