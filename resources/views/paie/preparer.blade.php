@extends('layouts.app')
@section('titre', "Paie {$mois} : {$employe->nom}")
@section('contenu')
<form method="POST" action="{{ route('paie.calculer', [$employe, $mois]) }}" class="bg-white border rounded p-3">
    @csrf
    <div class="row">
    @foreach ($primes as $code => [$libelle, $montant])
        <div class="col-md-6"><label class="form-check"><input type="checkbox" class="form-check-input" name="primes[]" value="{{ $code }}" @checked(in_array($code, old('primes', $saisie['primes'] ?? [])))> {{ $libelle }} ({{ number_format($montant, 0, ',', ' ') }} Ar)</label></div>
    @endforeach
    </div>
    <div class="row g-3 mt-1">
    @foreach (['charges' => 'Personnes à charge', 'deplacement' => 'Jours de déplacement', 'mission' => 'Jours de mission', 'avance' => 'Avance (Ar)', 'autre' => 'Autres retenues (Ar)'] as $nom => $libelle)
        <div class="col-md-4"><label class="form-label" for="{{ $nom }}">{{ $libelle }}</label><input type="number" min="0" id="{{ $nom }}" name="{{ $nom }}" class="form-control" value="{{ old($nom, $saisie[$nom] ?? 0) }}"></div>
    @endforeach
    </div>
    <button class="btn btn-primary mt-3">Calculer le bulletin</button>
</form>
@endsection
