@extends('layouts.janela')

@section('titulo', 'Clientes')

@section('conteudo')
@php
  $temErro = $errors->any();
  $acaoNova = route('clientes.store');
  $tipoAtual = old('tipo', \App\Models\Cliente::PESSOA_FISICA);
@endphp

<div class="jc-topo">
  <div>
    <h1>Clientes</h1>
    <p>Pessoas físicas, identificadas pelo CPF, e marcas parceiras, que vendem com a Kaowz produzindo e usam CNPJ.</p>
  </div>
  <button type="button" class="btn primario" onclick="Formulario.abrir('form-cliente', {tipo: 'pessoa_fisica'}, @js($acaoNova), 'POST')">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M12 5v14M5 12h14"/></svg>
    Novo cliente
  </button>
</div>

<form class="ferramentas" method="GET">
  <label class="busca">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg>
    <input class="entrada" type="search" name="busca" value="{{ $busca }}" placeholder="Nome, CPF, CNPJ, e-mail ou telefone" aria-label="Buscar">
  </label>
  <input type="hidden" name="tipo" value="{{ $tipo }}">
  <input type="hidden" name="situacao" value="{{ $situacao }}">
  <nav class="segmentos" aria-label="Tipo">
    <a href="{{ request()->fullUrlWithQuery(['tipo' => null, 'page' => null]) }}" class="{{ ! $tipo ? 'ativo' : '' }}">Todos</a>
    @foreach (\App\Models\Cliente::TIPOS as $valor => $rotulo)
      <a href="{{ request()->fullUrlWithQuery(['tipo' => $valor, 'page' => null]) }}" class="{{ $tipo === $valor ? 'ativo' : '' }}">{{ $rotulo }}</a>
    @endforeach
  </nav>
  <nav class="segmentos" aria-label="Situação">
    @foreach (['ativos' => 'Ativos', 'inativos' => 'Inativos', 'todos' => 'Todos'] as $valor => $rotulo)
      <a href="{{ request()->fullUrlWithQuery(['situacao' => $valor, 'page' => null]) }}" class="{{ $situacao === $valor ? 'ativo' : '' }}">{{ $rotulo }}</a>
    @endforeach
  </nav>
  <span class="direita">{{ $clientes->total() }} {{ $clientes->total() === 1 ? 'cliente' : 'clientes' }}</span>
</form>

@if ($clientes->isEmpty())
  <div class="tabela-caixa">
    <div class="vazio">
      @if ($busca !== '')
        <strong>Nada encontrado para "{{ $busca }}"</strong>
        Confira o que foi digitado ou limpe a busca.
      @else
        <strong>Nenhum cliente aqui</strong>
        Use "Novo cliente" para cadastrar.
      @endif
    </div>
  </div>
@else
  <div class="tabela-caixa">
    <table class="tabela">
      <thead>
        <tr>
          <th>Nome</th>
          <th>Tipo</th>
          <th>CPF / CNPJ</th>
          <th>Contato</th>
          <th>Cidade</th>
          <th>Situação</th>
          <th class="acoes"><span class="sr">Ações</span></th>
        </tr>
      </thead>
      <tbody>
        @foreach ($clientes as $cliente)
          @php
            $dados = $cliente->only(['tipo', 'nome', 'razao_social', 'telefone', 'email', 'uf', 'cidade', 'bairro', 'logradouro', 'numero', 'complemento', 'observacoes']);
            $dados['documento'] = $cliente->documento_formatado;
            $dados['cep'] = $cliente->cep_formatado;
            $dados['data_nascimento'] = $cliente->data_nascimento?->format('Y-m-d');
          @endphp
          <tr class="{{ $cliente->ativo ? '' : 'inativo' }}">
            <td>
              <strong style="font-weight:600">{{ $cliente->nome }}</strong>
              @if ($cliente->razao_social)<div class="suave">{{ $cliente->razao_social }}</div>@endif
            </td>
            <td>
              @if ($cliente->eh_marca_parceira)
                <span class="selo escuro">Marca parceira</span>
              @else
                <span class="suave">Pessoa física</span>
              @endif
            </td>
            <td style="font-variant-numeric:tabular-nums">
              {{ $cliente->documento_formatado ?? '' }}
              @unless ($cliente->documento)<span class="selo laranja">Sem documento</span>@endunless
            </td>
            <td>
              {{ $cliente->telefone ?: '' }}
              @if ($cliente->email)<div class="suave">{{ $cliente->email }}</div>@endif
              @if (! $cliente->telefone && ! $cliente->email)<span class="suave">—</span>@endif
            </td>
            <td class="suave">{{ $cliente->cidade ? $cliente->cidade.($cliente->uf ? '/'.$cliente->uf : '') : '—' }}</td>
            <td><span class="selo {{ $cliente->ativo ? 'verde' : 'cinza' }}">{{ $cliente->ativo ? 'Ativo' : 'Inativo' }}</span></td>
            <td class="acoes">
              <button type="button" class="btn pequeno"
                onclick="Formulario.abrir('form-cliente', @js($dados), @js(route('clientes.update', $cliente)), 'PUT')">Editar</button>
              <form method="POST" action="{{ route('clientes.alternar', $cliente) }}" style="display:inline">
                @csrf @method('PATCH')
                <button type="submit" class="btn pequeno discreto">{{ $cliente->ativo ? 'Inativar' : 'Reativar' }}</button>
              </form>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>

  @if ($clientes->hasPages())
    <div class="paginacao">
      <span>Página {{ $clientes->currentPage() }} de {{ $clientes->lastPage() }}</span>
      <nav>
        @if ($clientes->previousPageUrl())<a class="btn pequeno" href="{{ $clientes->previousPageUrl() }}">Anterior</a>@endif
        @if ($clientes->nextPageUrl())<a class="btn pequeno" href="{{ $clientes->nextPageUrl() }}">Próxima</a>@endif
      </nav>
    </div>
  @endif
@endif

{{-- Formulário (novo e edição) --}}
<dialog class="formulario" id="form-cliente" aria-labelledby="form-cliente-titulo">
  <form method="POST" action="{{ old('_acao', $acaoNova) }}" novalidate>
    @csrf
    <input type="hidden" name="_method" value="{{ old('_method', 'POST') }}">
    <input type="hidden" name="_acao" value="{{ old('_acao', $acaoNova) }}">

    <header>
      <h2 id="form-cliente-titulo">
        <span data-modo="novo" @if (old('_method') === 'PUT') hidden @endif>Novo cliente</span>
        <span data-modo="editar" @if (old('_method') !== 'PUT') hidden @endif>Editar cliente</span>
      </h2>
      <button type="button" class="btn pequeno discreto" data-fechar-dialogo>Fechar</button>
    </header>

    <div class="corpo">
      @if ($temErro)
        <div class="aviso erro" role="alert">Confira os campos marcados.</div>
      @endif

      <div class="form-grade">
        <div class="campo s6">
          <span class="rotulo">Tipo</span>
          <div style="display:flex;gap:18px;flex-wrap:wrap">
            @foreach (\App\Models\Cliente::TIPOS as $valor => $rotulo)
              <label class="marcar"><input type="radio" name="tipo" value="{{ $valor }}" @checked($tipoAtual === $valor)> {{ $rotulo }}</label>
            @endforeach
          </div>
        </div>

        <div class="campo s3 {{ $errors->has('nome') ? 'com-erro' : '' }}">
          <label for="c-nome"><span data-tipo="pessoa_fisica">Nome completo</span><span data-tipo="marca_parceira">Nome da marca</span></label>
          <input class="entrada" id="c-nome" name="nome" maxlength="150" value="{{ old('nome') }}" required>
          @error('nome')<span class="erro-campo">{{ $message }}</span>@enderror
        </div>
        <div class="campo s3 {{ $errors->has('documento') ? 'com-erro' : '' }}">
          <label for="c-documento"><span data-tipo="pessoa_fisica">CPF</span><span data-tipo="marca_parceira">CNPJ</span></label>
          <input class="entrada" id="c-documento" name="documento" value="{{ old('documento') }}" inputmode="numeric" autocomplete="off">
          @error('documento')<span class="erro-campo">{{ $message }}</span>@else
            <span class="ajuda" data-tipo="pessoa_fisica">Une as grafias diferentes do mesmo cliente.</span>@enderror
        </div>
        <div class="campo s6 {{ $errors->has('razao_social') ? 'com-erro' : '' }}" data-tipo="marca_parceira">
          <label for="c-razao">Razão social</label>
          <input class="entrada" id="c-razao" name="razao_social" maxlength="150" value="{{ old('razao_social') }}">
          @error('razao_social')<span class="erro-campo">{{ $message }}</span>@else
            <span class="ajuda">O envio vai para o endereço da marca e o certificado sai sem nome.</span>@enderror
        </div>

        <div class="campo s2 {{ $errors->has('telefone') ? 'com-erro' : '' }}">
          <label for="c-telefone">Telefone</label>
          <input class="entrada" id="c-telefone" name="telefone" value="{{ old('telefone') }}" inputmode="tel">
        </div>
        <div class="campo s2 {{ $errors->has('email') ? 'com-erro' : '' }}">
          <label for="c-email">E-mail</label>
          <input class="entrada" id="c-email" name="email" type="email" value="{{ old('email') }}">
          @error('email')<span class="erro-campo">{{ $message }}</span>@enderror
        </div>
        <div class="campo s2 {{ $errors->has('data_nascimento') ? 'com-erro' : '' }}" data-tipo="pessoa_fisica">
          <label for="c-nascimento">Data de nascimento</label>
          <input class="entrada" id="c-nascimento" name="data_nascimento" type="date" value="{{ old('data_nascimento') }}">
          @error('data_nascimento')<span class="erro-campo">{{ $message }}</span>@enderror
        </div>

        <p class="form-secao">Endereço</p>
        <div class="campo s2 {{ $errors->has('cep') ? 'com-erro' : '' }}">
          <label for="c-cep">CEP</label>
          <input class="entrada" id="c-cep" name="cep" value="{{ old('cep') }}" inputmode="numeric">
          @error('cep')<span class="erro-campo">{{ $message }}</span>@enderror
        </div>
        <div class="campo s1 {{ $errors->has('uf') ? 'com-erro' : '' }}">
          <label for="c-uf">UF</label>
          <select class="entrada" id="c-uf" name="uf">
            <option value=""></option>
            @foreach (\App\Models\Cliente::UFS as $uf)
              <option value="{{ $uf }}" @selected(old('uf') === $uf)>{{ $uf }}</option>
            @endforeach
          </select>
        </div>
        <div class="campo s3">
          <label for="c-cidade">Cidade</label>
          <input class="entrada" id="c-cidade" name="cidade" maxlength="100" value="{{ old('cidade') }}">
        </div>
        <div class="campo s4">
          <label for="c-logradouro">Logradouro</label>
          <input class="entrada" id="c-logradouro" name="logradouro" maxlength="150" value="{{ old('logradouro') }}">
        </div>
        <div class="campo s2">
          <label for="c-numero">Número</label>
          <input class="entrada" id="c-numero" name="numero" maxlength="20" value="{{ old('numero') }}">
        </div>
        <div class="campo s3">
          <label for="c-bairro">Bairro</label>
          <input class="entrada" id="c-bairro" name="bairro" maxlength="100" value="{{ old('bairro') }}">
        </div>
        <div class="campo s3">
          <label for="c-complemento">Complemento</label>
          <input class="entrada" id="c-complemento" name="complemento" maxlength="100" value="{{ old('complemento') }}">
        </div>
        <div class="campo s6">
          <label for="c-obs">Observações</label>
          <textarea class="entrada" id="c-obs" name="observacoes">{{ old('observacoes') }}</textarea>
        </div>
      </div>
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
  (function () {
    const dialog = document.getElementById('form-cliente');
    const form = dialog.querySelector('form');

    // Mostra só os campos do tipo escolhido (pessoa física ou marca parceira).
    function aplicarTipo() {
      const tipo = form.elements['tipo'].value || 'pessoa_fisica';
      dialog.querySelectorAll('[data-tipo]').forEach(el => { el.hidden = el.dataset.tipo !== tipo; });
    }
    form.addEventListener('change', e => { if (!e.target || e.target.name === 'tipo' || e.target === form) aplicarTipo(); });

    // Máscaras simples: CPF/CNPJ, CEP e telefone.
    function mascara(valor, padrao) {
      const d = valor.replace(/\D/g, '');
      let i = 0, saida = '';
      for (const c of padrao) {
        if (i >= d.length) break;
        saida += c === '0' ? d[i++] : c;
      }
      return saida;
    }
    form.elements['documento'].addEventListener('input', function () {
      const cnpj = form.elements['tipo'].value === 'marca_parceira';
      this.value = mascara(this.value, cnpj ? '00.000.000/0000-00' : '000.000.000-00');
    });
    form.elements['cep'].addEventListener('input', function () { this.value = mascara(this.value, '00000-000'); });
    form.elements['telefone'].addEventListener('input', function () {
      const d = this.value.replace(/\D/g, '');
      this.value = mascara(this.value, d.length > 10 ? '(00) 00000-0000' : '(00) 0000-0000');
    });

    const original = Formulario.abrir;
    Formulario.abrir = function (id, dados, acao, metodo) {
      original(id, dados, acao, metodo);
      form.elements['_acao'].value = acao;
      aplicarTipo();
    };

    aplicarTipo();
    @if ($temErro)
      dialog.showModal();
    @endif
  })();
</script>
@endpush
