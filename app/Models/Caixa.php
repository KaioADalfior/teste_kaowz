<?php

namespace App\Models;

use App\Models\Concerns\ItemDeCatalogo;
use Illuminate\Database\Eloquent\Model;

class Caixa extends Model
{
    use ItemDeCatalogo;

    protected $table = 'caixas';

    protected $fillable = ['codigo', 'nome', 'ativo'];

    protected function casts(): array
    {
        return ['ativo' => 'boolean'];
    }
}
