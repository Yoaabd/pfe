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
        Schema::create('articles_bpu', function (Blueprint $table) {
            $table->string('code_article', 50);
            $table->integer('id_section')->index('id_section');
            $table->text('designation');
            $table->string('unite', 10)->nullable();
            $table->float('prix_unitaire');
            $table->bigInteger('id_articles', true)->unique('id_articles');

            $table->primary(['id_articles']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('articles_bpu');
    }
};
