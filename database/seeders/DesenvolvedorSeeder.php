<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Usuário inicial de desenvolvimento.
 *
 *   usuário: desenvolvedor
 *   senha:   desenvolvedor
 *
 * Só roda fora de produção (APP_ENV diferente de "production"): uma
 * senha fixa e conhecida não pode existir no servidor da Kaowz.
 *
 * Pode rodar quantas vezes quiser: updateOrCreate() não duplica o
 * usuário e devolve a senha ao valor inicial, o que ajuda nos testes.
 * O Model User tem o cast 'password' => 'hashed', então a senha é
 * passada em texto puro aqui e o hash é feito automaticamente.
 */
class DesenvolvedorSeeder extends Seeder
{
    public const USUARIO = 'desenvolvedor';
    public const SENHA = 'desenvolvedor';
    public const EMAIL = 'desenvolvedor@kaowz.local';

    public function run(): void
    {
        if (app()->environment('production')) {
            $this->command?->warn('DesenvolvedorSeeder ignorado: APP_ENV=production.');

            return;
        }

        User::updateOrCreate(
            ['username' => self::USUARIO],
            [
                'name' => 'Desenvolvedor',
                'email' => self::EMAIL,
                'papel' => 'gestao',
                'password' => self::SENHA,
                'email_verified_at' => now(),
            ]
        );

        $this->command?->info('Usuário de desenvolvimento pronto: '.self::USUARIO.' / '.self::SENHA);
    }
}
