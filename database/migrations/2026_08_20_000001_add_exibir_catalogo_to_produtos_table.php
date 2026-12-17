<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Controla se o produto aparece no catálogo público (site separado,
     * que lê os produtos direto do banco — ver ProdutoRepositorio no
     * projeto do catálogo). Default true: produtos já cadastrados
     * continuam aparecendo normalmente depois desta migration, sem
     * "sumir" do catálogo sem ninguém ter decidido isso.
     */
    public function up(): void
    {
        Schema::table('produtos', function (Blueprint $table) {
            $table->boolean('exibir_catalogo')->default(true)->after('status');
        });
    }

    public function down(): void
    {
        Schema::table('produtos', function (Blueprint $table) {
            $table->dropColumn('exibir_catalogo');
        });
    }
};
