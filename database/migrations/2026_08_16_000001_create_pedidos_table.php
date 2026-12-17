<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pedidos', function (Blueprint $table) {
            $table->id();

            // Pedidos feitos pelo catálogo público (não passam pelo PDV,
            // por isso não têm cliente_id/usuario_id do sistema interno --
            // os dados de quem comprou são digitados no próprio checkout).
            $table->string('cliente_nome');
            $table->string('cliente_cpf', 20);
            $table->string('cliente_telefone', 20);

            $table->string('endereco_estado', 2);
            $table->string('endereco_cidade');
            $table->string('endereco_bairro');
            $table->string('endereco_rua');
            $table->string('endereco_numero', 20);

            $table->decimal('valor_total', 10, 2);

            $table->enum('status', ['pendente', 'pago', 'cancelado'])->default('pendente');
            $table->timestamp('pago_em')->nullable();

            // De onde veio o pedido -- hoje só existe "catalogo", mas deixa
            // a porta aberta caso outro canal de venda passe a gravar aqui.
            $table->string('origem', 30)->default('catalogo');

            $table->timestamps();

            $table->index('status');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pedidos');
    }
};
