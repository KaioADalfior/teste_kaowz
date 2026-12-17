@extends('layouts.app')

@section('titulo', 'Painel')

@section('conteudo')
@php
  $maxCatalogo = max(1, $catalogo->max('ativos'));
  $totalClientes = $clientes['pessoa_fisica'] + $clientes['marca_parceira'];
  $pctPF = $totalClientes ? round($clientes['pessoa_fisica'] * 100 / $totalClientes) : 0;
  $porFase = collect($fases)->map(function ($nome, $n) use ($grupos) {
      $itens = collect($grupos)->flatMap(fn ($g) => $g['itens'])->filter(fn ($i) => ($i['fase'] ?? 1) === $n);
      return ['nome' => $nome, 'total' => $itens->count(), 'prontos' => $itens->where('pronto', true)->count()];
  });
  $futuros = [
      ['Pedidos em andamento', 1, 'Pedidos pagos por etapa, com a faca de cada item.', 'pedidos'],
      ['Vagas por lote', 2, 'Vagas de cada lote semanal e o primeiro prazo disponível para venda.', 'lotes'],
      ['Facas por checkpoint', 2, 'Facas paradas em cada checkpoint (CP1 a CP5) e o tempo de cada etapa.', 'checkpoints'],
      ['Expedição do dia', 3, 'Pedidos prontos, conferidos e enviados; pronta entrega perto do limite.', 'pasta-expedicao'],
      ['Estoque abaixo do mínimo', 4, 'Itens abaixo do mínimo na Matriz e na Filial e compras em atraso.', 'saldos'],
      ['Ocorrências por causa', 5, 'Ocorrências abertas e o custo do pós-venda por causa.', 'ocorrencias'],
      ['Entregas no prazo', 6, 'Facas entregues no prazo por lote e o setor onde o atraso aconteceu.', 'indicadores'],
  ];
@endphp

<div class="painel">
  <div class="painel-cabecalho">
    <h1>Painel</h1>
    <p>{{ now()->translatedFormat('l, d \d\e F \d\e Y') }}</p>
  </div>

  <div class="grade">

    {{-- Catálogo --}}
    <section class="cartao c4">
      <h2 class="cartao-titulo">Catálogo ativo
        <a href="{{ route('catalogo.index', 'modelos') }}" data-janela-url="{{ route('catalogo.index', 'modelos') }}" data-janela-titulo="Modelos">Abrir modelos</a>
      </h2>
      <div class="barras">
        @foreach ($catalogo as $linha)
          <a class="barra" href="{{ route('catalogo.index', $linha['slug']) }}" data-janela-url="{{ route('catalogo.index', $linha['slug']) }}" data-janela-titulo="{{ $linha['titulo'] }}" style="text-decoration:none;color:inherit">
            <span class="rotulo">{{ $linha['titulo'] }}</span>
            <span class="trilho"><span class="valor-barra" style="width: {{ round($linha['ativos'] * 100 / $maxCatalogo) }}%"></span></span>
            <span class="qtd">{{ $linha['ativos'] }}</span>
          </a>
        @endforeach
      </div>
    </section>

    {{-- Clientes --}}
    <section class="cartao c4">
      <h2 class="cartao-titulo">Clientes ativos
        <a href="{{ route('clientes.index') }}" data-janela-url="{{ route('clientes.index') }}" data-janela-titulo="Clientes">Abrir clientes</a>
      </h2>
      <div class="rosca-bloco">
        <div class="rosca {{ $totalClientes ? '' : 'vazia' }}" style="--p: {{ $pctPF }}"><span>{{ $totalClientes }}</span></div>
        <ul class="legenda">
          <li><i style="background:var(--grafite)"></i>Pessoa física<b>{{ $clientes['pessoa_fisica'] }}</b></li>
          <li><i style="background:var(--laranja)"></i>Marca parceira<b>{{ $clientes['marca_parceira'] }}</b></li>
        </ul>
      </div>
    </section>

    {{-- Implantação --}}
    <section class="cartao c4">
      <h2 class="cartao-titulo">Implantação do ERP <span class="selo-fase">{{ $telasProntas }} de {{ $telasTotal }} telas</span></h2>
      <ul class="fases">
        @foreach ($porFase as $n => $f)
          <li>
            <span class="n">{{ $n }}</span>
            <span class="t">
              {{ $f['nome'] }}
              <span class="trilho"><span style="width: {{ $f['total'] ? round($f['prontos'] * 100 / $f['total']) : 0 }}%"></span></span>
            </span>
            <span class="q">{{ $f['prontos'] }}/{{ $f['total'] }}</span>
          </li>
        @endforeach
      </ul>
    </section>

    {{-- Avisos --}}
    <section class="cartao c3">
      <h2 class="cartao-titulo">Pendências de cadastro</h2>
      <ul class="avisos">
        <li><span class="ponto {{ $catalogoSemCodigo ? 'atencao' : '' }}"></span>Itens do catálogo sem código<b>{{ $catalogoSemCodigo }}</b></li>
        <li><span class="ponto {{ $modelosSemCaixa ? 'atencao' : '' }}"></span>Modelos sem caixa padrão<b>{{ $modelosSemCaixa }}</b></li>
        <li><span class="ponto {{ $clientes['sem_documento'] ? 'atencao' : '' }}"></span>Clientes sem CPF ou CNPJ<b>{{ $clientes['sem_documento'] }}</b></li>
        <li><span class="ponto {{ $notificacoesAbertas ? 'atencao' : '' }}"></span>Notificações não lidas<b>{{ $notificacoesAbertas }}</b></li>
        <li><span class="ponto"></span>Usuários com acesso<b>{{ $usuarios }}</b></li>
      </ul>
    </section>

    {{-- Indicadores que dependem dos próximos módulos --}}
    @foreach ($futuros as [$titulo, $fase, $texto, $modulo])
      <section class="cartao c3 futuro">
        <div>
          <h2 class="cartao-titulo">{{ $titulo }} <span class="selo-fase">Fase {{ $fase }}</span></h2>
          <div class="esqueleto" aria-hidden="true">
            @foreach ([40, 70, 55, 90, 30, 65] as $h)<span style="height: {{ $h }}%"></span>@endforeach
          </div>
        </div>
        <p>{{ $texto }}
          <a href="{{ route('modulos.show', $modulo) }}" data-janela-url="{{ route('modulos.show', $modulo) }}" data-janela-titulo="{{ $titulo }}" style="color:inherit">Ver requisitos</a>
        </p>
      </section>
    @endforeach

  </div>
</div>
@endsection
