@extends('layouts.app')
@section('titre', 'Formations')
@section('contenu')
@can('employes.gerer')
<form method="POST" action="{{ route('formations.store') }}" class="row g-2 mb-3">
    @csrf
    <div class="col-md"><input name="titre" class="form-control" placeholder="Titre de la formation" required></div>
    <div class="col-md"><input name="formateur" class="form-control" placeholder="Formateur ou organisme"></div>
    <div class="col-md-auto"><button class="btn btn-primary">Ajouter</button></div>
</form>
@endcan
@forelse ($formations as $f)
    <div class="bg-white border rounded p-3 mb-3">
        <h2 class="h5">{{ $f->titre }} <small class="text-secondary">{{ $f->formateur }}</small></h2>
        <ul>
            @foreach ($f->sessions as $s)
                <li><a href="{{ route('formations.session', $s) }}">{{ $s->date_debut->format('d/m/Y') }} au {{ $s->date_fin->format('d/m/Y') }}, {{ $s->lieu }}</a> ({{ $s->participations->count() }} inscrit(s))</li>
            @endforeach
        </ul>
        @can('employes.gerer')
        <form method="POST" action="{{ route('formations.planifier', $f) }}" class="row g-2">
            @csrf
            <div class="col-md-3"><input type="date" name="date_debut" class="form-control" aria-label="Début" required></div>
            <div class="col-md-3"><input type="date" name="date_fin" class="form-control" aria-label="Fin" required></div>
            <div class="col-md"><input name="lieu" class="form-control" placeholder="Lieu" required></div>
            <div class="col-md-auto"><button class="btn btn-outline-primary">Planifier une session</button></div>
        </form>
        @endcan
    </div>
@empty <p>Aucune formation.</p> @endforelse
@endsection
