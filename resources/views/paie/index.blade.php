@extends('layouts.app')
@section('titre', 'Paie')
@section('contenu')
<form class="d-flex flex-wrap gap-2 mb-3">
    <input type="month" name="mois" value="{{ $mois }}" class="form-control w-auto" aria-label="Mois">
    @include('partials.societe')
    <button class="btn btn-outline-primary">Afficher</button>
</form>
<div class="alert alert-warning">Saisissez toutes les présences avant de calculer : un jour sans pointage est retenu comme absence.</div>
<form method="POST" action="{{ route('paie.generer') }}">
    @csrf <input type="hidden" name="mois" value="{{ $mois }}">
    <div class="table-responsive bg-white border rounded"><table class="table align-middle mb-0 text-nowrap">
        <thead><tr><th>Employé</th><th>Catégorie</th><th>Primes (Ar)</th><th>Avances (Ar)</th><th>Brut</th><th>Net</th><th></th></tr></thead>
        <tbody>
        @foreach ($employes as $e)
            @php $b = $bulletins->get($e->id); @endphp
            <tr><td>{{ $e->matricule }} {{ $e->nom }}</td><td>{{ ucfirst($e->categorie) }}</td>
            @foreach (['primes', 'avances'] as $c)
                <td><input type="number" min="0" class="form-control form-control-sm" name="lignes[{{ $e->id }}][{{ $c }}]" value="{{ $b->details[$c] ?? 0 }}" aria-label="{{ $c }} {{ $e->nom }}"></td>
            @endforeach
            <td>{{ $b ? number_format($b->details['brut'], 0, ',', ' ') : '-' }}</td>
            <td>{{ $b ? number_format($b->details['net'], 0, ',', ' ') : '-' }}</td>
            <td>@if ($b) <a href="{{ route('paie.bulletin', $b) }}">Bulletin</a> @endif</td></tr>
        @endforeach
        </tbody>
    </table></div>
    @can('paie.gerer') <button class="btn btn-primary mt-3">Calculer les bulletins</button> @endcan
</form>
@endsection
