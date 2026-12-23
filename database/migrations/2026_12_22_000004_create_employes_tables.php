<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employes', function (Blueprint $t) {
            $t->id();
            $t->string('matricule', 20)->unique();
            $t->string('nom', 100);
            $t->string('prenom', 100)->nullable();
            $t->date('date_naissance');
            $t->string('lieu_naissance', 100);
            $t->string('adresse');
            $t->string('telephone', 30)->nullable();
            $t->string('email')->nullable();
            $t->string('contact_urgence');
            $t->foreignId('poste_id')->constrained()->restrictOnDelete();
            $t->date('date_embauche');
            $t->string('type_contrat', 20);
            $t->unsignedBigInteger('salaire_base');
            $t->string('statut', 20)->default('actif');
            $t->string('photo')->nullable();
            $t->timestamps();
        });

        Schema::create('documents_employes', function (Blueprint $t) {
            $t->id();
            $t->foreignId('employe_id')->constrained()->cascadeOnDelete();
            $t->string('nom');
            $t->string('chemin');
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('documents_employes');
        Schema::dropIfExists('employes');
    }
};
