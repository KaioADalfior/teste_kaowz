<?php

namespace Tests\Feature;

use App\Models\Acabamento;
use App\Models\Aco;
use App\Models\Bainha;
use App\Models\Caixa;
use App\Models\Modelo;
use App\Models\User;
use Database\Seeders\CatalogoKaowzSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogoKaowzSeederTest extends TestCase
{
    use RefreshDatabase;

    private function carregar(): void
    {
        $this->app->make(CatalogoKaowzSeeder::class)->run();
    }

    public function test_carrega_so_o_que_esta_nos_documentos(): void
    {
        $this->carregar();

        $this->assertSame(['Acetinada', 'SW', 'Black SW', 'Tactical'],
            Acabamento::orderBy('ordem_lote')->pluck('nome')->all());
        $this->assertSame('SVK', Aco::where('nome', 'Sandvik 14C28N')->value('codigo'));
        $this->assertSame(['Couro', 'Kydex'], Bainha::orderBy('nome')->pluck('nome')->all());
        $this->assertSame('Patola 0.09', Modelo::where('nome', 'Micro')->first()->caixaPadrao->nome);
        $this->assertSame('Patola 0.10', Modelo::where('nome', 'Standard')->first()->caixaPadrao->nome);
    }

    public function test_todo_item_carregado_tem_codigo(): void
    {
        $this->carregar();

        foreach ([Caixa::class, Modelo::class, Aco::class, Acabamento::class, Bainha::class, \App\Models\Empunhadura::class] as $model) {
            $this->assertSame(0, $model::whereNull('codigo')->count(), $model);
        }
        // Códigos reais do exemplo de SKU PDC-SVK-SW-G10 continuam os mesmos.
        $this->assertSame('PDC', Modelo::where('nome', 'PDC')->value('codigo'));
        $this->assertSame('SW', Acabamento::where('nome', 'SW')->value('codigo'));
        $this->assertSame('P09', Caixa::where('nome', 'Patola 0.09')->value('codigo'));
    }

    public function test_preenche_codigo_que_ficou_vazio_sem_mexer_no_resto(): void
    {
        $this->carregar();
        Acabamento::where('nome', 'Tactical')->update(['codigo' => null]);
        Acabamento::where('nome', 'Acetinada')->update(['codigo' => 'ACX']);

        $this->carregar();

        $this->assertSame('TAC', Acabamento::where('nome', 'Tactical')->value('codigo'));
        $this->assertSame('ACX', Acabamento::where('nome', 'Acetinada')->value('codigo'));
    }

    public function test_nao_mexe_em_catalogo_que_ja_tem_itens(): void
    {
        Caixa::create(['codigo' => 'P1', 'nome' => 'Minha caixa']);

        $this->carregar();

        $this->assertSame(1, Caixa::count());
        $this->assertSame('P1', Caixa::first()->codigo);
        $this->assertSame(0, Modelo::count());
    }

    public function test_rodar_de_novo_nao_duplica(): void
    {
        $this->carregar();
        $total = Modelo::count();

        $this->carregar();

        $this->assertSame($total, Modelo::count());
    }

    public function test_item_sem_codigo_aparece_como_a_confirmar_e_exige_codigo_ao_salvar(): void
    {
        $this->carregar();
        Acabamento::where('nome', 'Acetinada')->update(['codigo' => null]);
        $this->actingAs(User::factory()->create());

        $this->get(route('catalogo.index', 'acabamentos'))->assertOk()->assertSee('A confirmar');

        $acetinada = Acabamento::where('nome', 'Acetinada')->first();
        $this->put(route('catalogo.update', ['acabamentos', $acetinada->id]), ['codigo' => '', 'nome' => 'Acetinada'])
            ->assertSessionHasErrors('codigo');
    }
}
