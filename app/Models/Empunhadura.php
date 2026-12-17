<?php

namespace App\Models;

use App\Models\Concerns\ItemDeCatalogo;
use Illuminate\Database\Eloquent\Model;

class Empunhadura extends Model
{
    use ItemDeCatalogo;

    protected $table = 'empunhaduras';

    protected $fillable = ['codigo', 'nome', 'material', 'ativo'];

    protected function casts(): array
    {
        return ['ativo' => 'boolean'];
    }
}
