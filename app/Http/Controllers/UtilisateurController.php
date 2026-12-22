<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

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
}
