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
        Schema::create('article_devis', function (Blueprint $table) {
            $table->bigInteger('id', true);
            $table->bigInteger('devis_estimatif_id')->nullable()->index('devis_estimatif_id');
            $table->bigInteger('id_articles')->nullable()->index('article_devis_ibfk_2');
            $table->decimal('quantite', 10)->nullable();
            $table->string('unite', 50)->nullable();
            $table->decimal('prix_unitaire', 10)->nullable();
            $table->decimal('total_ht', 10)->nullable();
            $table->timestamp('created_at')->nullable()->useCurrent();
            $table->timestamp('updated_at')->useCurrentOnUpdate()->nullable()->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('article_devis');
    }
};
