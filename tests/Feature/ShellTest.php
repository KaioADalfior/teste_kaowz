<?php

namespace Tests\Feature;

use App\Models\Cliente;
use App\Models\User;
use App\Support\Menu;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShellTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create(['name' => 'Kaio Dalfior']));
    }

    public function test_painel_mostra_o_menu_da_kaowz_sem_papelaria(): void
    {
        $resposta = $this->get(route('dashboard'))->assertOk();

        foreach (config('kaowz.menu') as $grupo) {
            $resposta->assertSee($grupo['titulo']);
        }

        $resposta->assertDontSee('Papelaria')->assertDontSee('PDV');
    }

    public function test_todo_item_do_menu_abre_uma_janela(): void
    {
        foreach (Menu::grupos() as $grupo) {
            foreach ($grupo['itens'] as $item) {
                $this->get($item['url'])->assertOk();
            }
        }
    }

    public function test_modulo_em_desenvolvimento_mostra_fase_e_requisitos(): void
    {
        $this->get(route('modulos.show', 'lotes'))
            ->assertOk()
            ->assertSee('fase 2')
            ->assertSee('capacidade de 45 facas');
    }

    public function test_modulo_pronto_redireciona_para_a_tela(): void
    {
        $this->get(route('modulos.show', 'clientes'))->assertRedirect(route('clientes.index'));
    }

    public function test_modulo_inexistente(): void
    {
        $this->get(route('modulos.show', 'pdv'))->assertNotFound();
    }

    public function test_busca_encontra_cliente_e_tela(): void
    {
        Cliente::create(['tipo' => 'pessoa_fisica', 'nome' => 'Rafael Lotes']);

        $this->get(route('busca', ['q' => 'lotes']))
            ->assertOk()
            ->assertSee('Rafael Lotes')
            ->assertSee('Lotes e produção');
    }

    public function test_telas_podem_abrir_em_janela_do_proprio_sistema(): void
    {
        $this->get(route('clientes.index'))->assertHeader('X-Frame-Options', 'SAMEORIGIN');
    }

    public function test_rotas_da_papelaria_nao_existem_mais(): void
    {
        foreach (['/pdv', '/vendas', '/pedidos', '/financeiro', '/produtos', '/estoque', '/marcas', '/categorias'] as $url) {
            $this->get($url)->assertNotFound();
        }
    }
}
