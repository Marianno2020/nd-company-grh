@extends('layouts.app')
@section('titre', 'Sanctions et avertissements')
@section('contenu')
<form method="POST" enctype="multipart/form-data" action="{{ route('sanctions.store') }}" class="row g-2 bg-white border rounded p-3 mb-3">
    @csrf
    <div class="col-md-4"><select name="employe_id" class="form-select" aria-label="Employé" required><option value="">Employé</option>
        @foreach ($employes as $e) <option value="{{ $e->id }}">{{ $e->matricule }} {{ $e->nom }}</option> @endforeach</select></div>
    <div class="col-md-4"><select name="type" class="form-select" aria-label="Type">@foreach (config('evaluations.sanctions') as $k => $v) <option value="{{ $k }}">{{ $v }}</option> @endforeach</select></div>
    <div class="col-md-4"><input type="date" name="date_fait" class="form-control" aria-label="Date des faits" required></div>
    <div class="col-12"><textarea name="motif" class="form-control" placeholder="Faits et motif" required>{{ old('motif') }}</textarea></div>
    <div class="col-md-9"><input type="file" name="justificatif" class="form-control" aria-label="Justificatif (2 Mo max)"></div>
    <div class="col-md-3"><button class="btn btn-primary w-100">Enregistrer</button></div>
</form>
<form class="d-flex gap-2 mb-3"><select name="employe" class="form-select w-auto" aria-label="Filtrer"><option value="">Tous les employés</option>
    @foreach ($employes as $e) <option value="{{ $e->id }}" @selected(request('employe') == $e->id)>{{ $e->matricule }} {{ $e->nom }}</option> @endforeach</select>
    <button class="btn btn-outline-primary">Filtrer</button></form>
<div class="table-responsive bg-white border rounded"><table class="table mb-0">
    <thead><tr><th>Date</th><th>Employé</th><th>Type</th><th>Motif</th><th>Justificatif</th></tr></thead>
    <tbody>
    @forelse ($sanctions as $s)
        <tr><td>{{ $s->date_fait->format('d/m/Y') }}</td><td>{{ $s->employe->matricule }} {{ $s->employe->nom }}</td><td>{{ config("evaluations.sanctions.{$s->type}") }}</td><td>{{ $s->motif }}</td>
        <td>@if ($s->justificatif) <a href="{{ route('sanctions.justificatif', $s) }}">Télécharger</a> @else - @endif</td></tr>
    @empty <tr><td colspan="5">Aucun enregistrement.</td></tr> @endforelse
    </tbody>
</table></div>
<div class="mt-3">{{ $sanctions->links('pagination::bootstrap-5') }}</div>
@endsection
