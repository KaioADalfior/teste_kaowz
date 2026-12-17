<?php

namespace App\Support;

use Illuminate\Support\Facades\Route;

/**
 * Lê a estrutura do menu em config/kaowz.php e resolve o endereço de cada
 * item: a rota da tela, quando ela existe, ou a janela do módulo em
 * desenvolvimento.
 */
class Menu
{
    public static function grupos(): array
    {
        return array_map(function (array $grupo) {
            $grupo['itens'] = array_map(fn (array $item) => static::resolver($item), $grupo['itens']);
            $grupo['prontos'] = count(array_filter($grupo['itens'], fn ($i) => $i['pronto']));

            return $grupo;
        }, config('kaowz.menu', []));
    }

    public static function item(string $id): ?array
    {
        foreach (config('kaowz.menu', []) as $grupo) {
            foreach ($grupo['itens'] as $item) {
                if ($item['id'] === $id) {
                    return static::resolver($item) + ['grupo' => $grupo['titulo']];
                }
            }
        }

        return null;
    }

    private static function resolver(array $item): array
    {
        $pronto = isset($item['rota']) && Route::has($item['rota']);

        $item['pronto'] = $pronto;
        $item['url'] = $pronto
            ? route($item['rota'], $item['parametros'] ?? [])
            : route('modulos.show', $item['id']);

        return $item;
    }
}
