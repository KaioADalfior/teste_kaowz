<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;

/**
 * Comportamento comum aos itens do catálogo (modelo, aço, acabamento...):
 * código sempre em maiúsculas (vazio = sem código, a confirmar) e escopo
 * de itens ativos.
 */
trait ItemDeCatalogo
{
    public function setCodigoAttribute(?string $valor): void
    {
        $valor = $valor === null ? '' : mb_strtoupper(trim($valor));
        $this->attributes['codigo'] = $valor === '' ? null : $valor;
    }

    public function scopeAtivos(Builder $query): Builder
    {
        return $query->where('ativo', true);
    }
}
