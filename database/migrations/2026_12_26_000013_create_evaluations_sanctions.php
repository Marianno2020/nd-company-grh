<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('evaluations', function (Blueprint $t) {
            $t->id();
            $t->foreignId('employe_id')->constrained()->cascadeOnDelete();
            $t->foreignId('evaluateur_id')->nullable()->constrained('users')->nullOnDelete();
            $t->string('periode', 50);
            $t->text('objectifs');
            $t->json('notes');
            $t->text('commentaire')->nullable();
            $t->timestamps();
        });
        Schema::create('sanctions', function (Blueprint $t) {
            $t->id();
            $t->foreignId('employe_id')->constrained()->cascadeOnDelete();
            $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $t->string('type', 20);
            $t->date('date_fait');
            $t->text('motif');
            $t->string('justificatif')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sanctions');
        Schema::dropIfExists('evaluations');
    }
};
