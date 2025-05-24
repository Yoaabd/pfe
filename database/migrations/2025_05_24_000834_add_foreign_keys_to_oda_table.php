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
        Schema::table('oda', function (Blueprint $table) {
            $table->foreign(['id_projet'], 'oda_ibfk_1')->references(['id_projet'])->on('projets')->onUpdate('no action')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('oda', function (Blueprint $table) {
            $table->dropForeign('oda_ibfk_1');
        });
    }
};
