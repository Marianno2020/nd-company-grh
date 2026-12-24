<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bulletins_paie', function (Blueprint $t) {
            $t->id();
            $t->foreignId('employe_id')->constrained()->restrictOnDelete();
            $t->char('mois', 7);
            $t->json('saisie');
            $t->json('detail');
            $t->bigInteger('net');
            $t->boolean('valide')->default(false);
            $t->timestamps();
            $t->unique(['employe_id', 'mois']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bulletins_paie');
    }
};
