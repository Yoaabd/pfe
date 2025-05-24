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
        Schema::table('sections_bpu', function (Blueprint $table) {
            $table->foreign(['id_chapitre'], 'sections_bpu_ibfk_1')->references(['id_chapitre'])->on('chapitres_bpu')->onUpdate('no action')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sections_bpu', function (Blueprint $table) {
            $table->dropForeign('sections_bpu_ibfk_1');
        });
    }
};
