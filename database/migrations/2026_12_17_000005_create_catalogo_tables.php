<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Catálogo da Kaowz: uma tabela por lista, com um valor canônico para
 * cada item (o lançamento é só por lista, nunca digitado).
 *
 * O "codigo" de modelo, aço, acabamento e empunhadura compõe o SKU no
 * formato MODELO-AÇO-ACABAMENTO-EMPUNHADURA (ex.: PDC-SVK-SW-G10).
 * Item fora de uso fica inativo, sem ser apagado.
 */
return new class extends Migration
{
    public function up(): void
    {
        $basico = function (Blueprint $table) {
            $table->id();
            $table->string('codigo', 12)->unique();
            $table->string('nome', 100);
        };

        Schema::create('caixas', function (Blueprint $table) use ($basico) {
            $basico($table);
            $table->boolean('ativo')->default(true);
            $table->timestamps();
        });

        Schema::create('modelos', function (Blueprint $table) use ($basico) {
            $basico($table);
            $table->string('linha', 60)->nullable();
            // Caixa padrão do modelo (ex.: Micro e Compact usam Patola 0.09; Standard usa Patola 0.10).
            $table->foreignId('caixa_padrao_id')->nullable()->constrained('caixas')->nullOnDelete();
            // Regra do modelo Non Metallic (sem partes metálicas).
            $table->boolean('non_metallic')->default(false);
            $table->text('observacoes')->nullable();
            $table->boolean('ativo')->default(true);
            $table->timestamps();
        });

        Schema::create('acos', function (Blueprint $table) use ($basico) {
            $basico($table);
            $table->boolean('ativo')->default(true);
            $table->timestamps();
        });

        Schema::create('acabamentos', function (Blueprint $table) use ($basico) {
            $basico($table);
            // Ordem na numeração do fechamento do lote: Acetinada, SW, Black SW, Tactical.
            $table->unsignedSmallInteger('ordem_lote')->nullable();
            $table->boolean('ativo')->default(true);
            $table->timestamps();
        });

        Schema::create('empunhaduras', function (Blueprint $table) use ($basico) {
            $basico($table);
            $table->string('material', 60)->nullable();
            $table->boolean('ativo')->default(true);
            $table->timestamps();
        });

        Schema::create('bainhas', function (Blueprint $table) use ($basico) {
            $basico($table);
            $table->boolean('ativo')->default(true);
            $table->timestamps();
        });

        Schema::create('cores_bainha', function (Blueprint $table) use ($basico) {
            $basico($table);
            $table->boolean('ativo')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['cores_bainha', 'bainhas', 'empunhaduras', 'acabamentos', 'acos', 'modelos', 'caixas'] as $tabela) {
            Schema::dropIfExists($tabela);
        }
    }
};
