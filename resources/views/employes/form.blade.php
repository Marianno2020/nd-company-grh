@extends('layouts.app')
@section('titre', $employe->exists ? 'Modifier un employé' : 'Nouvel employé')
@section('contenu')
<form method="POST" enctype="multipart/form-data" class="row g-3 bg-white border rounded p-3"
      action="{{ $employe->exists ? route('employes.update', $employe) : route('employes.store') }}">
    @csrf @if ($employe->exists) @method('PUT') @endif
    <input type="hidden" name="candidat_id" value="{{ old('candidat_id', request('candidat')) }}">
    @foreach ([
        ['matricule', 'Matricule *', 'text'], ['nom', 'Nom *', 'text'], ['prenom', 'Prénom', 'text'],
        ['date_naissance', 'Date de naissance *', 'date'], ['lieu_naissance', 'Lieu de naissance *', 'text'], ['adresse', 'Adresse *', 'text'],
        ['telephone', 'Téléphone', 'tel'], ['email', 'E-mail', 'email'], ['contact_urgence', 'Contact d’urgence *', 'text'],
        ['date_embauche', 'Date d’embauche *', 'date'], ['salaire_base', 'Salaire de base (Ar) *', 'number'],
    ] as [$nom, $libelle, $type])
        @php $valeur = $type === 'date' ? $employe->$nom?->format('Y-m-d') : $employe->$nom; @endphp
        <div class="col-md-4">
            <label class="form-label" for="{{ $nom }}">{{ $libelle }}</label>
            <input id="{{ $nom }}" name="{{ $nom }}" type="{{ $type }}" class="form-control @error($nom) is-invalid @enderror" value="{{ old($nom, $valeur) }}">
        </div>
    @endforeach
    <div class="col-md-4">
        <label class="form-label" for="poste_id">Poste *</label>
        <select id="poste_id" name="poste_id" class="form-select">
            <option value="">Choisir</option>
            @foreach ($postes as $p) <option value="{{ $p->id }}" @selected(old('poste_id', $employe->poste_id) == $p->id)>{{ $p->departement->societe->nom }} / {{ $p->departement->nom }} : {{ $p->intitule }}</option> @endforeach
        </select>
    </div>
    @foreach (['type_contrat' => ['Type de contrat *', ['CDI', 'CDD', 'Essai', 'Stage']], 'statut' => ['Statut *', ['actif', 'suspendu', 'archive']]] as $nom => [$libelle, $choix])
        <div class="col-md-4">
            <label class="form-label" for="{{ $nom }}">{{ $libelle }}</label>
            <select id="{{ $nom }}" name="{{ $nom }}" class="form-select">
                @foreach ($choix as $c) <option value="{{ $c }}" @selected(old($nom, $employe->$nom) === $c)>{{ ucfirst($c) }}</option> @endforeach
            </select>
        </div>
    @endforeach
    @foreach (['categorie' => ['Catégorie *', ['salarie' => 'Salarié', 'stagiaire' => 'Stagiaire', 'apprenti' => 'Apprenti']], 'type_stage' => ['Type de stage (stagiaire)', ['' => 'Aucun', 'academique' => 'Académique', 'professionnel' => 'Professionnel', 'pre_embauche' => 'Pré-embauche']]] as $nom => [$libelle, $choix])
        <div class="col-md-4">
            <label class="form-label" for="{{ $nom }}">{{ $libelle }}</label>
            <select id="{{ $nom }}" name="{{ $nom }}" class="form-select">
                @foreach ($choix as $v => $l) <option value="{{ $v }}" @selected(old($nom, $employe->$nom) === $v)>{{ $l }}</option> @endforeach
            </select>
        </div>
    @endforeach
    <div class="col-md-4">
        <label class="form-label" for="photo">Photo d’identité (2 Mo max)</label>
        <input id="photo" name="photo" type="file" accept="image/*" class="form-control">
    </div>
    <div class="col-12">
        <button class="btn btn-primary">Enregistrer</button>
        <a class="btn btn-light" href="{{ route('employes.index') }}">Annuler</a>
    </div>
</form>
@endsection
