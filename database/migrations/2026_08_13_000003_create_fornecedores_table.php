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
        Schema::create('fornecedores', function (Blueprint $table) {
            $table->id();

            // 'juridica' (CNPJ) ou 'fisica' (CPF) — fornecedor autônomo/MEI
            $table->string('tipo_pessoa', 10);
            $table->string('documento', 18)->unique();

            $table->string('razao_social', 150);
            $table->string('nome_fantasia', 150)->nullable();
            $table->string('inscricao_estadual', 20)->nullable();

            $table->string('contato_nome', 150)->nullable();
            $table->string('telefone', 20);
            $table->string('email', 150)->nullable();

            $table->string('cep', 9)->nullable();
            $table->string('rua', 150)->nullable();
            $table->string('numero', 20)->nullable();
            $table->string('bairro', 100)->nullable();
            $table->string('cidade', 100)->nullable();
            $table->string('estado', 2)->nullable();
            $table->string('referencia', 150)->nullable();

            $table->text('observacoes')->nullable();
            $table->boolean('ativo')->default(true);

            $table->timestamps();

            $table->index('razao_social');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fornecedores');
    }
};