@extends('layouts.janela')

@section('titulo', 'Notificações')

@section('conteudo')
<div class="jc-topo">
  <div>
    <h1>Notificações</h1>
    <p>Alertas do sistema. Abrir esta tela marca todas como lidas.</p>
  </div>
</div>

@if ($notificacoes->isEmpty())
  <div class="tabela-caixa">
    <div class="vazio"><strong>Nenhuma notificação</strong>Os alertas de lotes, prazos, estoque e integrações aparecem aqui conforme os módulos entram em uso.</div>
  </div>
@else
  <div class="tabela-caixa">
    <table class="tabela">
      <tbody>
        @foreach ($notificacoes as $notificacao)
          <tr>
            <td style="width:16px">@unless ($notificacao->lida)<span class="selo laranja">Nova</span>@endunless</td>
            <td>
              <strong style="font-weight:600">{{ $notificacao->titulo }}</strong>
              <div class="suave">{{ $notificacao->mensagem }}</div>
            </td>
            <td class="suave" style="white-space:nowrap">{{ $notificacao->created_at->format('d/m/Y H:i') }}</td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>

  @if ($notificacoes->hasPages())
    <div class="paginacao">
      <span>Página {{ $notificacoes->currentPage() }} de {{ $notificacoes->lastPage() }}</span>
      <nav>
        @if ($notificacoes->previousPageUrl())<a class="btn pequeno" href="{{ $notificacoes->previousPageUrl() }}">Anterior</a>@endif
        @if ($notificacoes->nextPageUrl())<a class="btn pequeno" href="{{ $notificacoes->nextPageUrl() }}">Próxima</a>@endif
      </nav>
    </div>
  @endif
@endif
@endsection
