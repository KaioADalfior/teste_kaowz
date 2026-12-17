<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('venda_itens', function (Blueprint $table) {
            $table->id();

            $table->foreignId('venda_id')
                ->constrained('vendas')
                ->cascadeOnDelete();

            // restrictOnDelete de propósito: impede apagar um produto que já
            // tenha sido vendido (histórico de vendas não pode ficar órfão).
            $table->foreignId('produto_id')
                ->constrained('produtos')
                ->restrictOnDelete();

            $table->unsignedInteger('quantidade');

            // Snapshot do preço no momento da venda — nunca lido de volta em
            // produtos.valor_venda, pra vendas antigas não mudarem de valor
            // se o preço do produto for alterado depois.
            $table->decimal('valor_unitario', 10, 2);
            $table->decimal('valor_total', 10, 2);

            $table->timestamps();

            $table->index('venda_id');
            $table->index('produto_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('venda_itens');
    }
};
