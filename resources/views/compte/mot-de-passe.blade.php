@extends('layouts.app')
@section('titre', 'Changer mon mot de passe')
@section('contenu')
<form method="POST" action="{{ route('motdepasse.update') }}" class="bg-white border rounded p-3" style="max-width:28rem">
    @csrf @method('PUT')
    @foreach (['actuel' => ['Mot de passe actuel', 'current-password'], 'password' => ['Nouveau mot de passe', 'new-password'], 'password_confirmation' => ['Confirmer le nouveau mot de passe', 'new-password']] as $nom => [$libelle, $auto])
        <div class="mb-3">
            <label class="form-label" for="{{ $nom }}">{{ $libelle }}</label>
            <input type="password" id="{{ $nom }}" name="{{ $nom }}" autocomplete="{{ $auto }}" class="form-control @error($nom) is-invalid @enderror" required>
        </div>
    @endforeach
    <p class="text-secondary small">8 caractères minimum, avec au moins une lettre et un chiffre.</p>
    <button class="btn btn-primary">Modifier le mot de passe</button>
</form>
@endsection
