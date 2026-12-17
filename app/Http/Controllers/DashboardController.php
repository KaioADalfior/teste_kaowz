<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Modelo;
use App\Models\Notificacao;
use App\Models\User;
use App\Support\Catalogo;
use App\Support\Menu;
use Illuminate\View\View;

/**
 * Painel principal. Mostra o que já pode ser contado no ERP; os
 * indicadores de produção, expedição, estoque e pós-venda aparecem com a
 * fase em que passam a ter dados.
 */
class DashboardController extends Controller
{
    public function index(): View
    {
        $catalogo = collect(Catalogo::tipos())->map(fn ($tipo, $slug) => [
            'slug' => $slug,
            'titulo' => $tipo['titulo'],
            'ativos' => $tipo['model']::where('ativo', true)->count(),
        ]);

        $clientes = [
            'pessoa_fisica' => Cliente::where('ativo', true)->where('tipo', Cliente::PESSOA_FISICA)->count(),
            'marca_parceira' => Cliente::where('ativo', true)->where('tipo', Cliente::MARCA_PARCEIRA)->count(),
            'sem_documento' => Cliente::where('ativo', true)->whereNull('documento')->count(),
        ];

        $grupos = Menu::grupos();
        $telasTotal = collect($grupos)->sum(fn ($g) => count($g['itens']));
        $telasProntas = collect($grupos)->sum('prontos');

        return view('dashboard', [
            'catalogo' => $catalogo,
            'clientes' => $clientes,
            'modelosSemCaixa' => Modelo::where('ativo', true)->whereNull('caixa_padrao_id')->count(),
            'catalogoSemCodigo' => collect(Catalogo::tipos())->sum(fn ($tipo) => $tipo['model']::where('ativo', true)->whereNull('codigo')->count()),
            'usuarios' => User::count(),
            'notificacoesAbertas' => Notificacao::naoLidas()->count(),
            'grupos' => $grupos,
            'telasTotal' => $telasTotal,
            'telasProntas' => $telasProntas,
            'fases' => config('kaowz.fases'),
        ]);
    }
}
