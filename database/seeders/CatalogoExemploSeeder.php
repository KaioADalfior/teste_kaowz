<?php

namespace Database\Seeders;

use App\Models\Acabamento;
use App\Models\Aco;
use App\Models\Caixa;
use App\Models\Empunhadura;
use App\Models\Modelo;
use Illuminate\Database\Seeder;

/**
 * Catálogo de exemplo para o ambiente local, com os valores citados nos
 * documentos da Kaowz (acabamentos na ordem do lote, Sandvik, G10, caixas
 * Patola 0.09 e 0.10, modelos Micro, Compact e Standard).
 *
 * ATENÇÃO: os códigos que não aparecem nos documentos são provisórios
 * (marcados abaixo). O catálogo de verdade vem da aba CONFIG_APP na
 * importação das planilhas. Só roda fora de produção e não duplica nada.
 */
class CatalogoExemploSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->environment('production')) {
            return;
        }

        $p009 = Caixa::firstOrCreate(['codigo' => 'P009'], ['nome' => 'Patola 0.09']);   // código provisório
        $p010 = Caixa::firstOrCreate(['codigo' => 'P010'], ['nome' => 'Patola 0.10']);   // código provisório

        Aco::firstOrCreate(['codigo' => 'SVK'], ['nome' => 'Sandvik 14C28N']);

        foreach ([
            ['ACT', 'Acetinada', 1],   // código provisório
            ['SW', 'SW', 2],
            ['BSW', 'Black SW', 3],    // código provisório
            ['TAC', 'Tactical', 4],    // código provisório
        ] as [$codigo, $nome, $ordem]) {
            Acabamento::firstOrCreate(['codigo' => $codigo], ['nome' => $nome, 'ordem_lote' => $ordem]);
        }

        Empunhadura::firstOrCreate(['codigo' => 'G10'], ['nome' => 'G10', 'material' => 'G10']);

        foreach ([
            ['MIC', 'Micro', $p009],      // código provisório
            ['CMP', 'Compact', $p009],    // código provisório
            ['STD', 'Standard', $p010],   // código provisório
        ] as [$codigo, $nome, $caixa]) {
            Modelo::firstOrCreate(['codigo' => $codigo], ['nome' => $nome, 'caixa_padrao_id' => $caixa->id]);
        }

        $this->command?->info('Catálogo de exemplo carregado (códigos provisórios: confira em Catálogo).');
    }
}
