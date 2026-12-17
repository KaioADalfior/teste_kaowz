@extends('layouts.janela')

@section('titulo', $config['titulo'])

@section('conteudo')
@php
  $slug = $config['slug'];
  $temErro = $errors->any();
  $acaoNova = route('catalogo.store', $slug);
@endphp

<div class="jc-topo">
  <div>
    <h1>{{ $config['titulo'] }}</h1>
    <p>{{ $config['descricao'] }}</p>
  </div>
  <button type="button" class="btn primario" onclick="Formulario.abrir('form-item', {}, @js($acaoNova), 'POST')">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M12 5v14M5 12h14"/></svg>
    Novo {{ $config['singular'] }}
  </button>
</div>

@php
  $semCodigo = $itens->whereNull('codigo')->count();
@endphp
@if ($semCodigo > 0)
  <div class="aviso info">{{ $semCodigo }} {{ $semCodigo === 1 ? 'item está' : 'itens estão' }} sem código: os documentos trazem o nome, mas não o código do SKU. Use "Editar" para preencher.</div>
@endif

<form class="ferramentas" method="GET">
  <label class="busca">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg>
    <input class="entrada" type="search" name="busca" value="{{ $busca }}" placeholder="Código ou nome" aria-label="Buscar">
  </label>
  <input type="hidden" name="situacao" value="{{ $situacao }}">
  <nav class="segmentos" aria-label="Situação">
    @foreach (['ativos' => 'Ativos', 'inativos' => 'Inativos', 'todos' => 'Todos'] as $valor => $rotulo)
      <a href="{{ request()->fullUrlWithQuery(['situacao' => $valor]) }}" class="{{ $situacao === $valor ? 'ativo' : '' }}">{{ $rotulo }}</a>
    @endforeach
  </nav>
  <span class="direita">{{ $itens->count() }} {{ $itens->count() === 1 ? 'item' : 'itens' }}</span>
</form>

@if ($itens->isEmpty())
  <div class="tabela-caixa">
    <div class="vazio">
      @if ($busca !== '')
        <strong>Nada encontrado para "{{ $busca }}"</strong>
        Confira o código ou limpe a busca.
      @else
        <strong>Nenhum {{ $config['singular'] }} {{ $situacao === 'inativos' ? 'inativo' : 'cadastrado' }}</strong>
        @if ($situacao !== 'inativos') Use "Novo {{ $config['singular'] }}" para começar. @endif
      @endif
    </div>
  </div>
@else
  <div class="tabela-caixa">
    <table class="tabela">
      <thead>
        <tr>
          <th>Código</th>
          <th>Nome</th>
          @if ($slug === 'modelos')<th>Linha</th><th>Caixa padrão</th><th>Regra</th>@endif
          @if ($slug === 'acabamentos')<th class="num">Ordem no lote</th>@endif
          @if ($slug === 'empunhaduras')<th>Material</th>@endif
          <th>Situação</th>
          <th class="acoes"><span class="sr">Ações</span></th>
        </tr>
      </thead>
      <tbody>
        @foreach ($itens as $item)
          @php
            $dados = ['codigo' => $item->codigo, 'nome' => $item->nome];
            foreach (array_keys($config['campos']) as $campo) { $dados[$campo] = $item->{$campo}; }
          @endphp
          <tr class="{{ $item->ativo ? '' : 'inativo' }}">
            <td class="cod">
              @if ($item->codigo)
                {{ $item->codigo }}
              @else
                <span class="selo laranja" title="Item sem o código usado no SKU">A confirmar</span>
              @endif
            </td>
            <td>{{ $item->nome }}</td>
            @if ($slug === 'modelos')
              <td class="suave">{{ $item->linha ?: '—' }}</td>
              <td>{{ $item->caixaPadrao?->nome ?? '—' }}</td>
              <td>@if ($item->non_metallic)<span class="selo escuro">Non Metallic</span>@else<span class="suave">—</span>@endif</td>
            @endif
            @if ($slug === 'acabamentos')
              <td class="num">{{ $item->ordem_lote ?? '—' }}</td>
            @endif
            @if ($slug === 'empunhaduras')
              <td class="suave">{{ $item->material ?: '—' }}</td>
            @endif
            <td><span class="selo {{ $item->ativo ? 'verde' : 'cinza' }}">{{ $item->ativo ? 'Ativo' : 'Inativo' }}</span></td>
            <td class="acoes">
              <button type="button" class="btn pequeno"
                onclick="Formulario.abrir('form-item', @js($dados), @js(route('catalogo.update', [$slug, $item->id])), 'PUT')">Editar</button>
              <form method="POST" action="{{ route('catalogo.alternar', [$slug, $item->id]) }}" style="display:inline">
                @csrf @method('PATCH')
                <button type="submit" class="btn pequeno discreto">{{ $item->ativo ? 'Inativar' : 'Reativar' }}</button>
              </form>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
@endif

{{-- Formulário (novo e edição) --}}
<dialog class="formulario" id="form-item" aria-labelledby="form-item-titulo">
  <form method="POST" action="{{ old('_acao', $acaoNova) }}" novalidate>
    @csrf
    <input type="hidden" name="_method" value="{{ old('_method', 'POST') }}">
    <input type="hidden" name="_acao" value="{{ old('_acao', $acaoNova) }}">

    <header>
      <h2 id="form-item-titulo">
        <span data-modo="novo" @if (old('_method') === 'PUT') hidden @endif>Novo {{ $config['singular'] }}</span>
        <span data-modo="editar" @if (old('_method') !== 'PUT') hidden @endif>Editar {{ $config['singular'] }}</span>
      </h2>
      <button type="button" class="btn pequeno discreto" data-fechar-dialogo aria-label="Fechar">Fechar</button>
    </header>

    <div class="corpo">
      @if ($temErro)
        <div class="aviso erro" role="alert">Confira os campos marcados.</div>
      @endif

      <div class="form-grade">
        <div class="campo s2 {{ $errors->has('codigo') ? 'com-erro' : '' }}">
          <label for="f-codigo">Código</label>
          <input class="entrada codigo" id="f-codigo" name="codigo" maxlength="12" value="{{ old('codigo') }}" placeholder="{{ $config['exemplo_codigo'] }}" required autocomplete="off">
          @error('codigo')<span class="erro-campo">{{ $message }}</span>@else
          <span class="ajuda">{{ $config['no_sku'] ? 'Entra no SKU. Só letras e números.' : 'Só letras e números.' }}</span>@enderror
        </div>
        <div class="campo s4 {{ $errors->has('nome') ? 'com-erro' : '' }}">
          <label for="f-nome">Nome</label>
          <input class="entrada" id="f-nome" name="nome" maxlength="100" value="{{ old('nome') }}" required>
          @error('nome')<span class="erro-campo">{{ $message }}</span>@enderror
        </div>

        @foreach ($config['campos'] as $campo => [$rotulo, $tipoCampo, $ajuda])
          @php($largura = $tipoCampo === 'texto_longo' ? 's6' : ($tipoCampo === 'sim_nao' ? 's2' : 's3'))
          <div class="campo {{ $largura }} {{ $errors->has($campo) ? 'com-erro' : '' }}">
            @if ($tipoCampo === 'sim_nao')
              <span class="rotulo">{{ $rotulo }}</span>
              <label class="marcar">
                <input type="checkbox" name="{{ $campo }}" value="1" @checked(old($campo))>
                {{ $ajuda }}
              </label>
            @else
              <label for="f-{{ $campo }}">{{ $rotulo }}</label>
              @if ($tipoCampo === 'caixa')
                <select class="entrada" id="f-{{ $campo }}" name="{{ $campo }}">
                  <option value="">Sem caixa padrão</option>
                  @foreach ($caixas as $caixa)
                    <option value="{{ $caixa->id }}" @selected((string) old($campo) === (string) $caixa->id)>{{ $caixa->nome }} ({{ $caixa->codigo }})</option>
                  @endforeach
                </select>
              @elseif ($tipoCampo === 'texto_longo')
                <textarea class="entrada" id="f-{{ $campo }}" name="{{ $campo }}">{{ old($campo) }}</textarea>
              @else
                <input class="entrada" id="f-{{ $campo }}" name="{{ $campo }}" value="{{ old($campo) }}"
                  @if ($tipoCampo === 'numero') type="number" min="1" max="99" @endif>
              @endif
              @error($campo)<span class="erro-campo">{{ $message }}</span>@else
                @if ($ajuda)<span class="ajuda">{{ $ajuda }}</span>@endif
              @enderror
            @endif
          </div>
        @endforeach
      </div>

      @if ($slug === 'modelos' && $caixas->isEmpty())
        <p class="ajuda" style="margin:14px 0 0">Nenhuma caixa cadastrada ainda. Cadastre em
          <a href="{{ route('catalogo.index', 'caixas') }}" data-janela-url="{{ route('catalogo.index', 'caixas') }}" data-janela-titulo="Caixas">Caixas</a>.</p>
      @endif
    </div>

    <footer>
      <button type="button" class="btn" data-fechar-dialogo>Cancelar</button>
      <button type="submit" class="btn primario">Salvar</button>
    </footer>
  </form>
</dialog>
@endsection

@push('scripts')
<script>
  // o action do formulário acompanha o campo _acao (usado para reabrir após erro de validação)
  (function () {
    const dialog = document.getElementById('form-item');
    const form = dialog.querySelector('form');
    const original = Formulario.abrir;
    Formulario.abrir = function (id, dados, acao, metodo) {
      original(id, dados, acao, metodo);
      form.elements['_acao'].value = acao;
    };
    @if ($temErro)
      dialog.showModal();
    @endif
  })();
</script>
@endpush
