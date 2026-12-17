<?php

namespace App\Http\Controllers;

use App\Models\Caixa;
use App\Support\Catalogo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

/**
 * Cadastros do catálogo (modelos, aços, acabamentos, empunhaduras,
 * bainhas, cores de bainha e caixas). Item fora de uso é inativado,
 * nunca apagado, para não quebrar pedidos e SKUs que já o usam.
 */
class CatalogoController extends Controller
{
    public function index(Request $request, string $tipo): View
    {
        $config = Catalogo::tipo($tipo);
        $busca = trim((string) $request->query('busca', ''));
        $situacao = $request->query('situacao', 'ativos');

        $itens = $config['model']::query()
            ->when($tipo === 'modelos', fn ($q) => $q->with('caixaPadrao'))
            ->when($busca !== '', fn ($q) => $q->where(fn ($q) => $q
                ->where('codigo', 'like', "%{$busca}%")
                ->orWhere('nome', 'like', "%{$busca}%")))
            ->when($situacao === 'ativos', fn ($q) => $q->where('ativo', true))
            ->when($situacao === 'inativos', fn ($q) => $q->where('ativo', false))
            ->orderBy($tipo === 'acabamentos' ? 'ordem_lote' : 'nome')
            ->orderBy('nome')
            ->get();

        return view('catalogo.index', [
            'config' => $config,
            'itens' => $itens,
            'busca' => $busca,
            'situacao' => $situacao,
            'caixas' => $tipo === 'modelos' ? Caixa::ativos()->orderBy('nome')->get() : collect(),
        ]);
    }

    public function store(Request $request, string $tipo): RedirectResponse
    {
        $config = Catalogo::tipo($tipo);
        $dados = $this->validar($request, $config);

        $item = $config['model']::create($dados);

        return back()->with('sucesso', Str::ucfirst($config['singular'])." {$item->codigo} cadastrado.");
    }

    public function update(Request $request, string $tipo, int $id): RedirectResponse
    {
        $config = Catalogo::tipo($tipo);
        $item = $config['model']::findOrFail($id);
        $dados = $this->validar($request, $config, $item->id);

        $item->update($dados);

        return back()->with('sucesso', Str::ucfirst($config['singular'])." {$item->codigo} atualizado.");
    }

    public function alternar(string $tipo, int $id): RedirectResponse
    {
        $config = Catalogo::tipo($tipo);
        $item = $config['model']::findOrFail($id);
        $item->update(['ativo' => ! $item->ativo]);

        $acao = $item->ativo ? 'reativado' : 'inativado';

        return back()->with('sucesso', Str::ucfirst($config['singular'])." {$item->codigo} {$acao}.");
    }

    private function validar(Request $request, array $config, ?int $ignorarId = null): array
    {
        $request->merge(['codigo' => mb_strtoupper(trim((string) $request->input('codigo')))]);

        foreach ($config['campos'] as $campo => [, $tipoCampo]) {
            if ($tipoCampo === 'sim_nao') {
                $request->merge([$campo => $request->boolean($campo)]);
            }
        }

        return $request->validate(Catalogo::regras($config, $ignorarId), [
            'codigo.regex' => 'Use só letras e números no código, sem espaço nem traço: ele entra no SKU.',
            'codigo.unique' => 'Já existe um item com este código.',
        ], [
            'codigo' => 'código',
        ]);
    }
}
