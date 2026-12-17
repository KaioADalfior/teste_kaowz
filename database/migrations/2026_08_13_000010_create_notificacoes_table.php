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
        Schema::create('notificacoes', function (Blueprint $table) {
            $table->id();

            // Nula = notificação visível para todos os usuários autenticados.
            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->cascadeOnDelete();

            // Ex.: 'estoque_baixo', 'estoque_zerado'.
            $table->string('tipo', 60);

            $table->string('titulo', 150);
            $table->text('mensagem');

            // Referência genérica ao registro relacionado (ex.: App\Models\Produto / produto_id).
            $table->string('entidade_tipo', 100)->nullable();
            $table->unsignedBigInteger('entidade_id')->nullable();

            $table->timestamp('lida_at')->nullable();

            $table->timestamps();

            $table->index(['entidade_tipo', 'entidade_id']);
            $table->index('lida_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notificacoes');
    }
};
