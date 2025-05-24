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
        Schema::table('article_devis', function (Blueprint $table) {
            $table->foreign(['devis_estimatif_id'], 'article_devis_ibfk_1')->references(['id'])->on('devis_estimatif')->onUpdate('no action')->onDelete('no action');
            $table->foreign(['id_articles'], 'article_devis_ibfk_2')->references(['id_articles'])->on('articles_bpu')->onUpdate('no action')->onDelete('no action');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('article_devis', function (Blueprint $table) {
            $table->dropForeign('article_devis_ibfk_1');
            $table->dropForeign('article_devis_ibfk_2');
        });
    }
};
