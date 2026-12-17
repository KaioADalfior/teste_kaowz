<?php

namespace App\Models;

use App\Models\Concerns\ItemDeCatalogo;
use Illuminate\Database\Eloquent\Model;

class Bainha extends Model
{
    use ItemDeCatalogo;

    protected $table = 'bainhas';

    protected $fillable = ['codigo', 'nome', 'ativo'];

    protected function casts(): array
    {
        return ['ativo' => 'boolean'];
    }
}
