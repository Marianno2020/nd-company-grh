@extends('layouts.app')
@section('titre', $session->formation->titre)
@section('contenu')
<p>{{ $session->date_debut->format('d/m/Y') }} au {{ $session->date_fin->format('d/m/Y') }}, {{ $session->lieu }}</p>
@can('employes.gerer')
<form method="POST" action="{{ route('formations.inscrire', $session) }}" class="d-flex gap-2 mb-3">
    @csrf
    <select name="employe_id" class="form-select w-auto" aria-label="Employé" required><option value="">Choisir un employé</option>
        @foreach ($employes as $e) <option value="{{ $e->id }}">{{ $e->matricule }} {{ $e->nom }}</option> @endforeach</select>
    <button class="btn btn-primary">Inscrire</button>
</form>
@endcan
@forelse ($session->participations as $p)
    <div class="bg-white border rounded p-3 mb-2">
        <strong>{{ $p->employe->matricule }} {{ $p->employe->nom }}</strong>
        @can('employes.gerer')
        <form method="POST" action="{{ route('participations.suivre', $p) }}" class="row g-2 align-items-center mt-1">
            @csrf @method('PUT')
            <div class="col-md-2"><label class="form-check-label"><input type="checkbox" class="form-check-input me-1" name="present" value="1" @checked($p->present)>Présent</label></div>
            <div class="col-md-2"><input type="number" min="0" max="20" name="note" class="form-control" placeholder="Note /20" value="{{ $p->note }}"></div>
            <div class="col-md"><input name="certificat" class="form-control" placeholder="N° ou intitulé du certificat" value="{{ $p->certificat }}"></div>
            <div class="col-md-auto"><button class="btn btn-outline-primary">Enregistrer</button></div>
        </form>
        <form method="POST" action="{{ route('participations.desinscrire', $p) }}" class="mt-2" onsubmit="return confirm('Annuler cette inscription ?')">
            @csrf @method('DELETE') <button class="btn btn-sm btn-outline-danger">Désinscrire</button></form>
        @endcan
    </div>
@empty <p>Aucun inscrit.</p> @endforelse
@endsection
