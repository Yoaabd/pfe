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
        Schema::table('travaux_projet', function (Blueprint $table) {
            $table->foreign(['id_projet'], 'fk_travaux_projet_projet')->references(['id_projet'])->on('projets')->onUpdate('no action')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('travaux_projet', function (Blueprint $table) {
            $table->dropForeign('fk_travaux_projet_projet');
        });
    }
};
