<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A raiz do sistema manda quem não está logado para a tela de login.
     */
    public function test_raiz_redireciona_visitante_para_o_login(): void
    {
        $this->get('/')->assertRedirect(route('login'));
    }
}
