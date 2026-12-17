<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Notificacao extends Model
{
    protected $table = 'notificacoes';


    protected $fillable = [
        'user_id',
        'tipo',
        'titulo',
        'mensagem',
        'entidade_tipo',
        'entidade_id',
        'lida_at',
    ];

    protected function casts(): array
    {
        return [
            'lida_at' => 'datetime',
        ];
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function scopeNaoLidas(Builder $query): Builder
    {
        return $query->whereNull('lida_at');
    }

    public function getLidaAttribute(): bool
    {
        return $this->lida_at !== null;
    }

    public function marcarComoLida(): void
    {
        if (! $this->lida_at) {
            $this->update(['lida_at' => now()]);
        }
    }

    /**
     * Link para onde a notificação deve levar ao ser clicada.
     */
    public function getUrlAttribute(): ?string
    {
        // Cada módulo da Kaowz registra aqui para onde a notificação leva
        // (lote, pedido, OS...) conforme for construído.
        return null;
    }
}
