<?php

namespace Tests\Feature;

use App\Models\Acabamento;
use App\Models\Caixa;
use App\Models\Modelo;
use App\Models\User;
use App\Support\Catalogo;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create());
    }

    public function test_todas_as_telas_do_catalogo_abrem(): void
    {
        foreach (array_keys(Catalogo::tipos()) as $tipo) {
            $this->get(route('catalogo.index', $tipo))->assertOk();
        }
    }

    public function test_tipo_desconhecido_nao_existe(): void
    {
        $this->get('/catalogo/papelaria')->assertNotFound();
    }

    public function test_cadastra_com_codigo_em_maiusculas(): void
    {
        $this->post(route('catalogo.store', 'acabamentos'), [
            'codigo' => ' sw ',
            'nome' => 'SW',
            'ordem_lote' => 2,
        ])->assertRedirect()->assertSessionHasNoErrors();

        $this->assertDatabaseHas('acabamentos', ['codigo' => 'SW', 'ordem_lote' => 2, 'ativo' => true]);
    }

    public function test_codigo_repetido_e_recusado(): void
    {
        Acabamento::create(['codigo' => 'SW', 'nome' => 'SW']);

        $this->post(route('catalogo.store', 'acabamentos'), ['codigo' => 'sw', 'nome' => 'Outro'])
            ->assertSessionHasErrors('codigo');

        $this->assertSame(1, Acabamento::count());
    }

    public function test_codigo_com_traco_ou_espaco_e_recusado_porque_entra_no_sku(): void
    {
        $this->post(route('catalogo.store', 'modelos'), ['codigo' => 'PD-C', 'nome' => 'X'])
            ->assertSessionHasErrors('codigo');
        $this->post(route('catalogo.store', 'modelos'), ['codigo' => 'P DC', 'nome' => 'X'])
            ->assertSessionHasErrors('codigo');
    }

    public function test_modelo_com_caixa_padrao_e_non_metallic(): void
    {
        $caixa = Caixa::create(['codigo' => 'P009', 'nome' => 'Patola 0.09']);

        $this->post(route('catalogo.store', 'modelos'), [
            'codigo' => 'MIC', 'nome' => 'Micro', 'caixa_padrao_id' => $caixa->id, 'non_metallic' => '1',
        ])->assertSessionHasNoErrors();

        $modelo = Modelo::where('codigo', 'MIC')->first();
        $this->assertTrue($modelo->non_metallic);
        $this->assertSame('Patola 0.09', $modelo->caixaPadrao->nome);
    }

    public function test_edita_mantendo_o_mesmo_codigo(): void
    {
        $aco = \App\Models\Aco::create(['codigo' => 'SVK', 'nome' => 'Sandvik']);

        $this->put(route('catalogo.update', ['acos', $aco->id]), ['codigo' => 'SVK', 'nome' => 'Sandvik 14C28N'])
            ->assertSessionHasNoErrors();

        $this->assertSame('Sandvik 14C28N', $aco->fresh()->nome);
    }

    public function test_inativa_e_reativa_sem_apagar(): void
    {
        $caixa = Caixa::create(['codigo' => 'P010', 'nome' => 'Patola 0.10']);

        $this->patch(route('catalogo.alternar', ['caixas', $caixa->id]));
        $this->assertFalse($caixa->fresh()->ativo);

        $this->patch(route('catalogo.alternar', ['caixas', $caixa->id]));
        $this->assertTrue($caixa->fresh()->ativo);
        $this->assertSame(1, Caixa::count());
    }
}
