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
        Schema::create('estoques', function (Blueprint $table) {
            $table->id();

            // Um produto possui, no máximo, um registro de estoque.
            $table->foreignId('produto_id')
                ->unique()
                ->constrained('produtos')
                ->cascadeOnDelete();

            $table->unsignedInteger('quantidade_atual')->default(0);
            $table->unsignedInteger('quantidade_minima')->default(0);
            $table->unsignedInteger('quantidade_maxima')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('estoques');
    }
};
