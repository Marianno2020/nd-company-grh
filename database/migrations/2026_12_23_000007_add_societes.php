<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('societes', function (Blueprint $t) {
            $t->id();
            $t->string('nom', 50)->unique();
            $t->string('activite');
        });

        foreach ([
            ['ND COMPANY', 'Société mère – Direction Générale'],
            ['PNJ', 'Poissonnerie Nomenjanahary'],
            ['ND TRANS', 'Transport'],
            ['ND GLACE', 'Production et vente de glace'],
            ['ND VEDETTE', 'Transport maritime / vedettes'],
        ] as [$nom, $activite]) {
            DB::table('societes')->insert(compact('nom', 'activite'));
        }

        Schema::table('departements', function (Blueprint $t) {
            $t->foreignId('societe_id')->nullable()->after('id')->constrained();
            $t->dropUnique(['nom']);
            $t->unique(['societe_id', 'nom']);
        });

        // Les départements déjà saisis sont rattachés à la société mère
        DB::table('departements')->update(['societe_id' => DB::table('societes')->where('nom', 'ND COMPANY')->value('id')]);
    }

    public function down(): void
    {
        Schema::table('departements', function (Blueprint $t) {
            $t->dropForeign(['societe_id']);
            $t->dropUnique(['societe_id', 'nom']);
            $t->dropColumn('societe_id');
            $t->unique('nom');
        });
        Schema::dropIfExists('societes');
    }
};
