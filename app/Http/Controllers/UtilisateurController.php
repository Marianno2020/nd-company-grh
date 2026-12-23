<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UtilisateurController extends Controller
{
    public function index()
    {
        return view('utilisateurs.index', [
            'utilisateurs' => User::orderBy('matricule')->paginate(15),
            'roles' => DB::table('roles')->orderBy('id')->get(),
        ]);
    }

    public function update(Request $request, User $user)
    {
        // Évite que l'administrateur se retire lui-même l'accès
        abort_if($user->is($request->user()), 403, 'Vous ne pouvez pas modifier votre propre compte.');

        $data = $request->validate([
            'role_id' => ['required', 'exists:roles,id'],
            'actif' => ['required', 'boolean'],
        ]);

        $user->forceFill($data)->save();

        DB::table('historique_actions')->insert([
            'user_id' => $request->user()->id,
            'action' => "Compte {$user->matricule} : role_id={$data['role_id']}, actif={$data['actif']}",
            'ip' => $request->ip(),
        ]);

        return back()->with('succes', "Compte {$user->matricule} mis à jour.");
    }

    public function reinitialiser(Request $request, User $user)
    {
        abort_if($user->is($request->user()), 403);

        $motDePasse = Str::password(12, symbols: false);
        $user->forceFill(['password' => Hash::make($motDePasse), 'remember_token' => null])->save();

        // Ferme les sessions déjà ouvertes avec l'ancien mot de passe
        if (config('session.driver') === 'database') {
            DB::table(config('session.table', 'sessions'))->where('user_id', $user->id)->delete();
        }

        DB::table('historique_actions')->insert([
            'user_id' => $request->user()->id,
            'action' => "Mot de passe réinitialisé : {$user->matricule}",
            'ip' => $request->ip(),
        ]);

        return back()->with('succes', "Nouveau mot de passe de {$user->matricule} (affiché une seule fois) : {$motDePasse}");
    }
}
