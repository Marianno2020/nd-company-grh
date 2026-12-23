<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('presences', function (Blueprint $t) {
            $t->id();
            $t->foreignId('employe_id')->constrained()->cascadeOnDelete();
            $t->date('date');
            foreach (['arrivee_matin', 'depart_matin', 'arrivee_apres_midi', 'depart_apres_midi'] as $c) {
                $t->time($c)->nullable();
            }
            $t->boolean('justifie')->default(false);
            $t->string('motif')->nullable();
            $t->timestamps();
            $t->unique(['employe_id', 'date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('presences');
    }
};
