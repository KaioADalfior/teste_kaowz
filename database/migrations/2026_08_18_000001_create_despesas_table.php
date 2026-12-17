<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('despesas', function (Blueprint $table) {
            $table->id();

            $table->string('descricao');
            $table->string('categoria', 60);
            $table->decimal('valor', 10, 2);

            $table->date('data_vencimento');
            $table->date('data_pagamento')->nullable();

            // pendente | pago — string em vez de enum pelo mesmo motivo
            // adotado em pedidos: evita ter que alterar o schema do banco
            // toda vez que surgir um novo status.
            $table->string('status', 20)->default('pendente');
            $table->string('forma_pagamento', 30)->nullable();

            $table->text('observacoes')->nullable();

            $table->foreignId('usuario_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();

            $table->index('status');
            $table->index('categoria');
            $table->index('data_vencimento');
            $table->index('data_pagamento');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('despesas');
    }
};
