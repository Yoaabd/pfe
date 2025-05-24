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
        Schema::table('attachement_articles', function (Blueprint $table) {
            $table->foreign(['article_devis_id'], 'fk_att_art_article')->references(['id'])->on('article_devis')->onUpdate('no action')->onDelete('cascade');
            $table->foreign(['attachment_id'], 'fk_att_art_attachment')->references(['id'])->on('attachments')->onUpdate('no action')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('attachement_articles', function (Blueprint $table) {
            $table->dropForeign('fk_att_art_article');
            $table->dropForeign('fk_att_art_attachment');
        });
    }
};
