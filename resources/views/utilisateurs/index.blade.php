@extends('layouts.app')
@section('titre', 'Utilisateurs et rôles')
@section('contenu')
    <div class="table-responsive bg-white border rounded">
        <table class="table align-middle mb-0">
            <thead><tr><th>Matricule</th><th>Nom</th><th>Rôle et statut</th></tr></thead>
            <tbody>
            @foreach ($utilisateurs as $u)
                <tr>
                    <td>{{ $u->matricule }}</td>
                    <td>{{ $u->name }}</td>
                    <td>
                        @if ($u->is(auth()->user()))
                            Votre compte
                        @else
                            <form method="POST" action="{{ route('utilisateurs.update', $u) }}" class="d-flex gap-2">
                                @csrf @method('PUT')
                                <select name="role_id" class="form-select" aria-label="Rôle">
                                    @foreach ($roles as $r)
                                        <option value="{{ $r->id }}" @selected($u->role_id == $r->id)>{{ $r->libelle }}</option>
                                    @endforeach
                                </select>
                                <select name="actif" class="form-select" aria-label="Statut">
                                    <option value="1" @selected($u->actif)>Actif</option>
                                    <option value="0" @selected(! $u->actif)>Désactivé</option>
                                </select>
                                <button class="btn btn-primary">Enregistrer</button>
                            </form>
                            <form method="POST" action="{{ route('utilisateurs.motdepasse', $u) }}" class="mt-2" onsubmit="return confirm('Réinitialiser le mot de passe de ce compte ?')">
                                @csrf <button class="btn btn-sm btn-outline-danger">Réinitialiser le mot de passe</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $utilisateurs->links('pagination::bootstrap-5') }}</div>
@endsection
