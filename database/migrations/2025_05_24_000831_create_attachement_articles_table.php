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
        Schema::create('attachement_articles', function (Blueprint $table) {
            $table->bigInteger('id', true);
            $table->bigInteger('attachment_id')->index('fk_att_art_attachment');
            $table->bigInteger('article_devis_id')->index('fk_att_art_article');
            $table->decimal('quantite_realisee', 10)->nullable()->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attachement_articles');
    }
};
