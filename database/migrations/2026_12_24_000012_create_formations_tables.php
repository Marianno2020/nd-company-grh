<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('formations', function (Blueprint $t) {
            $t->id();
            $t->string('titre', 150);
            $t->string('formateur', 150)->nullable();
            $t->timestamps();
        });
        Schema::create('sessions_formation', function (Blueprint $t) {
            $t->id();
            $t->foreignId('formation_id')->constrained()->cascadeOnDelete();
            $t->date('date_debut');
            $t->date('date_fin');
            $t->string('lieu', 150);
            $t->timestamps();
        });
        Schema::create('participations', function (Blueprint $t) {
            $t->id();
            $t->foreignId('session_id')->constrained('sessions_formation')->cascadeOnDelete();
            $t->foreignId('employe_id')->constrained()->cascadeOnDelete();
            $t->boolean('present')->default(false);
            $t->unsignedTinyInteger('note')->nullable();
            $t->string('certificat', 100)->nullable();
            $t->timestamps();
            $t->unique(['session_id', 'employe_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('participations');
        Schema::dropIfExists('sessions_formation');
        Schema::dropIfExists('formations');
    }
};
