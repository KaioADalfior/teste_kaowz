<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Support\Catalogo;
use App\Support\Documento;
use App\Support\Menu;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Busca do topo. Procura em clientes, no catálogo e nas telas do menu.
 * Pedidos e facas entram aqui quando os módulos existirem.
 */
class BuscaController extends Controller
{
    public const ESCOPOS = [
        'todos' => 'Todos',
        'clientes' => 'Clientes',
        'catalogo' => 'Catálogo',
        'telas' => 'Telas',
    ];

    public function index(Request $request): View
    {
        $termo = trim((string) $request->query('q', ''));
        $escopo = array_key_exists($request->query('escopo'), self::ESCOPOS) ? $request->query('escopo') : 'todos';
        $resultados = ['clientes' => collect(), 'catalogo' => collect(), 'telas' => collect()];

        if (mb_strlen($termo) >= 2) {
            if (in_array($escopo, ['todos', 'clientes'])) {
                $digitos = Documento::digitos($termo);
                $resultados['clientes'] = Cliente::query()
                    ->where(function ($q) use ($termo, $digitos) {
                        $q->where('nome', 'like', "%{$termo}%")
                            ->orWhere('razao_social', 'like', "%{$termo}%")
                            ->orWhere('email', 'like', "%{$termo}%");
                        if ($digitos !== '') {
                            $q->orWhere('documento', 'like', "%{$digitos}%");
                        }
                    })
                    ->orderBy('nome')->limit(30)->get();
            }

            if (in_array($escopo, ['todos', 'catalogo'])) {
                foreach (Catalogo::tipos() as $slug => $tipo) {
                    $tipo['model']::query()
                        ->where(fn ($q) => $q->where('codigo', 'like', "%{$termo}%")->orWhere('nome', 'like', "%{$termo}%"))
                        ->orderBy('nome')->limit(15)->get()
                        ->each(fn ($item) => $resultados['catalogo']->push([
                            'tipo' => $tipo['titulo'], 'slug' => $slug, 'item' => $item,
                        ]));
                }
            }

            if (in_array($escopo, ['todos', 'telas'])) {
                $alvo = mb_strtolower($termo);
                foreach (Menu::grupos() as $grupo) {
                    foreach ($grupo['itens'] as $item) {
                        if (str_contains(mb_strtolower($item['titulo'].' '.$grupo['titulo']), $alvo)) {
                            $resultados['telas']->push($item + ['grupo' => $grupo['titulo']]);
                        }
                    }
                }
            }
        }

        return view('busca.index', [
            'termo' => $termo,
            'escopo' => $escopo,
            'resultados' => $resultados,
            'total' => collect($resultados)->sum->count(),
        ]);
    }
}
