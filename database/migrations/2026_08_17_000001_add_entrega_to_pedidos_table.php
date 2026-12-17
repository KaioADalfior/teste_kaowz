<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pedidos', function (Blueprint $table) {
            // Troca o enum por string: assim novos status (como "entregue")
            // não exigem alterar o schema do banco de novo — a validação
            // de quais valores são aceitos já é feita em PHP (ver
            // App\Models\Pedido::STATUS_*).
            $table->string('status', 20)->default('pendente')->change();

            $table->timestamp('entregue_em')->nullable()->after('pago_em');
        });
    }

    public function down(): void
    {
        Schema::table('pedidos', function (Blueprint $table) {
            $table->dropColumn('entregue_em');
            $table->enum('status', ['pendente', 'pago', 'cancelado'])->default('pendente')->change();
        });
    }
};
