<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        if (User::where('matricule', 'ADM001')->exists()) {
            return;
        }

        $motDePasse = Str::password(12);

        (new User)->forceFill([
            'matricule' => 'ADM001',
            'name' => 'Administrateur',
            'email' => 'admin@ndcompany.mg',
            'password' => Hash::make($motDePasse),
            'actif' => true,
        ])->save();

        $this->command->info("Compte ADM001 créé. Mot de passe : {$motDePasse}");
    }
}
