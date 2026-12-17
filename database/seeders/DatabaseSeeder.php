<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Popula o banco do ambiente local (XAMPP).
     *
     * Cria o usuário inicial "desenvolvedor" e um catálogo de exemplo
     * para testes. Os dois só rodam fora de produção.
     */
    public function run(): void
    {
        $this->call([
            DesenvolvedorSeeder::class,
            CatalogoExemploSeeder::class,
        ]);
    }
}
