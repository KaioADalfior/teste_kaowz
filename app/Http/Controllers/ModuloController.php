<?php

namespace App\Http\Controllers;

use App\Support\Menu;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * Janela dos módulos que ainda não foram construídos: mostra em que fase
 * do plano o módulo entra e o que os documentos pedem para ele.
 */
class ModuloController extends Controller
{
    public function show(string $id): View|RedirectResponse
    {
        $item = Menu::item($id);

        abort_if($item === null, 404);

        if ($item['pronto']) {
            return redirect($item['url']);
        }

        return view('modulos.em-desenvolvimento', [
            'item' => $item,
            'fase' => $item['fase'] ?? null,
            'nomeFase' => config('kaowz.fases.'.($item['fase'] ?? 0)),
        ]);
    }
}
