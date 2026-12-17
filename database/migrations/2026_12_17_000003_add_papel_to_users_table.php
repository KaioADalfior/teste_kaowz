<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Papel (setor) de cada usuário. As regras de acesso de cada tela vão
 * depender dele (Lista de requisitos, "Acesso, segurança e LGPD").
 * Valores possíveis em App\Models\User::PAPEIS.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('papel', 30)->default('gestao')->after('email');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('papel');
        });
    }
};
