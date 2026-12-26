@extends('layouts.app')
@section('titre', $offre->titre)
@section('contenu')
<p style="white-space: pre-line">{{ $offre->description }}</p>
@can('employes.gerer')
<form method="POST" enctype="multipart/form-data" action="{{ route('candidats.store', $offre) }}" class="row g-2 bg-white border rounded p-3 mb-3">
    @csrf
    <div class="col-md-3"><input name="nom" class="form-control" placeholder="Nom" required></div>
    <div class="col-md-3"><input name="prenom" class="form-control" placeholder="Prénom"></div>
    <div class="col-md-3"><input name="telephone" class="form-control" placeholder="Téléphone" required></div>
    <div class="col-md-3"><input name="email" type="email" class="form-control" placeholder="E-mail"></div>
    <div class="col-md-9"><input name="cv" type="file" class="form-control" aria-label="CV (PDF ou Word, 2 Mo max)"></div>
    <div class="col-md-3"><button class="btn btn-primary w-100">Ajouter le candidat</button></div>
</form>
@foreach ($offre->candidats as $c)
    <div class="bg-white border rounded p-3 mb-2">
        <strong>{{ $c->nom }} {{ $c->prenom }}</strong> · {{ $c->telephone }} · <span class="badge text-bg-secondary">{{ $c::STATUTS[$c->statut] }}</span>
        @if ($c->cv) <a href="{{ route('candidats.cv', $c) }}" class="ms-2">CV</a> @endif
        @if ($c->statut !== 'embauche')
        <form method="POST" action="{{ route('candidats.evaluer', $c) }}" class="row g-2 mt-1">
            @csrf @method('PUT')
            <div class="col-md-3"><select name="statut" class="form-select" aria-label="Décision">@foreach ($c::STATUTS as $k => $v) @if ($k !== 'embauche') <option value="{{ $k }}" @selected($c->statut === $k)>{{ $v }}</option> @endif @endforeach</select></div>
            <div class="col-md-3"><input type="datetime-local" name="entretien_le" class="form-control" aria-label="Date de l’entretien" value="{{ $c->entretien_le?->format('Y-m-d\TH:i') }}"></div>
            <div class="col-md-2"><input type="number" name="note" min="0" max="20" class="form-control" placeholder="Note /20" value="{{ $c->note }}"></div>
            <div class="col-md-4"><input name="commentaire" class="form-control" placeholder="Observations" value="{{ $c->commentaire }}"></div>
            <div class="col-12"><button class="btn btn-sm btn-outline-primary">Enregistrer</button>
                @if ($c->statut === 'retenu') <a class="btn btn-sm btn-success" href="{{ route('employes.create', ['candidat' => $c->id]) }}">Créer la fiche employé</a> @endif</div>
        </form>
        @endif
    </div>
@endforeach
@endcan
@endsection
