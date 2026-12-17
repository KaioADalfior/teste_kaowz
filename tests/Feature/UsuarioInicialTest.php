<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\UsuarioInicialSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UsuarioInicialTest extends TestCase
{
    use RefreshDatabase;

    private function rodar(): void
    {
        $this->app->make(UsuarioInicialSeeder::class)->run();
    }

    public function test_sem_senha_no_ambiente_nao_cria_ninguem(): void
    {
        config(['kaowz.admin_inicial.senha' => null]);

        $this->rodar();

        $this->assertSame(0, User::count());
    }

    public function test_cria_o_administrador_uma_vez_e_nao_troca_a_senha_depois(): void
    {
        config(['kaowz.admin_inicial' => ['nome' => 'Kaio', 'usuario' => 'Kaio', 'email' => null, 'senha' => 'senha-forte-1']]);

        $this->rodar();
        $admin = User::where('username', 'kaio')->first();
        $this->assertSame('gestao', $admin->papel);
        $this->assertTrue(Hash::check('senha-forte-1', $admin->password));

        $admin->update(['password' => 'trocada-pelo-usuario']);
        config(['kaowz.admin_inicial.senha' => 'outra']);
        $this->rodar();

        $this->assertSame(1, User::count());
        $this->assertTrue(Hash::check('trocada-pelo-usuario', $admin->fresh()->password));
    }
}
