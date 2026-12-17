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
     * Cria o usuário inicial "desenvolvedor" (só fora de produção) e o
     * catálogo inicial da Kaowz tirado dos documentos (só com o catálogo vazio).
     */
    public function run(): void
    {
        $this->call([
            DesenvolvedorSeeder::class,
            CatalogoKaowzSeeder::class,
        ]);
    }
}
