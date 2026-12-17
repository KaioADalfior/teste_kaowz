<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\BuscaController;
use App\Http\Controllers\CatalogoController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ModuloController;
use App\Http\Controllers\NotificacaoController;
use App\Http\Controllers\PerfilController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route(auth()->check() ? 'dashboard' : 'login'));

// Visitante
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');
});

// Equipe autenticada
Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

    // Painel (a área de trabalho onde as janelas abrem)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Busca do topo
    Route::get('/busca', [BuscaController::class, 'index'])->name('busca');

    // Módulos ainda em construção: janela com a fase e os requisitos
    Route::get('/modulos/{id}', [ModuloController::class, 'show'])->name('modulos.show');

    // Catálogo: modelos, aços, acabamentos, empunhaduras, bainhas, cores de bainha e caixas
    Route::prefix('catalogo/{tipo}')->name('catalogo.')
        ->whereIn('tipo', ['modelos', 'acos', 'acabamentos', 'empunhaduras', 'bainhas', 'cores-bainha', 'caixas'])
        ->group(function () {
            Route::get('/', [CatalogoController::class, 'index'])->name('index');
            Route::post('/', [CatalogoController::class, 'store'])->name('store');
            Route::put('/{id}', [CatalogoController::class, 'update'])->whereNumber('id')->name('update');
            Route::patch('/{id}/alternar', [CatalogoController::class, 'alternar'])->whereNumber('id')->name('alternar');
        });

    // Clientes e marcas parceiras
    Route::get('/clientes', [ClienteController::class, 'index'])->name('clientes.index');
    Route::post('/clientes', [ClienteController::class, 'store'])->name('clientes.store');
    Route::put('/clientes/{cliente}', [ClienteController::class, 'update'])->name('clientes.update');
    Route::patch('/clientes/{cliente}/alternar', [ClienteController::class, 'alternar'])->name('clientes.alternar');

    // Notificações
    Route::get('/notificacoes', [NotificacaoController::class, 'index'])->name('notificacoes.index');
    Route::get('/notificacoes/{notificacao}/abrir', [NotificacaoController::class, 'abrir'])->name('notificacoes.abrir');
    Route::patch('/notificacoes/marcar-todas', [NotificacaoController::class, 'marcarTodasLidas'])->name('notificacoes.marcar-todas');

    // Perfil do usuário logado
    Route::get('/perfil', [PerfilController::class, 'index'])->name('perfil.index');
    Route::put('/perfil', [PerfilController::class, 'update'])->name('perfil.update');
    Route::put('/perfil/senha', [PerfilController::class, 'atualizarSenha'])->name('perfil.senha');
});
