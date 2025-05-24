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
        Schema::create('ods', function (Blueprint $table) {
            $table->integer('id_ods', true);
            $table->bigInteger('id_projet')->nullable()->index('id_projet');
            $table->string('num_ods', 50)->nullable();
            $table->string('num_bon_commande', 50)->nullable();
            $table->date('date_bon_commande')->nullable();
            $table->date('date_ods')->nullable();
            $table->date('date_commence_execution')->nullable();
            $table->string('site_projet')->nullable();
            $table->text('objet')->nullable();
            $table->timestamp('created_at')->nullable()->useCurrent();
            $table->timestamp('updated_at')->useCurrentOnUpdate()->nullable()->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ods');
    }
};
