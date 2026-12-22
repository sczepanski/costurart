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
        Schema::create('tecido_cor', function (Blueprint $table) {
            $table->foreignId('tecido_id')->constrained()->cascadeOnDelete();
            $table->foreignId('cor_id')->constrained('cores')->cascadeOnDelete();

            $table->primary(['tecido_id', 'cor_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tecido_cor');
    }
};
