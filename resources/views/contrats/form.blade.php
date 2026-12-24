@extends('layouts.app')
@section('titre', ($contrat->exists ? 'Modifier : ' : 'Nouveau : ').$nature)
@section('contenu')
<form method="POST" enctype="multipart/form-data" class="row g-3 bg-white border rounded p-3"
      action="{{ $contrat->exists ? route('contrats.update', $contrat) : route('contrats.store') }}">
    @csrf
    @if ($contrat->exists) @method('PUT') @else
        <input type="hidden" name="nature" value="{{ $nature }}"><input type="hidden" name="parent_id" value="{{ $parent?->id }}">
        @if ($parent)
            <p class="mb-0">Contrat d’origine : {{ $parent->employe->nom }}, {{ $parent->type }} du {{ $parent->date_debut->format('d/m/Y') }}</p>
        @else
            <div class="col-md-6"><label class="form-label" for="employe_id">Employé *</label>
                <select id="employe_id" name="employe_id" class="form-select" required><option value="">Choisir</option>
                    @foreach ($employes as $e) <option value="{{ $e->id }}" @selected(old('employe_id') == $e->id)>{{ $e->matricule }} {{ $e->nom }}</option> @endforeach
                </select></div>
        @endif
    @endif
    <div class="col-md-6"><label class="form-label" for="type">Type *</label>
        <select id="type" name="type" class="form-select">@foreach (['CDI', 'CDD', 'Essai', 'Stage'] as $t) <option @selected(old('type', $contrat->type) === $t)>{{ $t }}</option> @endforeach</select></div>
    <div class="col-md-6"><label class="form-label" for="date_debut">Date de début *</label><input type="date" id="date_debut" name="date_debut" class="form-control" value="{{ old('date_debut', $contrat->date_debut?->format('Y-m-d')) }}" required></div>
    <div class="col-md-6"><label class="form-label" for="date_fin">Date de fin (sauf CDI)</label><input type="date" id="date_fin" name="date_fin" class="form-control" value="{{ old('date_fin', $contrat->date_fin?->format('Y-m-d')) }}"></div>
    <div class="col-12"><label class="form-label" for="observation">Observation</label><input id="observation" name="observation" class="form-control" value="{{ old('observation', $contrat->observation) }}"></div>
    <div class="col-12"><label class="form-label" for="fichier">Fichier du contrat (2 Mo max)</label><input type="file" id="fichier" name="fichier" class="form-control"></div>
    <div class="col-12"><button class="btn btn-primary">Enregistrer</button> <a class="btn btn-light" href="{{ route('contrats.index') }}">Annuler</a></div>
</form>
@endsection
