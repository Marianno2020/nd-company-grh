<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class MotDePasseController extends Controller
{
    public function edit()
    {
        return view('compte.mot-de-passe');
    }

    public function update(Request $request)
    {
        $request->validate([
            'actuel' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', 'different:actuel', Password::min(8)->letters()->numbers()],
        ], [
            'actuel.required' => 'Saisissez votre mot de passe actuel.',
            'actuel.current_password' => 'Le mot de passe actuel est incorrect.',
            'password.required' => 'Saisissez un nouveau mot de passe.',
            'password.confirmed' => 'Les deux saisies du nouveau mot de passe sont différentes.',
            'password.different' => 'Le nouveau mot de passe doit être différent de l’actuel.',
            'password.min' => 'Au moins 8 caractères.',
            'password.letters' => 'Ajoutez au moins une lettre.',
            'password.numbers' => 'Ajoutez au moins un chiffre.',
        ]);

        $user = $request->user();
        $user->forceFill(['password' => Hash::make($request->password), 'remember_token' => null])->save();
        $request->session()->regenerate();

        // Déconnecte les autres appareils
        if (config('session.driver') === 'database') {
            DB::table(config('session.table', 'sessions'))->where('user_id', $user->id)
                ->where('id', '!=', $request->session()->getId())->delete();
        }

        DB::table('historique_actions')->insert([
            'user_id' => $user->id, 'action' => 'Mot de passe modifié', 'ip' => $request->ip(),
        ]);

        return back()->with('succes', 'Votre mot de passe a été modifié.');
    }
}
