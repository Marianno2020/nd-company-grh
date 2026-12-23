@extends('layouts.app')
@section('titre', $employe->nom.' '.$employe->prenom)
@section('contenu')
<div class="bg-white border rounded p-3 mb-3">
    @if ($employe->photo) <img src="{{ route('employes.photo', $employe) }}" alt="Photo" class="rounded mb-3" style="max-width:9rem"> @endif
    <dl class="row mb-0">
        @php
            $fiche = [
                'Matricule' => $employe->matricule,
                'Naissance' => $employe->date_naissance->format('d/m/Y').' à '.$employe->lieu_naissance,
                'Adresse' => $employe->adresse,
                'Téléphone' => $employe->telephone,
                'E-mail' => $employe->email,
                'Contact d’urgence' => $employe->contact_urgence,
                'Société' => $employe->poste->departement->societe->nom,
                'Département' => $employe->poste->departement->nom,
                'Poste' => $employe->poste->intitule,
                'Embauche' => $employe->date_embauche->format('d/m/Y'),
                'Contrat' => $employe->type_contrat,
                'Statut' => ucfirst($employe->statut),
            ];
            if (auth()->user()->can('paie.voir') || auth()->user()->can('employes.gerer')) {
                $fiche['Salaire de base'] = number_format($employe->salaire_base, 0, ',', ' ').' Ar';
            }
        @endphp
        @foreach ($fiche as $libelle => $valeur) <dt class="col-sm-3">{{ $libelle }}</dt><dd class="col-sm-9">{{ $valeur ?: '-' }}</dd> @endforeach
    </dl>
</div>
@can('utilisateurs.gerer')
<form method="POST" action="{{ route('employes.compte', $employe) }}" class="mb-3">@csrf <button class="btn btn-outline-primary">Créer le compte de connexion</button></form>
@endcan
@can('employes.gerer')
<div class="bg-white border rounded p-3">
    <h2 class="h5">Documents administratifs</h2>
    <ul>
        @forelse ($employe->documents as $doc) <li><a href="{{ route('documents.telecharger', $doc) }}">{{ $doc->nom }}</a></li>
        @empty <li>Aucun document.</li> @endforelse
    </ul>
    <form method="POST" enctype="multipart/form-data" action="{{ route('employes.documents', $employe) }}" class="row g-2">
        @csrf
        <div class="col-md"><input name="nom" class="form-control" placeholder="Nom du document" required></div>
        <div class="col-md"><input name="fichier" type="file" class="form-control" required></div>
        <div class="col-md-auto"><button class="btn btn-primary">Ajouter</button></div>
    </form>
</div>
@endcan
@endsection
