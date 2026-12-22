<?php

namespace App\Providers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class PermissionServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // Permet d'utiliser @can('paie.voir') et ->middleware('can:paie.voir')
        Gate::before(function ($user, string $ability) {
            $autorise = DB::table('permission_role')
                ->join('permissions', 'permissions.id', '=', 'permission_role.permission_id')
                ->where('permission_role.role_id', $user->role_id)
                ->where('permissions.code', $ability)
                ->exists();

            return $autorise ?: null;
        });
    }
}
