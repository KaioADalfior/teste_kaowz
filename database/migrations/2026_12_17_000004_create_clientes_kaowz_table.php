<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Clientes da Kaowz.
 *
 * - Pessoa física: CPF único, une as grafias diferentes do mesmo cliente.
 * - Marca parceira: cliente empresa, com CNPJ e razão social. Ela vende e a
 *   Kaowz produz; o envio vai para o endereço da marca e o certificado sai
 *   sem nome.
 *
 * O documento é guardado só com dígitos (11 para CPF, 14 para CNPJ). É
 * nullable porque clientes importados sem CPF vão para revisão manual.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clientes', function (Blueprint $table) {
            $table->id();
            $table->string('tipo', 20)->default('pessoa_fisica'); // pessoa_fisica | marca_parceira
            $table->string('nome', 150);                           // nome da pessoa ou nome da marca
            $table->string('razao_social', 150)->nullable();       // só marca parceira
            $table->string('documento', 14)->nullable()->unique(); // CPF ou CNPJ, só dígitos
            $table->string('telefone', 20)->nullable();
            $table->string('email', 150)->nullable();
            $table->date('data_nascimento')->nullable();

            $table->string('cep', 8)->nullable();
            $table->char('uf', 2)->nullable();
            $table->string('cidade', 100)->nullable();
            $table->string('bairro', 100)->nullable();
            $table->string('logradouro', 150)->nullable();
            $table->string('numero', 20)->nullable();
            $table->string('complemento', 100)->nullable();

            $table->text('observacoes')->nullable();
            $table->boolean('ativo')->default(true);
            $table->timestamps();

            $table->index('nome');
            $table->index('tipo');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('clientes');
    }
};
