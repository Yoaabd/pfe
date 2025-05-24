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
        Schema::table('projets', function (Blueprint $table) {
            $table->foreign(['surveillant_id'], 'fk_surv')->references(['id'])->on('users')->onUpdate('no action')->onDelete('no action');
            $table->foreign(['cmp_id'], 'projets_ibfk_1')->references(['id'])->on('cmps')->onUpdate('no action')->onDelete('cascade');
            $table->foreign(['id_entreprise'], 'projets_ibfk_2')->references(['id_entreprise'])->on('entreprises')->onUpdate('no action')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('projets', function (Blueprint $table) {
            $table->dropForeign('fk_surv');
            $table->dropForeign('projets_ibfk_1');
            $table->dropForeign('projets_ibfk_2');
        });
    }
};
