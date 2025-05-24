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
        Schema::create('devis_estimatif', function (Blueprint $table) {
            $table->bigInteger('id', true);
            $table->bigInteger('id_projet')->nullable()->index('id_projet');
            $table->date('date_creation')->nullable();
            $table->decimal('tva', 15)->nullable();
            $table->decimal('ttc', 15)->nullable();
            $table->decimal('total_ht', 15)->nullable();
            $table->timestamp('created_at')->nullable()->useCurrent();
            $table->timestamp('updated_at')->useCurrentOnUpdate()->nullable()->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('devis_estimatif');
    }
};
