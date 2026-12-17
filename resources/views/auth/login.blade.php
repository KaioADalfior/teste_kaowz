<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Entrar — ERP Kaowz</title>
<link rel="icon" href="{{ asset('favicon.ico') }}">
<script>
  // Sessão expirada dentro de uma janela do ERP: abre o login na tela inteira.
  if (window.top !== window.self) { window.top.location.href = location.href; }
</script>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Barlow:wght@400;500;600&family=Barlow+Condensed:wght@600;700&display=swap" rel="stylesheet">
<style>
  /*
   * Login do ERP Kaowz.
   * Fundo: carta topográfica (public/images/topografia.svg) sobre o preto do site.
   * Paleta da loja: preto, grafite, cinza da logo, branco e o laranja só nas ações.
   */
  :root{
    --preto:#000000;
    --grafite:#1B1B1B;
    --cinza:#B5B4B6;
    --cinza-escuro:#6F6E70;
    --linha:#D9D8DA;
    --branco:#FFFFFF;
    --laranja:#FEA100;
    --laranja-hover:#E89300;
    --erro:#B3261E;
  }
  *{box-sizing:border-box;}
  html,body{height:100%;}
  body{
    margin:0;
    font-family:'Barlow',system-ui,sans-serif;
    font-size:16px;
    color:var(--branco);
    background:var(--preto) url("{{ asset('images/topografia.svg') }}") center / cover no-repeat;
    -webkit-font-smoothing:antialiased;
  }

  .tela{
    min-height:100vh;
    display:grid;
    grid-template-rows:auto 1fr auto;
    padding:32px clamp(24px,6vw,96px);
  }

  .topo img{display:block;width:168px;height:auto;}

  .centro{
    display:grid;
    grid-template-columns:minmax(0,1fr) 400px;
    align-items:center;
    gap:clamp(32px,6vw,120px);
    padding:48px 0;
  }

  /* ---------- Mensagem ---------- */
  .mensagem h1{
    margin:0;
    max-width:14ch;
    font-family:'Barlow Condensed',sans-serif;
    font-weight:700;
    font-size:clamp(44px,5.4vw,80px);
    line-height:.95;
    letter-spacing:-.005em;
    text-transform:uppercase;
  }
  .mensagem p{
    margin:24px 0 0;
    max-width:40ch;
    font-size:18px;
    line-height:1.55;
    color:var(--cinza);
  }

  /* ---------- Cartão de acesso ---------- */
  .cartao{
    background:var(--branco);
    color:var(--grafite);
    border-radius:8px;
    padding:36px 36px 28px;
    box-shadow:0 24px 60px rgba(0,0,0,.55);
  }
  .cartao .marca{display:block;width:150px;height:auto;margin:0 auto 28px;}
  .cartao h2{
    margin:0 0 28px;
    padding-bottom:16px;
    border-bottom:1px solid var(--linha);
    text-align:center;
    font-weight:500;
    font-size:22px;
    color:var(--grafite);
  }

  .erro{
    margin:0 0 20px;
    padding:12px 14px;
    border-radius:6px;
    background:#FCEDEC;
    color:var(--erro);
    font-size:14.5px;
    line-height:1.45;
  }

  .campo{margin-bottom:18px;}
  .campo label{
    display:block;
    margin-bottom:6px;
    font-size:14.5px;
    font-weight:600;
    color:var(--grafite);
  }
  .entrada{position:relative;}
  .entrada svg{
    position:absolute;left:13px;top:50%;
    width:18px;height:18px;
    transform:translateY(-50%);
    color:var(--cinza-escuro);
    pointer-events:none;
  }
  .entrada input{
    width:100%;height:46px;
    padding:0 14px 0 42px;
    border:1px solid var(--linha);
    border-radius:6px;
    background:var(--branco);
    font:inherit;font-size:16px;color:var(--grafite);
    outline:none;
    transition:border-color .15s ease, box-shadow .15s ease;
  }
  .entrada input::placeholder{color:#A3A2A5;}
  .entrada input:focus{border-color:var(--laranja);box-shadow:0 0 0 3px rgba(254,161,0,.22);}
  .entrada input:focus ~ svg{color:var(--grafite);}

  .lembrar{
    display:inline-flex;align-items:center;gap:8px;
    margin:2px 0 24px;
    font-size:14.5px;color:#4A494B;cursor:pointer;
  }
  .lembrar input{width:16px;height:16px;margin:0;accent-color:var(--laranja);}

  .btn-entrar{
    width:100%;height:48px;
    border:none;border-radius:6px;
    background:var(--laranja);
    color:var(--preto);
    font:inherit;font-size:17px;font-weight:600;
    cursor:pointer;
    transition:background .15s ease;
  }
  .btn-entrar:hover{background:var(--laranja-hover);}
  .btn-entrar:focus-visible,
  .lembrar input:focus-visible{outline:2px solid var(--grafite);outline-offset:2px;}

  .ajuda{
    margin:20px 0 0;
    text-align:center;
    font-size:14px;
    color:var(--cinza-escuro);
  }

  .rodape{font-size:14px;color:var(--cinza-escuro);}

  @media (max-width: 960px){
    .centro{grid-template-columns:1fr;justify-items:center;padding:32px 0;}
    .mensagem{display:none;}
    .cartao{width:100%;max-width:400px;}
    .topo,.rodape{text-align:center;}
    .topo img{margin:0 auto;}
  }
  @media (max-width: 420px){
    .tela{padding:24px 16px;}
    .cartao{padding:28px 22px 22px;}
  }
</style>
</head>
<body>

<div class="tela">

  <header class="topo">
    <img src="{{ asset('images/kaowz-logo.png') }}" alt="Kaowz Ferramentas de Corte">
  </header>

  <div class="centro">

    <section class="mensagem">
      <h1>Do pedido pago ao envio, num sistema só.</h1>
      <p>Pedidos, lotes, produção, expedição e pós-venda da Kaowz no mesmo lugar.</p>
    </section>

    <main class="cartao">
      <img class="marca" src="{{ asset('images/kaowz-logo-escura.png') }}" alt="Kaowz">
      <h2>Entre em sua conta</h2>

      @if ($errors->any())
        <p class="erro" role="alert">{{ $errors->first() }}</p>
      @endif

      <form method="POST" action="{{ route('login.store') }}">
        @csrf

        <div class="campo">
          <label for="login">Usuário ou e-mail</label>
          <div class="entrada">
            <input type="text" id="login" name="login" value="{{ old('login') }}" autocomplete="username" autocapitalize="none" spellcheck="false" required autofocus>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4.4 3.6-8 8-8s8 3.6 8 8"/></svg>
          </div>
        </div>

        <div class="campo">
          <label for="senha">Senha</label>
          <div class="entrada">
            <input type="password" id="senha" name="password" autocomplete="current-password" required>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><rect x="4" y="10" width="16" height="10" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/></svg>
          </div>
        </div>

        <label class="lembrar">
          <input type="checkbox" name="remember">
          Lembrar de mim
        </label>

        <button type="submit" class="btn-entrar">Entrar</button>
      </form>

      <p class="ajuda">Sem acesso? Peça à gestão.</p>
    </main>

  </div>

  <footer class="rodape">© {{ date('Y') }} Kaowz Ferramentas de Corte</footer>

</div>
</body>
</html>
