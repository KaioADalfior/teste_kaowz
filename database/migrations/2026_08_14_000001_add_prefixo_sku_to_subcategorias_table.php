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
     * Cada subcategoria passa a ter um dígito (0-9) que vira o primeiro
     * número do SKU de todo produto classificado nela — ver
     * App\Services\SkuGeradorService.
     */
    public function up(): void
    {
        Schema::table('subcategorias', function (Blueprint $table) {
            // Nullable no banco de propósito (evita depender de doctrine/dbal
            // pra um "change()"), mas a validação do SubcategoriaController
            // sempre exige um dígito 0-9 — na prática nunca fica nulo.
            $table->char('prefixo_sku', 1)->nullable()->after('nome');
        });

        // Preenche as subcategorias que já existem com um dígito provisório
        // (0-9, em sequência) só pra nada ficar nulo — o ideal é a Adriana
        // revisar/ajustar esses prefixos na tela de Subcategorias depois.
        DB::table('subcategorias')->orderBy('id')
            ->get(['id'])
            ->each(function ($subcategoria, $indice) {
                DB::table('subcategorias')
                    ->where('id', $subcategoria->id)
                    ->update(['prefixo_sku' => (string) ($indice % 10)]);
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('subcategorias', function (Blueprint $table) {
            $table->dropColumn('prefixo_sku');
        });
    }
};
