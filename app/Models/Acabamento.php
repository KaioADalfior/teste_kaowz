<?php

namespace App\Models;

use App\Models\Concerns\ItemDeCatalogo;
use Illuminate\Database\Eloquent\Model;

class Acabamento extends Model
{
    use ItemDeCatalogo;

    protected $table = 'acabamentos';

    protected $fillable = ['codigo', 'nome', 'ordem_lote', 'ativo'];

    protected function casts(): array
    {
        return ['ordem_lote' => 'integer', 'ativo' => 'boolean'];
    }
}
