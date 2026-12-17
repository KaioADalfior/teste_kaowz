<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pedido_itens', function (Blueprint $table) {
            $table->id();

            $table->foreignId('pedido_id')
                ->constrained('pedidos')
                ->cascadeOnDelete();

            // nullOnDelete (não restrictOnDelete como em venda_itens de
            // propósito): produto pode ser removido do catálogo depois,
            // e o pedido não pode ficar "preso" por causa disso -- o
            // nome/valor já ficam gravados aqui como uma "foto" do
            // momento da compra, então o pedido continua legível mesmo
            // sem o produto_id.
            $table->foreignId('produto_id')
                ->nullable()
                ->constrained('produtos')
                ->nullOnDelete();

            $table->string('nome_produto');
            $table->unsignedInteger('quantidade');
            $table->decimal('valor_unitario', 10, 2);
            $table->decimal('valor_total', 10, 2);

            $table->timestamps();

            $table->index('pedido_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pedido_itens');
    }
};
