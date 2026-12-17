<?php

namespace App\Support;

use App\Models\Acabamento;
use App\Models\Aco;
use App\Models\Bainha;
use App\Models\Caixa;
use App\Models\CorBainha;
use App\Models\Empunhadura;
use App\Models\Modelo;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

/**
 * Registro dos cadastros do catálogo. Uma tela e um controller atendem
 * os sete: cada tipo descreve aqui o model, os textos e os campos extras.
 *
 * Campos extras: ['nome' => [rotulo, tipo, ajuda?, regras]]
 * tipos de campo: texto, numero, caixa (select de caixas), sim_nao, texto_longo
 */
class Catalogo
{
    public static function tipos(): array
    {
        return [
            'modelos' => [
                'model' => Modelo::class,
                'titulo' => 'Modelos',
                'singular' => 'modelo',
                'no_sku' => true,
                'descricao' => 'O modelo é o produto no Shopify. O código entra no início do SKU.',
                'exemplo_codigo' => 'PDC',
                'campos' => [
                    'linha' => ['Linha', 'texto', 'Ex.: EDC, Hunting, Tactical.', ['nullable', 'string', 'max:60']],
                    'caixa_padrao_id' => ['Caixa padrão', 'caixa', 'Usada quando o pedido não informa a caixa.', ['nullable', 'integer', 'exists:caixas,id']],
                    'non_metallic' => ['Non Metallic', 'sim_nao', 'Modelo sem partes metálicas.', ['boolean']],
                    'observacoes' => ['Observações', 'texto_longo', null, ['nullable', 'string', 'max:2000']],
                ],
            ],
            'acos' => [
                'model' => Aco::class,
                'titulo' => 'Aços',
                'singular' => 'aço',
                'no_sku' => true,
                'descricao' => 'Opção "aço" da variante no Shopify. O código é a segunda parte do SKU.',
                'exemplo_codigo' => 'SVK',
                'campos' => [],
            ],
            'acabamentos' => [
                'model' => Acabamento::class,
                'titulo' => 'Acabamentos',
                'singular' => 'acabamento',
                'no_sku' => true,
                'descricao' => 'Opção "acabamento" da variante. A ordem define a numeração das facas no fechamento do lote.',
                'exemplo_codigo' => 'SW',
                'campos' => [
                    'ordem_lote' => ['Ordem no lote', 'numero', 'Hoje: Acetinada 1, SW 2, Black SW 3, Tactical 4.', ['nullable', 'integer', 'min:1', 'max:99']],
                ],
            ],
            'empunhaduras' => [
                'model' => Empunhadura::class,
                'titulo' => 'Empunhaduras',
                'singular' => 'empunhadura',
                'no_sku' => true,
                'descricao' => 'Opção "empunhadura" da variante. O código fecha o SKU.',
                'exemplo_codigo' => 'G10',
                'campos' => [
                    'material' => ['Material', 'texto', 'Usado no plano de corte de empunhadura.', ['nullable', 'string', 'max:60']],
                ],
            ],
            'bainhas' => [
                'model' => Bainha::class,
                'titulo' => 'Bainhas',
                'singular' => 'bainha',
                'no_sku' => false,
                'descricao' => 'Tipo de bainha. Vai no pedido como adicional com preço e SKU próprio.',
                'exemplo_codigo' => 'KYD',
                'campos' => [],
            ],
            'cores-bainha' => [
                'model' => CorBainha::class,
                'titulo' => 'Cores de bainha',
                'singular' => 'cor de bainha',
                'no_sku' => false,
                'descricao' => 'Cor da bainha, em campo próprio no pedido.',
                'exemplo_codigo' => 'PRT',
                'campos' => [],
            ],
            'caixas' => [
                'model' => Caixa::class,
                'titulo' => 'Caixas',
                'singular' => 'caixa',
                'no_sku' => false,
                'descricao' => 'Caixas da faca. Cada modelo tem uma caixa padrão.',
                'exemplo_codigo' => 'P009',
                'campos' => [],
            ],
        ];
    }

    public static function tipo(string $slug): array
    {
        $tipos = static::tipos();

        if (! isset($tipos[$slug])) {
            throw new NotFoundHttpException("Cadastro de catálogo desconhecido: {$slug}");
        }

        return $tipos[$slug] + ['slug' => $slug];
    }

    /**
     * Regras de validação do formulário de um tipo.
     */
    public static function regras(array $tipo, ?int $ignorarId = null): array
    {
        $tabela = (new $tipo['model'])->getTable();

        $regras = [
            // Código entra no SKU: só letras e números, sem espaço.
            'codigo' => ['required', 'string', 'max:12', 'regex:/^[A-Za-z0-9]+$/',
                Rule::unique($tabela, 'codigo')->ignore($ignorarId)],
            'nome' => ['required', 'string', 'max:100'],
        ];

        foreach ($tipo['campos'] as $campo => [, , , $regrasCampo]) {
            $regras[$campo] = $regrasCampo;
        }

        return $regras;
    }
}
