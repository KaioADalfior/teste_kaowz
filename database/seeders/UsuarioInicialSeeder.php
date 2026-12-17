<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Administrador inicial do servidor (EasyPanel).
 *
 * Roda a cada deploy (docker-entrypoint.sh), mas só cria o usuário uma
 * vez: se ele já existe, nada é alterado — nem a senha, que o próprio
 * usuário pode ter trocado em "Meu perfil".
 *
 * Os dados vêm das variáveis ADMIN_NAME, ADMIN_USERNAME, ADMIN_EMAIL e
 * ADMIN_PASSWORD (ver config/kaowz.php). Sem ADMIN_PASSWORD, não cria
 * ninguém: senha fixa no código não vai para o servidor.
 */
class UsuarioInicialSeeder extends Seeder
{
    public function run(): void
    {
        $dados = config('kaowz.admin_inicial');

        if (empty($dados['senha'])) {
            $this->command?->warn('UsuarioInicialSeeder: ADMIN_PASSWORD não definido; nenhum administrador criado.');

            return;
        }

        $usuario = Str::lower(trim((string) $dados['usuario'])) ?: 'admin';

        if (User::where('username', $usuario)->exists()) {
            $this->command?->info("Administrador \"{$usuario}\" já existe; nada alterado.");

            return;
        }

        User::create([
            'name' => $dados['nome'] ?: 'Administrador',
            'username' => $usuario,
            'email' => $dados['email'] ?: "{$usuario}@kaowz.local",
            'papel' => 'gestao',
            'password' => $dados['senha'],
            'email_verified_at' => now(),
        ]);

        $this->command?->info("Administrador \"{$usuario}\" criado.");
    }
}
