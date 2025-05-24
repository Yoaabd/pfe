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
        Schema::table('attachement_complementaires', function (Blueprint $table) {
            $table->foreign(['id_attachement'], 'attachement_complementaires_ibfk_1')->references(['id'])->on('attachments')->onUpdate('no action')->onDelete('cascade');
            $table->foreign(['id_article_bpu'], 'attachement_complementaires_ibfk_2')->references(['id_articles'])->on('articles_bpu')->onUpdate('no action')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('attachement_complementaires', function (Blueprint $table) {
            $table->dropForeign('attachement_complementaires_ibfk_1');
            $table->dropForeign('attachement_complementaires_ibfk_2');
        });
    }
};
