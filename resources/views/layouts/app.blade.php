<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('titulo', 'Painel') — ERP Kaowz</title>
  <link rel="icon" href="{{ asset('favicon.ico') }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Barlow:wght@400;500;600;700&family=Barlow+Condensed:wght@600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/kaowz.css') }}?v={{ filemtime(public_path('css/kaowz.css')) }}">
</head>
<body>
@php($usuario = auth()->user())

<div class="shell">

  {{-- ================= MENU LATERAL ================= --}}
  <aside class="menu" aria-label="Menu principal">
    <div class="menu-usuario">
      <div class="avatar">
        @if ($usuario->foto_url)
          <img src="{{ $usuario->foto_url }}" alt="">
        @else
          {{ $usuario->iniciais }}
        @endif
      </div>
      <div class="quem">
        <strong>{{ $usuario->name }}</strong>
        <span>{{ $usuario->papel_nome }} · Kaowz</span>
      </div>
    </div>

    <label class="menu-busca">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg>
      <input type="search" id="busca-menu" placeholder="Buscar no menu…" autocomplete="off" aria-label="Buscar no menu">
    </label>

    <div class="menu-abas" role="tablist">
      <button type="button" role="tab" data-aba="menu" aria-selected="true" title="Menu">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 6h16M4 12h16M4 18h16"/></svg>Menu
      </button>
      <button type="button" role="tab" data-aba="recentes" aria-selected="false" title="Telas abertas recentemente">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="8"/><path d="M12 8v4l3 2"/></svg>Recentes
      </button>
      <button type="button" role="tab" data-aba="plano" aria-selected="false" title="Andamento da implantação">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 20V10M10 20V4M16 20v-7"/></svg>Plano
      </button>
    </div>

    <nav class="menu-painel" data-aba="menu" aria-label="Módulos">
      @foreach ($menuGrupos as $grupo)
        <div class="grupo" data-grupo="{{ $grupo['id'] }}" data-nome="{{ $grupo['titulo'] }}">
          <button type="button" class="grupo-titulo">
            <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $grupo['icone'] }}"/></svg>
            <span class="nome">{{ $grupo['titulo'] }}</span>
            <span class="contagem" title="Telas prontas">{{ $grupo['prontos'] }}/{{ count($grupo['itens']) }}</span>
            <svg class="seta" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 6l6 6-6 6"/></svg>
          </button>
          <div class="grupo-itens">
            @foreach ($grupo['itens'] as $item)
              <a href="{{ $item['url'] }}"
                 class="item-menu {{ $item['pronto'] ? 'pronto' : '' }}"
                 data-janela-url="{{ $item['url'] }}"
                 data-janela-titulo="{{ $item['titulo'] }}">
                <span class="nome">{{ $item['titulo'] }}</span>
                @unless ($item['pronto'])
                  <span class="fase" title="Entra na fase {{ $item['fase'] }} do plano">F{{ $item['fase'] }}</span>
                @endunless
              </a>
            @endforeach
          </div>
        </div>
      @endforeach
    </nav>

    <div class="menu-painel" data-aba="recentes" id="lista-recentes" hidden></div>

    <div class="menu-painel" data-aba="plano" hidden>
      @php($fases = config('kaowz.fases'))
      @foreach ($fases as $numero => $nomeFase)
        @php($itensFase = collect($menuGrupos)->flatMap(fn ($g) => $g['itens'])->filter(fn ($i) => ($i['fase'] ?? 1) === $numero))
        <div class="grupo aberto">
          <div class="grupo-titulo" style="cursor:default">
            <span class="nome">Fase {{ $numero }} · {{ $nomeFase }}</span>
            <span class="contagem">{{ $itensFase->where('pronto', true)->count() }}/{{ $itensFase->count() }}</span>
          </div>
          <div class="grupo-itens">
            @foreach ($itensFase as $item)
              <a href="{{ $item['url'] }}" class="item-menu {{ $item['pronto'] ? 'pronto' : '' }}"
                 data-janela-url="{{ $item['url'] }}" data-janela-titulo="{{ $item['titulo'] }}">
                <span class="nome">{{ $item['titulo'] }}</span>
              </a>
            @endforeach
          </div>
        </div>
      @endforeach
    </div>

    <div class="menu-rodape">
      <span>ERP Kaowz</span>
      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit">Sair</button>
      </form>
    </div>
  </aside>

  {{-- ================= TOPO ================= --}}
  <header class="topo">
    <button type="button" class="btn-topo btn-menu-mobile" id="btn-menu-mobile" aria-label="Abrir menu">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
    </button>

    <a class="topo-logo" href="{{ route('dashboard') }}" title="Painel">
      <img src="{{ asset('images/kaowz-logo.png') }}" alt="Kaowz Ferramentas de Corte">
    </a>

    <form class="busca-global" id="form-busca" action="{{ route('busca') }}" method="GET" role="search">
      <select name="escopo" aria-label="Onde buscar">
        @foreach ($escoposBusca as $valor => $nome)
          <option value="{{ $valor }}">{{ $nome }}</option>
        @endforeach
      </select>
      <input type="search" name="q" placeholder="Contém…" aria-label="Buscar" minlength="2" required>
      <button type="submit" aria-label="Buscar">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg>
      </button>
    </form>

    <div class="topo-acoes">
      <a class="btn-topo" href="{{ route('notificacoes.index') }}" data-janela-url="{{ route('notificacoes.index') }}" data-janela-titulo="Notificações" title="Notificações">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 8a6 6 0 1112 0c0 7 3 9 3 9H3s3-2 3-9M10 21h4"/></svg>
        @if ($notificacoesNaoLidas > 0)
          <span class="contador">{{ $notificacoesNaoLidas > 99 ? '99+' : $notificacoesNaoLidas }}</span>
        @endif
      </a>
      <button type="button" class="btn-topo" id="btn-usuario" aria-haspopup="true" title="Sua conta">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4.4 3.6-8 8-8s8 3.6 8 8"/></svg>
      </button>
    </div>

    <div class="menu-flutuante" id="menu-usuario" hidden>
      <div class="cabeca">
        <strong>{{ $usuario->name }}</strong>
        <span>{{ $usuario->email }}</span>
      </div>
      <a href="{{ route('perfil.index') }}" data-janela-url="{{ route('perfil.index') }}" data-janela-titulo="Meu perfil">Meu perfil</a>
      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit">Sair</button>
      </form>
    </div>
  </header>

  {{-- ================= ÁREA DE TRABALHO ================= --}}
  <main class="area" id="area">
    <div class="area-rolagem">
      @yield('conteudo')
    </div>
    <div class="camada-janelas" id="camada-janelas"></div>
    <nav class="barra-janelas" id="barra-janelas" aria-label="Janelas abertas" hidden></nav>
  </main>
</div>

<script src="{{ asset('js/kaowz-janelas.js') }}?v={{ filemtime(public_path('js/kaowz-janelas.js')) }}"></script>
@stack('scripts')
</body>
</html>
