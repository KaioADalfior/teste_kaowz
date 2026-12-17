<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('produtos', function (Blueprint $table) {
            $table->id();

            $table->string('foto')->nullable();
            $table->string('nome', 150);
            $table->text('descricao')->nullable();
            $table->string('sku', 60)->nullable();
            $table->string('codigo_barras', 60)->nullable();

            $table->foreignId('marca_id')
                ->constrained('marcas')
                ->restrictOnDelete();

            $table->foreignId('fornecedor_id')
                ->nullable()
                ->constrained('fornecedores')
                ->nullOnDelete();

            $table->foreignId('categoria_id')
                ->constrained('categorias')
                ->restrictOnDelete();

            $table->foreignId('subcategoria_id')
                ->constrained('subcategorias')
                ->restrictOnDelete();

            $table->decimal('valor_compra', 10, 2);
            $table->decimal('valor_venda', 10, 2);

            $table->integer('quantidade_estoque')->default(0);
            $table->integer('estoque_minimo')->nullable();
            $table->string('unidade_medida', 20);

            $table->boolean('status')->default(true);

            $table->timestamps();

            $table->index('nome');
            // nullable + unique: no MySQL/Postgres múltiplos NULLs são permitidos
            // normalmente, então isso não impede vários produtos sem SKU/código.
            $table->unique('sku');
            $table->unique('codigo_barras');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('produtos');
    }
};