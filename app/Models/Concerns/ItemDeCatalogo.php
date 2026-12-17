<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;

/**
 * Comportamento comum aos itens do catálogo (modelo, aço, acabamento...):
 * código sempre em maiúsculas e escopo de itens ativos.
 */
trait ItemDeCatalogo
{
    public function setCodigoAttribute(?string $valor): void
    {
        $this->attributes['codigo'] = $valor === null ? null : mb_strtoupper(trim($valor));
    }

    public function scopeAtivos(Builder $query): Builder
    {
        return $query->where('ativo', true);
    }
}
