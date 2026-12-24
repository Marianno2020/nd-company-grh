<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RolesSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            'utilisateurs.gerer' => 'Gérer les utilisateurs',
            'employes.voir' => 'Consulter les employés',
            'employes.gerer' => 'Gérer les employés',
            'paie.voir' => 'Consulter la paie',
            'paie.gerer' => 'Gérer la paie',
            'conges.demander' => 'Demander un congé',
            'conges.valider_equipe' => 'Valider les congés de son équipe',
            'conges.valider_rh' => 'Validation RH des congés',
            'rapports.voir' => 'Consulter les rapports',
            'parametres.gerer' => 'Gérer les paramètres',
        ];

        $roles = [
            'admin' => ['Administrateur', array_keys($permissions)],
            'directeur' => ['Directeur général', ['employes.voir', 'paie.voir', 'rapports.voir', 'conges.demander']],
            'rh' => ['Responsable RH', ['employes.voir', 'employes.gerer', 'paie.voir', 'paie.gerer', 'conges.valider_rh', 'rapports.voir', 'conges.demander']],
            'comptable' => ['Comptable', ['paie.voir', 'paie.gerer', 'conges.demander']],
            'chef' => ['Chef de département', ['conges.valider_equipe', 'conges.demander']],
            'employe' => ['Employé', ['conges.demander']],
        ];

        foreach ($permissions as $code => $libelle) {
            DB::table('permissions')->updateOrInsert(['code' => $code], ['libelle' => $libelle]);
        }

        foreach ($roles as $code => [$libelle, $droits]) {
            DB::table('roles')->updateOrInsert(['code' => $code], ['libelle' => $libelle]);
            $roleId = DB::table('roles')->where('code', $code)->value('id');
            DB::table('permission_role')->where('role_id', $roleId)->delete();

            foreach (DB::table('permissions')->whereIn('code', $droits)->pluck('id') as $permissionId) {
                DB::table('permission_role')->insert(['role_id' => $roleId, 'permission_id' => $permissionId]);
            }
        }

        DB::table('users')->where('matricule', 'ADM001')
            ->update(['role_id' => DB::table('roles')->where('code', 'admin')->value('id')]);

        // Compte de test, uniquement en local
        if (app()->isLocal() && ! DB::table('users')->where('matricule', 'EMP001')->exists()) {
            $mdp = \Illuminate\Support\Str::password(12);
            DB::table('users')->insert([
                'matricule' => 'EMP001', 'name' => 'Employé test', 'email' => 'emp001@ndcompany.mg',
                'password' => bcrypt($mdp), 'actif' => true,
                'role_id' => DB::table('roles')->where('code', 'employe')->value('id'),
                'created_at' => now(), 'updated_at' => now(),
            ]);
            $this->command->info("Compte EMP001 créé. Mot de passe : {$mdp}");
        }
    }
}
