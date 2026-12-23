<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('demandes_conges', function (Blueprint $t) {
            $t->id();
            $t->foreignId('employe_id')->constrained()->cascadeOnDelete();
            $t->string('type', 20);
            $t->date('date_debut');
            $t->date('date_fin');
            $t->unsignedSmallInteger('jours');
            $t->string('motif')->nullable();
            $t->string('statut', 20);
            $t->foreignId('chef_id')->nullable()->constrained('users')->nullOnDelete();
            $t->foreignId('rh_id')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('demandes_conges');
    }
};
