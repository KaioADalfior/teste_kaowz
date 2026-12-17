<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Support\Documento;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Clientes (pessoa física) e marcas parceiras (cliente empresa).
 * Cliente fora de uso é inativado, nunca apagado: pedidos e ocorrências
 * continuam apontando para ele.
 */
class ClienteController extends Controller
{
    public function index(Request $request): View
    {
        $busca = trim((string) $request->query('busca', ''));
        $tipo = $request->query('tipo');
        $situacao = $request->query('situacao', 'ativos');
        $digitos = Documento::digitos($busca);

        $clientes = Cliente::query()
            ->when(array_key_exists((string) $tipo, Cliente::TIPOS), fn ($q) => $q->where('tipo', $tipo))
            ->when($situacao === 'ativos', fn ($q) => $q->where('ativo', true))
            ->when($situacao === 'inativos', fn ($q) => $q->where('ativo', false))
            ->when($busca !== '', fn ($q) => $q->where(function ($q) use ($busca, $digitos) {
                $q->where('nome', 'like', "%{$busca}%")
                    ->orWhere('razao_social', 'like', "%{$busca}%")
                    ->orWhere('email', 'like', "%{$busca}%");
                if ($digitos !== '') {
                    $q->orWhere('documento', 'like', "%{$digitos}%")
                        ->orWhere('telefone', 'like', "%{$digitos}%");
                }
            }))
            ->orderBy('nome')
            ->paginate(50)
            ->withQueryString();

        return view('clientes.index', [
            'clientes' => $clientes,
            'busca' => $busca,
            'tipo' => $tipo,
            'situacao' => $situacao,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $cliente = Cliente::create($this->validar($request));

        return back()->with('sucesso', "{$cliente->nome} cadastrado.");
    }

    public function update(Request $request, Cliente $cliente): RedirectResponse
    {
        $cliente->update($this->validar($request, $cliente->id));

        return back()->with('sucesso', "{$cliente->nome} atualizado.");
    }

    public function alternar(Cliente $cliente): RedirectResponse
    {
        $cliente->update(['ativo' => ! $cliente->ativo]);

        return back()->with('sucesso', $cliente->nome.($cliente->ativo ? ' reativado.' : ' inativado.'));
    }

    private function validar(Request $request, ?int $ignorarId = null): array
    {
        $marca = $request->input('tipo') === Cliente::MARCA_PARCEIRA;

        $request->merge([
            'documento' => Documento::digitos($request->input('documento')) ?: null,
            'cep' => Documento::digitos($request->input('cep')) ?: null,
            'uf' => $request->filled('uf') ? mb_strtoupper($request->input('uf')) : null,
            'email' => $request->filled('email') ? mb_strtolower(trim($request->input('email'))) : null,
        ]);

        $dados = $request->validate([
            'tipo' => ['required', Rule::in(array_keys(Cliente::TIPOS))],
            'nome' => ['required', 'string', 'max:150'],
            'razao_social' => [Rule::requiredIf($marca), 'nullable', 'string', 'max:150'],
            'documento' => [
                Rule::requiredIf($marca), 'nullable', 'string',
                Rule::unique('clientes', 'documento')->ignore($ignorarId),
                function (string $atributo, ?string $valor, \Closure $falhar) use ($marca) {
                    if ($valor === null) {
                        return;
                    }
                    if ($marca && ! Documento::cnpjValido($valor)) {
                        $falhar('CNPJ inválido. Confira os números.');
                    } elseif (! $marca && ! Documento::cpfValido($valor)) {
                        $falhar('CPF inválido. Confira os números.');
                    }
                },
            ],
            'telefone' => ['nullable', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:150'],
            'data_nascimento' => ['nullable', 'date', 'before:today'],
            'cep' => ['nullable', 'digits:8'],
            'uf' => ['nullable', Rule::in(Cliente::UFS)],
            'cidade' => ['nullable', 'string', 'max:100'],
            'bairro' => ['nullable', 'string', 'max:100'],
            'logradouro' => ['nullable', 'string', 'max:150'],
            'numero' => ['nullable', 'string', 'max:20'],
            'complemento' => ['nullable', 'string', 'max:100'],
            'observacoes' => ['nullable', 'string', 'max:2000'],
        ], [
            'documento.unique' => 'Já existe um cliente com este documento.',
            'documento.required' => 'Marca parceira precisa de CNPJ.',
            'razao_social.required' => 'Marca parceira precisa de razão social.',
            'cep.digits' => 'O CEP tem 8 números.',
            'data_nascimento.before' => 'A data de nascimento precisa ser anterior a hoje.',
        ]);

        // Marca parceira não tem data de nascimento; pessoa física não tem razão social.
        if ($marca) {
            $dados['data_nascimento'] = null;
        } else {
            $dados['razao_social'] = null;
        }

        return $dados;
    }
}
