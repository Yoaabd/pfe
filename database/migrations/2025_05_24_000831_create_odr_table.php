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
        Schema::create('odr', function (Blueprint $table) {
            $table->bigInteger('id', true);
            $table->bigInteger('oda_id')->index('oda_id');
            $table->string('numero_odr');
            $table->date('date_odr');
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('odr');
    }
};
