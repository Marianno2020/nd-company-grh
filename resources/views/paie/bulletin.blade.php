@extends('layouts.app')
@section('titre', 'Bulletin de paie '.$bulletin->mois)
@section('contenu')
<style>@media print { .menu, header, .d-print-none { display: none !important; } }</style>
<p><strong>{{ $bulletin->employe->poste->departement->societe->nom }}</strong><br>{{ $bulletin->employe->matricule }} : {{ $bulletin->employe->nom }} {{ $bulletin->employe->prenom }}</p>
<table class="table table-bordered bg-white" style="max-width:36rem">
    @foreach (['base' => 'Salaire ou indemnité de base', 'primes' => 'Primes', 'heures_sup' => 'Heures supplémentaires', 'retard' => 'Retenue retard', 'absence' => 'Retenue absence', 'brut' => 'Salaire brut', 'cnaps' => 'CNaPS', 'sante' => 'Santé', 'irsa' => 'IRSA', 'avances' => 'Avances', 'net' => 'Net à payer', 'patronal' => 'Charges patronales (information)'] as $k => $libelle)
        <tr @class(['fw-bold' => in_array($k, ['brut', 'net'])])><td>{{ $libelle }}</td><td class="text-end">{{ number_format($bulletin->details[$k], 0, ',', ' ') }} Ar</td></tr>
    @endforeach
</table>
<button class="btn btn-outline-primary d-print-none" onclick="window.print()">Imprimer / PDF</button>
@endsection
