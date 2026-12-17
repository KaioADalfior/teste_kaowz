<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;

#[Fillable(['name', 'username', 'email', 'papel', 'password', 'email_verified_at', 'foto'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * URL pública da foto de perfil (mesmo padrão do foto_url de Produto).
     */
    public function getFotoUrlAttribute(): ?string
    {
        return $this->foto ? Storage::disk('public')->url($this->foto) : null;
    }

    /**
     * Papéis por setor (Lista de requisitos, "Acesso, segurança e LGPD").
     */
    public const PAPEIS = [
        'gestao' => 'Gestão',
        'vendas' => 'Vendas',
        'producao' => 'Produção',
        'usinagem' => 'Usinagem',
        'gravacao' => 'Gravação laser',
        'expedicao' => 'Expedição',
        'pos_venda' => 'Pós-venda',
    ];

    public function getPapelNomeAttribute(): string
    {
        return self::PAPEIS[$this->papel] ?? 'Sem papel';
    }

    public function getIniciaisAttribute(): string
    {
        $partes = preg_split('/\s+/', trim((string) $this->name)) ?: [];
        $iniciais = mb_substr($partes[0] ?? 'U', 0, 1).(count($partes) > 1 ? mb_substr(end($partes), 0, 1) : '');

        return mb_strtoupper($iniciais);
    }
}
