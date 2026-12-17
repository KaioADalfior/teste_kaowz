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

    public function test_so_usa_codigos_que_aparecem_nos_documentos(): void
    {
        $this->carregar();

        $codigos = collect([Caixa::class, Modelo::class, Aco::class, Acabamento::class])
            ->flatMap(fn ($m) => $m::whereNotNull('codigo')->pluck('codigo'))
            ->merge(\App\Models\Empunhadura::whereNotNull('codigo')->pluck('codigo'))
            ->sort()->values()->all();

        // Únicos códigos citados: o exemplo de SKU PDC-SVK-SW-G10.
        $this->assertSame(['G10', 'PDC', 'SVK', 'SW'], $codigos);
        $this->assertSame(2, Caixa::whereNull('codigo')->count());
    }

    public function test_nao_mexe_em_catalogo_que_ja_tem_itens(): void
    {
        Caixa::create(['codigo' => 'P1', 'nome' => 'Minha caixa']);

        $this->carregar();

        $this->assertSame(1, Caixa::count());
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
        $this->actingAs(User::factory()->create());

        $this->get(route('catalogo.index', 'acabamentos'))->assertOk()->assertSee('A confirmar');

        $acetinada = Acabamento::where('nome', 'Acetinada')->first();
        $this->put(route('catalogo.update', ['acabamentos', $acetinada->id]), ['codigo' => '', 'nome' => 'Acetinada'])
            ->assertSessionHasErrors('codigo');
    }
}
