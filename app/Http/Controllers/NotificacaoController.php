<?php

namespace App\Http\Controllers;

use App\Models\Notificacao;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class NotificacaoController extends Controller
{
    /**
     * Página completa de notificações.
     *
     * Abrir esta página é o que efetivamente "lê" as notificações — por
     * isso todas as não lidas são marcadas como lidas aqui. O dropdown do
     * sino, por outro lado, nunca marca nada como lido sozinho.
     */
    public function index(): View
    {
        $notificacoes = Notificacao::latest()->paginate(20);

        Notificacao::naoLidas()->update(['lida_at' => now()]);

        return view('notificacoes.index', [
            'notificacoes' => $notificacoes,
        ]);
    }

    /**
     * Marca uma notificação específica como lida e redireciona para o
     * registro relacionado (produto/estoque), quando existir.
     */
    public function abrir(Notificacao $notificacao): RedirectResponse
    {
        $notificacao->marcarComoLida();

        return redirect($notificacao->url ?? route('notificacoes.index'));
    }

    public function marcarTodasLidas(): RedirectResponse
    {
        Notificacao::naoLidas()->update(['lida_at' => now()]);

        return back();
    }
}
