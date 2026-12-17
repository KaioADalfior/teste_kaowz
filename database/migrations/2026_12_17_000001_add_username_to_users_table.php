<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Adiciona o nome de usuário (login) aos usuários.
 *
 * O login passa a aceitar o nome de usuário OU o e-mail. A coluna é
 * nullable para não quebrar usuários que já existem só com e-mail; o
 * índice unique permite vários NULLs no MySQL/MariaDB e no SQLite.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('username', 50)->nullable()->unique()->after('name');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['username']);
            $table->dropColumn('username');
        });
    }
};
