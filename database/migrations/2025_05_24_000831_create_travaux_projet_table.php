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
        Schema::create('travaux_projet', function (Blueprint $table) {
            $table->integer('id_travail', true);
            $table->bigInteger('id_projet')->nullable()->index('fk_travaux_projet_projet');
            $table->string('folder_name')->nullable();
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
            $table->string('title')->nullable();
            $table->text('description')->nullable();
            $table->string('color', 10)->nullable();
            $table->enum('status', ['En Cours', 'Finalisé'])->nullable()->default('En Cours');
            $table->timestamp('created_at')->nullable()->useCurrent();
            $table->timestamp('updated_at')->useCurrentOnUpdate()->nullable()->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('travaux_projet');
    }
};
