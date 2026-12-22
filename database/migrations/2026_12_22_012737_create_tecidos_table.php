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
        Schema::create('tecidos', function (Blueprint $table) {
            $table->id();
            $table->string('nome')->unique();
            $table->unsignedSmallInteger('ordem')->default(0);
            $table->boolean('ativo')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('produto_tecido', function (Blueprint $table) {
            $table->foreignId('produto_id')->constrained()->cascadeOnDelete();
            $table->foreignId('tecido_id')->constrained()->cascadeOnDelete();

            $table->primary(['produto_id', 'tecido_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('produto_tecido');
        Schema::dropIfExists('tecidos');
    }
};
