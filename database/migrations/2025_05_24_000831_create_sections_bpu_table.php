<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('sections_bpu', function (Blueprint $table) {
            $table->integer('id_section', true);
            $table->integer('id_chapitre')->index('id_chapitre');
            $table->string('nom_section');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sections_bpu');
    }
};
