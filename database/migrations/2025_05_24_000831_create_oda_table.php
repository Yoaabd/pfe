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
        Schema::create('oda', function (Blueprint $table) {
            $table->bigInteger('id', true);
            $table->bigInteger('id_projet')->index('id_projet');
            $table->string('numero_oda');
            $table->date('date_oda');
            $table->text('motif')->nullable();
            $table->enum('status', ['en attente de reprise', 'repris'])->nullable()->default('en attente de reprise');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('oda');
    }
};
