<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CompteActif
{
    public function handle(Request $request, Closure $next)
    {
        if (! $request->user()->actif) {
            Auth::logout();
            $request->session()->invalidate();

            return redirect()->route('login');
        }

        return $next($request);
    }
}
