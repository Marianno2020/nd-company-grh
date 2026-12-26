@extends('layouts.app')
@section('titre', 'Évaluations')
@section('contenu')
@if (auth()->user()->canAny(['employes.gerer', 'conges.valider_equipe']) && $employes->isNotEmpty())
<form method="POST" action="{{ route('evaluations.store') }}" class="row g-2 bg-white border rounded p-3 mb-3">
    @csrf
    <div class="col-md-6"><select name="employe_id" class="form-select" aria-label="Employé" required><option value="">Employé</option>
        @foreach ($employes as $e) <option value="{{ $e->id }}" @selected(old('employe_id') == $e->id)>{{ $e->matricule }} {{ $e->nom }}</option> @endforeach</select></div>
    <div class="col-md-6"><input name="periode" class="form-control" placeholder="Période, ex. : 2e semestre 2026" value="{{ old('periode') }}" required></div>
    <div class="col-12"><textarea name="objectifs" class="form-control" placeholder="Objectifs individuels" required>{{ old('objectifs') }}</textarea></div>
    @foreach (config('evaluations.competences') as $k => $libelle)
        <div class="col-6 col-md"><label class="form-label small" for="n_{{ $k }}">{{ $libelle }} (1 à 5)</label><input type="number" min="1" max="5" id="n_{{ $k }}" name="notes[{{ $k }}]" class="form-control" value="{{ old("notes.$k") }}" required></div>
    @endforeach
    <div class="col-12"><textarea name="commentaire" class="form-control" placeholder="Commentaires et observations">{{ old('commentaire') }}</textarea></div>
    <div class="col-12"><button class="btn btn-primary">Enregistrer l’évaluation</button></div>
</form>
@endif
@forelse ($evaluations as $ev)
    <div class="bg-white border rounded p-3 mb-2">
        <strong>{{ $ev->employe->matricule }} {{ $ev->employe->nom }}</strong> · {{ $ev->periode }} · moyenne {{ number_format(collect($ev->notes)->avg(), 1, ',', ' ') }}/5
        <div class="small text-secondary">Par {{ $ev->evaluateur?->name ?? 'compte supprimé' }}, le {{ $ev->created_at->format('d/m/Y') }}</div>
        <div>Objectifs : {{ $ev->objectifs }}</div>
        <div class="small">@foreach (config('evaluations.competences') as $k => $libelle) {{ $libelle }} : {{ $ev->notes[$k] ?? '-' }}/5 @if (! $loop->last) · @endif @endforeach</div>
        @if ($ev->commentaire) <div>Observations : {{ $ev->commentaire }}</div> @endif
    </div>
@empty <p>Aucune évaluation.</p> @endforelse
{{ $evaluations->links('pagination::bootstrap-5') }}
@endsection
