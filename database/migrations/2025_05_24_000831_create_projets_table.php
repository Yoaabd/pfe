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
        Schema::create('projets', function (Blueprint $table) {
            $table->bigInteger('id_projet', true);
            $table->string('titre_projet');
            $table->date('date_debut');
            $table->date('date_fin');
            $table->integer('duree');
            $table->unsignedBigInteger('cmp_id')->index('cmp_id');
            $table->integer('id_entreprise')->index('projets_ibfk_2');
            $table->timestamp('created_at')->nullable()->useCurrent();
            $table->timestamp('updated_at')->useCurrentOnUpdate()->nullable()->useCurrent();
            $table->enum('etat_projet', ['en cours', 'suspendu', 'finalisé'])->nullable()->default('en cours');
            $table->unsignedBigInteger('surveillant_id')->nullable()->index('fk_surv');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projets');
    }
};
