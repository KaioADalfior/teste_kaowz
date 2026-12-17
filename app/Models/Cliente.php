<?php

namespace App\Models;

use App\Support\Documento;
use Illuminate\Database\Eloquent\Model;

/**
 * Cliente da Kaowz: pessoa física (CPF) ou marca parceira (CNPJ).
 * Marca parceira vende e a Kaowz produz; o envio vai para o endereço da
 * marca e o certificado sai sem nome.
 */
class Cliente extends Model
{
    public const PESSOA_FISICA = 'pessoa_fisica';
    public const MARCA_PARCEIRA = 'marca_parceira';

    public const TIPOS = [
        self::PESSOA_FISICA => 'Pessoa física',
        self::MARCA_PARCEIRA => 'Marca parceira',
    ];

    public const UFS = ['AC', 'AL', 'AP', 'AM', 'BA', 'CE', 'DF', 'ES', 'GO', 'MA', 'MT', 'MS', 'MG', 'PA', 'PB',
        'PR', 'PE', 'PI', 'RJ', 'RN', 'RS', 'RO', 'RR', 'SC', 'SP', 'SE', 'TO'];

    protected $fillable = [
        'tipo', 'nome', 'razao_social', 'documento', 'telefone', 'email', 'data_nascimento',
        'cep', 'uf', 'cidade', 'bairro', 'logradouro', 'numero', 'complemento',
        'observacoes', 'ativo',
    ];

    protected function casts(): array
    {
        return [
            'data_nascimento' => 'date',
            'ativo' => 'boolean',
        ];
    }

    public function getEhMarcaParceiraAttribute(): bool
    {
        return $this->tipo === self::MARCA_PARCEIRA;
    }

    public function getDocumentoFormatadoAttribute(): ?string
    {
        return Documento::formatar($this->documento);
    }

    public function getCepFormatadoAttribute(): ?string
    {
        return $this->cep ? preg_replace('/(\d{5})(\d{3})/', '$1-$2', $this->cep) : null;
    }

    /** Endereço em uma linha, ou null se nada foi preenchido. */
    public function getEnderecoAttribute(): ?string
    {
        $rua = trim(implode(', ', array_filter([$this->logradouro, $this->numero, $this->complemento])));
        $cidade = $this->cidade && $this->uf ? "{$this->cidade}/{$this->uf}" : ($this->cidade ?: $this->uf);
        $partes = array_filter([$rua, $this->bairro, $cidade]);

        return $partes ? implode(' — ', $partes) : null;
    }
}
