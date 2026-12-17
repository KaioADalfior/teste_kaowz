<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Database\Seeders\DesenvolvedorSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        RateLimiter::clear('desenvolvedor|127.0.0.1');
        $this->seed(DesenvolvedorSeeder::class);
    }

    public function test_tela_de_login_abre_com_o_campo_de_usuario(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Usuário ou e-mail')
            ->assertSee('name="login"', false);
    }

    public function test_desenvolvedor_entra_com_usuario_e_senha_iniciais(): void
    {
        $this->post(route('login.store'), [
            'login' => 'desenvolvedor',
            'password' => 'desenvolvedor',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs(User::where('username', 'desenvolvedor')->first());
    }

    public function test_desenvolvedor_tambem_entra_pelo_email(): void
    {
        $this->post(route('login.store'), [
            'login' => DesenvolvedorSeeder::EMAIL,
            'password' => 'desenvolvedor',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticated();
    }

    public function test_senha_errada_nao_entra(): void
    {
        $this->from(route('login'))
            ->post(route('login.store'), [
                'login' => 'desenvolvedor',
                'password' => 'senha-errada',
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('login');

        $this->assertGuest();
    }

    public function test_usuario_inexistente_nao_entra(): void
    {
        $this->post(route('login.store'), [
            'login' => 'ninguem',
            'password' => 'desenvolvedor',
        ])->assertSessionHasErrors('login');

        $this->assertGuest();
    }

    public function test_bloqueia_apos_tres_tentativas_erradas(): void
    {
        foreach (range(1, 3) as $tentativa) {
            $this->post(route('login.store'), ['login' => 'desenvolvedor', 'password' => 'errada']);
        }

        // Mesmo com a senha certa, a quarta tentativa fica bloqueada.
        $this->post(route('login.store'), [
            'login' => 'desenvolvedor',
            'password' => 'desenvolvedor',
        ])->assertSessionHasErrors(['login' => 'Muitas tentativas de login. Tente novamente em 15 minuto(s).']);

        $this->assertGuest();
    }

    public function test_paginas_internas_exigem_login(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
    }

    public function test_logout_encerra_a_sessao(): void
    {
        $usuario = User::where('username', 'desenvolvedor')->first();

        $this->actingAs($usuario)
            ->post(route('logout'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_seeder_pode_rodar_de_novo_sem_duplicar_e_volta_a_senha_inicial(): void
    {
        User::where('username', 'desenvolvedor')->first()->update(['password' => 'outra-senha']);

        $this->seed(DesenvolvedorSeeder::class);

        $this->assertSame(1, User::where('username', 'desenvolvedor')->count());

        $this->post(route('login.store'), [
            'login' => 'desenvolvedor',
            'password' => 'desenvolvedor',
        ])->assertRedirect(route('dashboard'));
    }

    public function test_seeder_nao_cria_usuario_em_producao(): void
    {
        User::query()->delete();
        $this->app['env'] = 'production';

        // Chama o seeder direto: o "db:seed" do artisan pediria confirmação em produção.
        $this->app->make(DesenvolvedorSeeder::class)->run();

        $this->assertSame(0, User::count());
    }
}
