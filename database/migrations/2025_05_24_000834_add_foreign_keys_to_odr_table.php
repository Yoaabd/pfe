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
        Schema::table('odr', function (Blueprint $table) {
            $table->foreign(['oda_id'], 'odr_ibfk_1')->references(['id'])->on('oda')->onUpdate('no action')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('odr', function (Blueprint $table) {
            $table->dropForeign('odr_ibfk_1');
        });
    }
};
