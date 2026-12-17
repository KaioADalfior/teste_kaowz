<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Código de barras temporariamente desativado a pedido — ver nota em
     * App\Models\Produto e App\Http\Controllers\ProdutoController. Se for
     * reativado no futuro, é só recriar a coluna (nullable, unique) e
     * descomentar os trechos marcados nesses dois arquivos.
     */
    public function up(): void
    {
        Schema::table('produtos', function (Blueprint $table) {
            $table->dropUnique(['codigo_barras']);
            $table->dropColumn('codigo_barras');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('produtos', function (Blueprint $table) {
            $table->string('codigo_barras', 60)->nullable()->after('sku');
            $table->unique('codigo_barras');
        });
    }
};
