<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    public function create()
    {
        return view('auth.login');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'identifiant' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string'],
        ], [
            'identifiant.required' => 'Saisissez votre e-mail ou votre matricule.',
            'password.required' => 'Saisissez votre mot de passe.',
        ]);

        // 5 essais par identifiant et par adresse IP, puis blocage d'une minute
        $cle = Str::lower($data['identifiant']).'|'.$request->ip();

        if (RateLimiter::tooManyAttempts($cle, 5)) {
            throw ValidationException::withMessages([
                'identifiant' => 'Trop de tentatives. Réessayez dans '.RateLimiter::availableIn($cle).' secondes.',
            ]);
        }

        $champ = str_contains($data['identifiant'], '@') ? 'email' : 'matricule';

        $ok = Auth::attempt([
            $champ => $data['identifiant'],
            'password' => $data['password'],
            'actif' => true,
        ]);

        if (! $ok) {
            RateLimiter::hit($cle, 60);

            throw ValidationException::withMessages([
                'identifiant' => 'Identifiant ou mot de passe incorrect.',
            ]);
        }

        RateLimiter::clear($cle);
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }

    public function destroy(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
