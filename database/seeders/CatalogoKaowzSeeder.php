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
 * Catálogo inicial da Kaowz com os itens citados nos documentos
 * ("Reestruturação e ERP Kaowz" e "Lista de requisitos do ERP Kaowz").
 *
 * Códigos reais (do exemplo de SKU PDC-SVK-SW-G10): PDC, SVK, SW, G10.
 * Os demais códigos são FICTÍCIOS, criados só para a demonstração;
 * a Kaowz deve trocá-los pelos oficiais na tela do catálogo.
 *
 * Roda em todo deploy (docker-entrypoint.sh) e no banco local:
 * - catálogo vazio: carrega tudo;
 * - catálogo já carregado: só preenche os códigos fictícios dos itens
 *   que ainda estão sem código. Nada que foi editado na tela é alterado.
 */
class CatalogoKaowzSeeder extends Seeder
{
    /** Códigos fictícios por tabela e nome do item. */
    public const CODIGOS_FICTICIOS = [
        Caixa::class => ['Patola 0.09' => 'P09', 'Patola 0.10' => 'P10'],
        Acabamento::class => ['Acetinada' => 'ACT', 'Black SW' => 'BSW', 'Tactical' => 'TAC'],
        Bainha::class => ['Kydex' => 'KYD', 'Couro' => 'COU'],
        Modelo::class => [
            'Micro' => 'MIC', 'Compact' => 'CMP', 'Standard' => 'STD', 'EDC Mini' => 'EDC',
            'K-1' => 'K1', 'K2' => 'K2', 'K5' => 'K5',
        ],
    ];

    private function codigo(string $model, string $nome): ?string
    {
        return self::CODIGOS_FICTICIOS[$model][$nome] ?? null;
    }

    private function preencherCodigosFaltantes(): void
    {
        $preenchidos = 0;

        foreach (self::CODIGOS_FICTICIOS as $model => $codigos) {
            foreach ($codigos as $nome => $codigo) {
                if ($model::where('codigo', $codigo)->exists()) {
                    continue;
                }
                $item = $model::where('nome', $nome)->whereNull('codigo')->first();
                if ($item) {
                    $item->update(['codigo' => $codigo]);
                    $preenchidos++;
                }
            }
        }

        $this->command?->info("Catálogo já tem itens; {$preenchidos} código(s) fictício(s) preenchido(s).");
    }

    public function run(): void
    {
        $tabelas = [Caixa::class, Modelo::class, Aco::class, Acabamento::class, Empunhadura::class, Bainha::class, CorBainha::class];

        foreach ($tabelas as $model) {
            if ($model::query()->exists()) {
                $this->preencherCodigosFaltantes();

                return;
            }
        }

        // Caixas — "Micro e Compact usam Patola 0.09; Standard usa Patola 0.10".
        $patola009 = Caixa::create(['codigo' => $this->codigo(Caixa::class, 'Patola 0.09'), 'nome' => 'Patola 0.09']);
        $patola010 = Caixa::create(['codigo' => $this->codigo(Caixa::class, 'Patola 0.10'), 'nome' => 'Patola 0.10']);

        // Aço — exemplo de SKU PDC-SVK-SW-G10 e a tabela de apelidos (Sandvik, Sandvik 14c28n).
        Aco::create(['codigo' => 'SVK', 'nome' => 'Sandvik 14C28N']);

        // Acabamentos — ordem de numeração no fechamento do lote: Acetinada, SW, Black SW, Tactical.
        Acabamento::create(['codigo' => $this->codigo(Acabamento::class, 'Acetinada'), 'nome' => 'Acetinada', 'ordem_lote' => 1]);
        Acabamento::create(['codigo' => 'SW', 'nome' => 'SW', 'ordem_lote' => 2]);
        Acabamento::create(['codigo' => $this->codigo(Acabamento::class, 'Black SW'), 'nome' => 'Black SW', 'ordem_lote' => 3]);
        Acabamento::create(['codigo' => $this->codigo(Acabamento::class, 'Tactical'), 'nome' => 'Tactical', 'ordem_lote' => 4]);

        // Empunhadura — exemplo de SKU PDC-SVK-SW-G10.
        Empunhadura::create(['codigo' => 'G10', 'nome' => 'G10', 'material' => 'G10']);

        // Bainhas — a ficha técnica cita "kydex ou couro" como material da bainha.
        Bainha::create(['codigo' => $this->codigo(Bainha::class, 'Kydex'), 'nome' => 'Kydex']);
        Bainha::create(['codigo' => $this->codigo(Bainha::class, 'Couro'), 'nome' => 'Couro']);

        // Modelos.
        Modelo::create(['codigo' => $this->codigo(Modelo::class, 'Micro'), 'nome' => 'Micro', 'caixa_padrao_id' => $patola009->id]);
        Modelo::create(['codigo' => $this->codigo(Modelo::class, 'Compact'), 'nome' => 'Compact', 'caixa_padrao_id' => $patola009->id]);
        Modelo::create(['codigo' => $this->codigo(Modelo::class, 'Standard'), 'nome' => 'Standard', 'caixa_padrao_id' => $patola010->id]);
        Modelo::create(['codigo' => $this->codigo(Modelo::class, 'EDC Mini'), 'nome' => 'EDC Mini',
            'observacoes' => 'Citado no exemplo de faca "EDC Mini Svk SW (G10)". Código fictício; confirmar código e caixa padrão.']);
        Modelo::create(['codigo' => 'PDC', 'nome' => 'PDC',
            'observacoes' => 'Código do exemplo de SKU PDC-SVK-SW-G10. Confirmar o nome do modelo.']);

        foreach (['K-1', 'K2', 'K5'] as $canivete) {
            Modelo::create(['codigo' => $this->codigo(Modelo::class, $canivete), 'nome' => $canivete, 'linha' => 'Canivete',
                'observacoes' => 'Canivete de terceiro. Definir a política: em estoque (com mínimo) ou sob encomenda.']);
        }

        $this->command?->info('Catálogo inicial da Kaowz carregado (códigos fictícios onde o documento não traz).');
    }
}
