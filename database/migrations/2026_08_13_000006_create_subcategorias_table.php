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
        Schema::create('subcategorias', function (Blueprint $table) {
            $table->id();
            $table->foreignId('categoria_id')
                ->constrained('categorias')
                ->restrictOnDelete(); // trava a nível de banco também: não deixa apagar a categoria se tiver subcategoria presa nela
            $table->string('nome', 100);
            $table->text('descricao')->nullable();
            $table->boolean('status')->default(true);
            $table->timestamps();

            // Mesmo nome de subcategoria pode existir em categorias diferentes
            // (ex: "Acessórios" em Informática E em Artes), mas não duas vezes
            // dentro da mesma categoria.
            $table->unique(['categoria_id', 'nome']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('subcategorias');
    }
};