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
        Schema::table('attachement_supplementaires', function (Blueprint $table) {
            $table->foreign(['id_attachement_article'], 'attachement_supplementaires_ibfk_1')->references(['id'])->on('attachement_articles')->onUpdate('no action')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('attachement_supplementaires', function (Blueprint $table) {
            $table->dropForeign('attachement_supplementaires_ibfk_1');
        });
    }
};
