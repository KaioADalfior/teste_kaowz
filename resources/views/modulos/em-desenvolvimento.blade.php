@extends('layouts.janela')

@section('titulo', $item['titulo'])

@section('conteudo')
<div class="jc-topo">
  <div>
    <h1>{{ $item['titulo'] }}</h1>
    <p>{{ $item['grupo'] }}@if ($fase) · entra na fase {{ $fase }} ({{ $nomeFase }}) do plano @endif</p>
  </div>
  @if (! empty($item['melhoria']))
    <span class="selo laranja">Melhoria</span>
  @endif
</div>

<div class="aviso info">Esta tela ainda não foi construída. Abaixo está o que ela precisa fazer, segundo a Lista de requisitos e as Melhorias do ERP Kaowz.</div>

@if (! empty($item['requisitos']))
  <ol class="requisitos">
    @foreach ($item['requisitos'] as $requisito)
      <li>{{ $requisito }}</li>
    @endforeach
  </ol>
@endif
@endsection
