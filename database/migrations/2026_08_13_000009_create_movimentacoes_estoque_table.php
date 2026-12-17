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
        Schema::create('movimentacoes_estoque', function (Blueprint $table) {
            $table->id();

            $table->foreignId('produto_id')
                ->constrained('produtos')
                ->cascadeOnDelete();

            $table->foreignId('estoque_id')
                ->constrained('estoques')
                ->cascadeOnDelete();

            $table->enum('tipo', ['entrada', 'saida', 'ajuste']);

            // Entrada/Saída: quantidade movimentada (sempre positiva).
            // Ajuste: diferença entre quantidade_posterior e quantidade_anterior (pode ser negativa).
            $table->integer('quantidade');

            $table->unsignedInteger('quantidade_anterior');
            $table->unsignedInteger('quantidade_posterior');

            $table->string('motivo', 255)->nullable();

            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();

            $table->index(['produto_id', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('movimentacoes_estoque');
    }
};
