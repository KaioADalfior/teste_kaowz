<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Remove as tabelas do sistema da papelaria, que não fazem parte do ERP
 * Kaowz (PDV, vendas, pedidos do catálogo, despesas, produtos e estoque
 * no modelo antigo). O estoque da Kaowz é refeito na Fase 4 com locais,
 * saldo físico/reservado/disponível e movimentos.
 *
 * A tabela de clientes também sai aqui e volta na migration seguinte,
 * no formato da Kaowz (pessoa física e marca parceira com CNPJ).
 *
 * Ficam: users, fornecedores (terceiros e compras) e notificacoes (alertas).
 *
 * Não tem volta: o down() não recria as tabelas da papelaria.
 */
return new class extends Migration
{
    private const TABELAS = [
        'composicoes_produto',
        'venda_itens',
        'vendas',
        'pedido_itens',
        'pedidos',
        'despesas',
        'movimentacoes_estoque',
        'estoques',
        'produtos',
        'subcategorias',
        'categorias',
        'marcas',
        'clientes',
    ];

    public function up(): void
    {
        Schema::disableForeignKeyConstraints();

        foreach (self::TABELAS as $tabela) {
            Schema::dropIfExists($tabela);
        }

        Schema::enableForeignKeyConstraints();

        // Notificações de estoque baixo/zerado apontavam para produtos da papelaria.
        if (Schema::hasTable('notificacoes')) {
            DB::table('notificacoes')->whereIn('tipo', ['estoque_baixo', 'estoque_zerado'])->delete();
        }
    }

    public function down(): void
    {
        // Sem volta: as tabelas da papelaria não fazem parte do ERP Kaowz.
    }
};
