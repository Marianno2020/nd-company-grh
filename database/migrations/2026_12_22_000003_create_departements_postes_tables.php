<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('departements', function (Blueprint $t) {
            $t->id();
            $t->string('nom', 100)->unique();
            $t->foreignId('responsable_id')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamps();
        });

        Schema::create('postes', function (Blueprint $t) {
            $t->id();
            $t->string('intitule', 100);
            $t->foreignId('departement_id')->constrained()->restrictOnDelete();
            $t->timestamps();
            $t->unique(['departement_id', 'intitule']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('postes');
        Schema::dropIfExists('departements');
    }
};
