<?php

namespace App\Models;

use App\Models\Concerns\ItemDeCatalogo;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Modelo extends Model
{
    use ItemDeCatalogo;

    protected $table = 'modelos';

    protected $fillable = ['codigo', 'nome', 'linha', 'caixa_padrao_id', 'non_metallic', 'observacoes', 'ativo'];

    protected function casts(): array
    {
        return ['non_metallic' => 'boolean', 'ativo' => 'boolean'];
    }

    /** Caixa padrão do modelo; vazio no pedido = esta caixa. */
    public function caixaPadrao(): BelongsTo
    {
        return $this->belongsTo(Caixa::class, 'caixa_padrao_id');
    }
}
