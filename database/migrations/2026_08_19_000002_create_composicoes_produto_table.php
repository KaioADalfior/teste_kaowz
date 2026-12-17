<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Composição de produtos "compostos" (Caixa/Pacote/Kit — ver
     * ProdutoController::UNIDADES). Cada linha representa "o produto
     * componente X aparece Y vezes dentro do produto composto Z, e cada
     * unidade dele custou R$ W dentro daquele conjunto".
     *
     * O produto composto em si usa a MESMA tabela `produtos` (não existe
     * uma tabela paralela de "kits") — o que muda é só o unidade_medida
     * escolhido no cadastro. O estoque do produto composto também usa a
     * MESMA tabela `estoques`, só que sua quantidade_atual é calculada
     * automaticamente a partir do estoque dos componentes (ver
     * ComposicaoEstoqueService), nunca editada manualmente.
     */
    public function up(): void
    {
        Schema::create('composicoes_produto', function (Blueprint $table) {
            $table->id();

            $table->foreignId('produto_composto_id')
                ->comment('O produto Caixa/Pacote/Kit ao qual esta linha pertence')
                ->constrained('produtos')
                ->cascadeOnDelete();

            $table->foreignId('produto_id')
                ->comment('O produto componente (sempre um produto "simples", nunca outro composto)')
                ->constrained('produtos')
                ->restrictOnDelete();

            $table->unsignedInteger('quantidade');
            $table->decimal('valor_unitario_custo', 10, 2);

            $table->timestamps();

            // Evita o mesmo componente duplicado duas vezes dentro do
            // mesmo conjunto — para aumentar a quantidade de um item já
            // adicionado, edita-se a linha existente em vez de criar outra.
            $table->unique(['produto_composto_id', 'produto_id'], 'composicoes_produto_unico');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('composicoes_produto');
    }
};
