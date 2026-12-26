<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('offres_emploi', function (Blueprint $t) {
            $t->id();
            $t->foreignId('poste_id')->constrained()->cascadeOnDelete();
            $t->string('titre', 150);
            $t->text('description');
            $t->date('date_limite');
            $t->boolean('publiee')->default(false);
            $t->timestamps();
        });
        Schema::create('candidats', function (Blueprint $t) {
            $t->id();
            $t->foreignId('offre_id')->constrained('offres_emploi')->cascadeOnDelete();
            $t->string('nom', 100);
            $t->string('prenom', 100)->nullable();
            $t->string('email')->nullable();
            $t->string('telephone', 30);
            $t->string('cv')->nullable();
            $t->string('statut', 20)->default('recu');
            $t->dateTime('entretien_le')->nullable();
            $t->unsignedTinyInteger('note')->nullable();
            $t->text('commentaire')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('candidats');
        Schema::dropIfExists('offres_emploi');
    }
};
