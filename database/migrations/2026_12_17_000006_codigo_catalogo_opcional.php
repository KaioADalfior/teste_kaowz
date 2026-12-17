<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * O código de um item do catálogo passa a poder ficar vazio.
 *
 * Os documentos da Kaowz trazem nomes (Acetinada, Black SW, Micro,
 * Patola 0.09...) sem o código usado no SKU. Esses itens entram no
 * catálogo marcados como "código a confirmar", em vez de receberem um
 * código inventado. Na tela, salvar um item continua exigindo o código.
 *
 * O índice único continua valendo: MySQL, MariaDB e SQLite aceitam
 * vários itens sem código.
 */
return new class extends Migration
{
    private const TABELAS = ['caixas', 'modelos', 'acos', 'acabamentos', 'empunhaduras', 'bainhas', 'cores_bainha'];

    public function up(): void
    {
        foreach (self::TABELAS as $tabela) {
            Schema::table($tabela, function (Blueprint $table) {
                $table->string('codigo', 12)->nullable()->change();
            });
        }
    }

    public function down(): void
    {
        foreach (self::TABELAS as $tabela) {
            Schema::table($tabela, function (Blueprint $table) {
                $table->string('codigo', 12)->nullable(false)->change();
            });
        }
    }
};
