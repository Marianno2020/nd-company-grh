<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contrats', function (Blueprint $t) {
            $t->id();
            $t->foreignId('employe_id')->constrained()->cascadeOnDelete();
            $t->foreignId('parent_id')->nullable()->constrained('contrats')->nullOnDelete();
            $t->string('nature', 20)->default('contrat');
            $t->string('type', 20);
            $t->date('date_debut');
            $t->date('date_fin')->nullable();
            $t->string('observation')->nullable();
            $t->string('fichier')->nullable();
            $t->boolean('archive')->default(false);
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contrats');
    }
};
