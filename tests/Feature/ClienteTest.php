<?php

namespace Tests\Feature;

use App\Models\Cliente;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClienteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create());
    }

    public function test_tela_de_clientes_abre(): void
    {
        $this->get(route('clientes.index'))->assertOk()->assertSee('Novo cliente');
    }

    public function test_cadastra_pessoa_fisica_guardando_so_digitos(): void
    {
        $this->post(route('clientes.store'), [
            'tipo' => 'pessoa_fisica',
            'nome' => 'Rafael Silva',
            'documento' => '529.982.247-25',
            'cep' => '29500-000',
            'uf' => 'es',
        ])->assertSessionHasNoErrors();

        $this->assertDatabaseHas('clientes', [
            'nome' => 'Rafael Silva', 'documento' => '52998224725', 'cep' => '29500000', 'uf' => 'ES',
        ]);
    }

    public function test_pessoa_fisica_pode_ficar_sem_cpf_para_revisao(): void
    {
        $this->post(route('clientes.store'), ['tipo' => 'pessoa_fisica', 'nome' => 'Sem CPF'])
            ->assertSessionHasNoErrors();

        $this->assertNull(Cliente::first()->documento);
    }

    public function test_cpf_invalido_e_recusado(): void
    {
        $this->post(route('clientes.store'), [
            'tipo' => 'pessoa_fisica', 'nome' => 'X', 'documento' => '529.982.247-24',
        ])->assertSessionHasErrors('documento');
    }

    public function test_cpf_repetido_e_recusado(): void
    {
        Cliente::create(['tipo' => 'pessoa_fisica', 'nome' => 'A', 'documento' => '52998224725']);

        $this->post(route('clientes.store'), [
            'tipo' => 'pessoa_fisica', 'nome' => 'B', 'documento' => '529.982.247-25',
        ])->assertSessionHasErrors('documento');
    }

    public function test_marca_parceira_exige_cnpj_e_razao_social(): void
    {
        $this->post(route('clientes.store'), ['tipo' => 'marca_parceira', 'nome' => 'Facas HQ'])
            ->assertSessionHasErrors(['documento', 'razao_social']);

        $this->post(route('clientes.store'), [
            'tipo' => 'marca_parceira', 'nome' => 'Facas HQ', 'razao_social' => 'Facas HQ Ltda',
            'documento' => '11.222.333/0001-81', 'data_nascimento' => '1990-01-01',
        ])->assertSessionHasNoErrors();

        $marca = Cliente::where('nome', 'Facas HQ')->first();
        $this->assertTrue($marca->eh_marca_parceira);
        $this->assertNull($marca->data_nascimento); // empresa não tem nascimento
    }

    public function test_marca_parceira_nao_aceita_cpf(): void
    {
        $this->post(route('clientes.store'), [
            'tipo' => 'marca_parceira', 'nome' => 'X', 'razao_social' => 'X Ltda', 'documento' => '529.982.247-25',
        ])->assertSessionHasErrors('documento');
    }

    public function test_inativa_sem_apagar(): void
    {
        $cliente = Cliente::create(['tipo' => 'pessoa_fisica', 'nome' => 'A']);

        $this->patch(route('clientes.alternar', $cliente));

        $this->assertFalse($cliente->fresh()->ativo);
        $this->assertSame(1, Cliente::count());
    }

    public function test_busca_por_cpf_com_ou_sem_mascara(): void
    {
        Cliente::create(['tipo' => 'pessoa_fisica', 'nome' => 'Rafael', 'documento' => '52998224725']);
        Cliente::create(['tipo' => 'pessoa_fisica', 'nome' => 'Outro']);

        $this->get(route('clientes.index', ['busca' => '529.982']))->assertSee('Rafael')->assertDontSee('Outro');
    }
}
