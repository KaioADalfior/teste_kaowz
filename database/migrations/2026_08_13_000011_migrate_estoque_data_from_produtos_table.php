<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Move os dados hoje guardados em produtos.quantidade_estoque /
     * produtos.estoque_minimo para a nova tabela `estoques` (um registro
     * por produto) e então remove essas colunas de `produtos`, já que o
     * controle de estoque passa a viver em módulo próprio.
     */
    public function up(): void
    {
        DB::table('produtos')->orderBy('id')->chunk(200, function ($produtos) {
            $agora = now();

            $linhas = $produtos->map(fn ($produto) => [
                'produto_id' => $produto->id,
                'quantidade_atual' => $produto->quantidade_estoque ?? 0,
                'quantidade_minima' => $produto->estoque_minimo ?? 0,
                'quantidade_maxima' => null,
                'created_at' => $agora,
                'updated_at' => $agora,
            ])->all();

            if (! empty($linhas)) {
                DB::table('estoques')->insertOrIgnore($linhas);
            }
        });

        Schema::table('produtos', function (Blueprint $table) {
            $table->dropColumn(['quantidade_estoque', 'estoque_minimo']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('produtos', function (Blueprint $table) {
            $table->integer('quantidade_estoque')->default(0)->after('valor_venda');
            $table->integer('estoque_minimo')->nullable()->after('quantidade_estoque');
        });

        DB::table('estoques')->orderBy('id')->chunk(200, function ($estoques) {
            foreach ($estoques as $estoque) {
                DB::table('produtos')->where('id', $estoque->produto_id)->update([
                    'quantidade_estoque' => $estoque->quantidade_atual,
                    'estoque_minimo' => $estoque->quantidade_minima,
                ]);
            }
        });
    }
};
