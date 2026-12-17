<?php

namespace App\Providers;

use App\Http\Controllers\BuscaController;
use App\Models\Notificacao;
use App\Support\Menu;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Menu lateral, busca do topo e contador de notificações do shell.
        View::composer('layouts.app', function ($view) {
            $view->with([
                'menuGrupos' => Menu::grupos(),
                'escoposBusca' => BuscaController::ESCOPOS,
                'notificacoesNaoLidas' => auth()->check() ? Notificacao::naoLidas()->count() : 0,
            ]);
        });
    }
}
