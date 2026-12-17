<?php

namespace Database\Seeders;

use App\Models\Acabamento;
use App\Models\Aco;
use App\Models\Bainha;
use App\Models\Caixa;
use App\Models\CorBainha;
use App\Models\Empunhadura;
use App\Models\Modelo;
use Illuminate\Database\Seeder;

/**
 * Catálogo inicial da Kaowz, só com o que está nos documentos
 * ("Reestruturação e ERP Kaowz" e "Lista de requisitos do ERP Kaowz").
 *
 * Onde o documento não traz o código do SKU, o item entra sem código e
 * aparece como "código a confirmar" na tela. Nada é inventado.
 *
 * Roda em todo deploy (docker-entrypoint.sh) e no banco local, mas só
 * carrega quando o catálogo está totalmente vazio: depois disso, quem
 * manda é o que for editado na tela.
 */
class CatalogoKaowzSeeder extends Seeder
{
    public function run(): void
    {
        $tabelas = [Caixa::class, Modelo::class, Aco::class, Acabamento::class, Empunhadura::class, Bainha::class, CorBainha::class];

        foreach ($tabelas as $model) {
            if ($model::query()->exists()) {
                $this->command?->info('Catálogo já tem itens; carga inicial ignorada.');

                return;
            }
        }

        // Caixas — "Micro e Compact usam Patola 0.09; Standard usa Patola 0.10".
        $patola009 = Caixa::create(['codigo' => null, 'nome' => 'Patola 0.09']);
        $patola010 = Caixa::create(['codigo' => null, 'nome' => 'Patola 0.10']);

        // Aço — exemplo de SKU PDC-SVK-SW-G10 e a tabela de apelidos (Sandvik, Sandvik 14c28n).
        Aco::create(['codigo' => 'SVK', 'nome' => 'Sandvik 14C28N']);

        // Acabamentos — ordem de numeração no fechamento do lote: Acetinada, SW, Black SW, Tactical.
        Acabamento::create(['codigo' => null, 'nome' => 'Acetinada', 'ordem_lote' => 1]);
        Acabamento::create(['codigo' => 'SW', 'nome' => 'SW', 'ordem_lote' => 2]);
        Acabamento::create(['codigo' => null, 'nome' => 'Black SW', 'ordem_lote' => 3]);
        Acabamento::create(['codigo' => null, 'nome' => 'Tactical', 'ordem_lote' => 4]);

        // Empunhadura — exemplo de SKU PDC-SVK-SW-G10.
        Empunhadura::create(['codigo' => 'G10', 'nome' => 'G10', 'material' => 'G10']);

        // Bainhas — a ficha técnica cita "kydex ou couro" como material da bainha.
        Bainha::create(['codigo' => null, 'nome' => 'Kydex']);
        Bainha::create(['codigo' => null, 'nome' => 'Couro']);

        // Modelos.
        Modelo::create(['codigo' => null, 'nome' => 'Micro', 'caixa_padrao_id' => $patola009->id]);
        Modelo::create(['codigo' => null, 'nome' => 'Compact', 'caixa_padrao_id' => $patola009->id]);
        Modelo::create(['codigo' => null, 'nome' => 'Standard', 'caixa_padrao_id' => $patola010->id]);
        Modelo::create(['codigo' => null, 'nome' => 'EDC Mini',
            'observacoes' => 'Citado no exemplo de faca "EDC Mini Svk SW (G10)". Confirmar código e caixa padrão.']);
        Modelo::create(['codigo' => 'PDC', 'nome' => 'PDC',
            'observacoes' => 'Código do exemplo de SKU PDC-SVK-SW-G10. Confirmar o nome do modelo.']);

        foreach (['K-1', 'K2', 'K5'] as $canivete) {
            Modelo::create(['codigo' => null, 'nome' => $canivete, 'linha' => 'Canivete',
                'observacoes' => 'Canivete de terceiro. Definir a política: em estoque (com mínimo) ou sob encomenda.']);
        }

        $this->command?->info('Catálogo inicial da Kaowz carregado a partir dos documentos.');
    }
}
