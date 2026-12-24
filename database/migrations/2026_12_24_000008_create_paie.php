<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Ces colonnes ont pu être créées par la tentative précédente
        if (! Schema::hasColumn('employes', 'categorie')) {
            Schema::table('employes', fn (Blueprint $t) => $t->string('categorie', 20)->default('salarie'));
        }
        if (! Schema::hasColumn('employes', 'type_stage')) {
            Schema::table('employes', fn (Blueprint $t) => $t->string('type_stage', 20)->nullable());
        }

        if (Schema::hasTable('bulletins_paie')) {
            // Jamais de suppression si la table contient des données
            if (DB::table('bulletins_paie')->exists()) {
                throw new RuntimeException('La table bulletins_paie contient des données : sauvegardez-les avant de continuer.');
            }
            Schema::drop('bulletins_paie');
        }

        Schema::create('bulletins_paie', function (Blueprint $t) {
            $t->id();
            $t->foreignId('employe_id')->constrained()->cascadeOnDelete();
            $t->string('mois', 7);
            $t->json('details');
            $t->timestamps();
            $t->unique(['employe_id', 'mois']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bulletins_paie');
        Schema::table('employes', fn (Blueprint $t) => $t->dropColumn(['categorie', 'type_stage']));
    }
};
