@extends('layouts.janela')

@section('titulo', $termo !== '' ? 'Busca: '.$termo : 'Busca')

@section('conteudo')
<div class="jc-topo">
  <div>
    <h1>Busca</h1>
    <p>Clientes, catálogo e telas do sistema. Pedidos e facas entram na busca quando esses módulos existirem.</p>
  </div>
</div>

<form class="ferramentas" method="GET">
  <select class="entrada" name="escopo" style="width:auto" aria-label="Onde buscar">
    @foreach (\App\Http\Controllers\BuscaController::ESCOPOS as $valor => $nome)
      <option value="{{ $valor }}" @selected($escopo === $valor)>{{ $nome }}</option>
    @endforeach
  </select>
  <label class="busca">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg>
    <input class="entrada" type="search" name="q" value="{{ $termo }}" placeholder="Contém…" aria-label="Buscar" autofocus>
  </label>
  <button class="btn escuro" type="submit">Buscar</button>
  <span class="direita">{{ $total }} {{ $total === 1 ? 'resultado' : 'resultados' }}</span>
</form>

@if (mb_strlen($termo) < 2)
  <div class="tabela-caixa"><div class="vazio">Digite ao menos 2 letras ou números.</div></div>
@elseif ($total === 0)
  <div class="tabela-caixa"><div class="vazio"><strong>Nada encontrado para "{{ $termo }}"</strong>Tente outra palavra ou mude onde buscar.</div></div>
@else
  @if ($resultados['clientes']->isNotEmpty())
    <h2 style="font-size:19px;margin:4px 0 8px">Clientes</h2>
    <div class="tabela-caixa" style="margin-bottom:18px">
      <table class="tabela">
        <tbody>
          @foreach ($resultados['clientes'] as $cliente)
            <tr class="{{ $cliente->ativo ? '' : 'inativo' }}">
              <td><strong style="font-weight:600">{{ $cliente->nome }}</strong>
                @if ($cliente->razao_social)<div class="suave">{{ $cliente->razao_social }}</div>@endif</td>
              <td class="suave">{{ \App\Models\Cliente::TIPOS[$cliente->tipo] ?? '' }}</td>
              <td style="font-variant-numeric:tabular-nums">{{ $cliente->documento_formatado ?? '—' }}</td>
              <td class="acoes">
                @php($url = route('clientes.index', ['busca' => $cliente->documento ?: $cliente->nome, 'situacao' => 'todos']))
                <a class="btn pequeno" href="{{ $url }}" data-janela-url="{{ $url }}" data-janela-titulo="Clientes">Abrir</a>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  @endif

  @if ($resultados['catalogo']->isNotEmpty())
    <h2 style="font-size:19px;margin:4px 0 8px">Catálogo</h2>
    <div class="tabela-caixa" style="margin-bottom:18px">
      <table class="tabela">
        <tbody>
          @foreach ($resultados['catalogo'] as $r)
            <tr class="{{ $r['item']->ativo ? '' : 'inativo' }}">
              <td class="cod">{{ $r['item']->codigo }}</td>
              <td>{{ $r['item']->nome }}</td>
              <td class="suave">{{ $r['tipo'] }}</td>
              <td class="acoes">
                @php($url = route('catalogo.index', [$r['slug'], 'busca' => $r['item']->codigo, 'situacao' => 'todos']))
                <a class="btn pequeno" href="{{ $url }}" data-janela-url="{{ $url }}" data-janela-titulo="{{ $r['tipo'] }}">Abrir</a>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  @endif

  @if ($resultados['telas']->isNotEmpty())
    <h2 style="font-size:19px;margin:4px 0 8px">Telas</h2>
    <div class="tabela-caixa">
      <table class="tabela">
        <tbody>
          @foreach ($resultados['telas'] as $tela)
            <tr>
              <td><strong style="font-weight:600">{{ $tela['titulo'] }}</strong></td>
              <td class="suave">{{ $tela['grupo'] }}</td>
              <td>@if ($tela['pronto'])<span class="selo verde">Pronta</span>@else<span class="selo cinza">Fase {{ $tela['fase'] }}</span>@endif</td>
              <td class="acoes"><a class="btn pequeno" href="{{ $tela['url'] }}" data-janela-url="{{ $tela['url'] }}" data-janela-titulo="{{ $tela['titulo'] }}">Abrir</a></td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  @endif
@endif
@endsection
