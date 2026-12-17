@extends('layouts.janela')

@section('titulo', 'Meu perfil')

@section('conteudo')
<div class="jc-topo">
  <div>
    <h1>Meu perfil</h1>
    <p>{{ $usuario->papel_nome }}@if ($usuario->username) · usuário <strong>{{ $usuario->username }}</strong>@endif</p>
  </div>
</div>

@if ($errors->any())
  <div class="aviso erro" role="alert">{{ $errors->first() }}</div>
@endif

<div class="grade">
  <section class="cartao c6" style="grid-column: span 6">
    <h2 class="cartao-titulo">Dados</h2>
    <form method="POST" action="{{ route('perfil.update') }}" enctype="multipart/form-data">
      @csrf @method('PUT')
      <div class="form-grade">
        <div class="campo s6">
          <label for="p-nome">Nome</label>
          <input class="entrada" id="p-nome" name="name" value="{{ old('name', $usuario->name) }}" required maxlength="150">
        </div>
        <div class="campo s6">
          <label for="p-email">E-mail</label>
          <input class="entrada" id="p-email" name="email" type="email" value="{{ old('email', $usuario->email) }}" required maxlength="150">
        </div>
        <div class="campo s6">
          <label for="p-foto">Foto</label>
          <input class="entrada" id="p-foto" name="foto" type="file" accept="image/*" style="padding-top:7px">
          @if ($usuario->foto)
            <label class="marcar" style="margin-top:4px"><input type="checkbox" name="remover_foto" value="1"> Remover a foto atual</label>
          @endif
        </div>
      </div>
      <div style="margin-top:16px"><button class="btn primario" type="submit">Salvar dados</button></div>
    </form>
  </section>

  <section class="cartao" style="grid-column: span 6">
    <h2 class="cartao-titulo">Trocar senha</h2>
    <form method="POST" action="{{ route('perfil.senha') }}">
      @csrf @method('PUT')
      <div class="form-grade">
        <div class="campo s6">
          <label for="p-atual">Senha atual</label>
          <input class="entrada" id="p-atual" name="senha_atual" type="password" autocomplete="current-password" required>
        </div>
        <div class="campo s6">
          <label for="p-nova">Nova senha</label>
          <input class="entrada" id="p-nova" name="password" type="password" autocomplete="new-password" minlength="8" required>
          <span class="ajuda">Mínimo de 8 caracteres.</span>
        </div>
        <div class="campo s6">
          <label for="p-conf">Repita a nova senha</label>
          <input class="entrada" id="p-conf" name="password_confirmation" type="password" autocomplete="new-password" required>
        </div>
      </div>
      <div style="margin-top:16px"><button class="btn escuro" type="submit">Trocar senha</button></div>
    </form>
  </section>
</div>
@endsection
