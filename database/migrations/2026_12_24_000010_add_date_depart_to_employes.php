<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('employes', 'date_depart')) {
            Schema::table('employes', fn (Blueprint $t) => $t->date('date_depart')->nullable());
        }
    }

    public function down(): void
    {
        Schema::table('employes', fn (Blueprint $t) => $t->dropColumn('date_depart'));
    }
};
