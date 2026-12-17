<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('titulo') — ERP Kaowz</title>
  <link rel="icon" href="{{ asset('favicon.ico') }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Barlow:wght@400;500;600;700&family=Barlow+Condensed:wght@600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/kaowz.css') }}?v={{ filemtime(public_path('css/kaowz.css')) }}">
  <script>
    // As telas do ERP vivem dentro de janelas. Se esta tela foi aberta
    // direto no navegador, volta para o painel e abre a janela lá.
    if (window.top === window.self) {
      window.location.replace(@js(route('dashboard')) + '?abrir=' + encodeURIComponent(location.pathname + location.search));
    }
  </script>
</head>
<body class="janela-conteudo">
  <div class="jc">
    @if (session('sucesso') || session('sucesso_titulo'))
      <div class="aviso sucesso" role="status">{{ session('sucesso') ?? session('sucesso_titulo') }}</div>
    @endif

    @yield('conteudo')
  </div>

  <script>
    // Links marcados com data-janela-url abrem em outra janela da área de trabalho.
    document.addEventListener('click', function (e) {
      const a = e.target.closest('[data-janela-url]');
      if (!a || !window.parent.KaowzJanelas) return;
      e.preventDefault();
      window.parent.KaowzJanelas.abrir(a.dataset.janelaUrl, a.dataset.janelaTitulo || a.textContent.trim());
    });

    // Formulários em diálogo: botão "novo" limpa; botão "editar" preenche com os dados da linha.
    window.Formulario = {
      abrir(id, dados, acao, metodo) {
        const dialog = document.getElementById(id);
        const form = dialog.querySelector('form');
        form.querySelectorAll('input, select, textarea').forEach(el => {
          if (el.type === 'hidden') return;
          if (el.type === 'checkbox' || el.type === 'radio') el.checked = false;
          else if (el.tagName === 'SELECT') el.selectedIndex = 0;
          else el.value = '';
        });
        dialog.querySelectorAll('.erro-campo, .aviso.erro').forEach(el => el.remove());
        dialog.querySelectorAll('.com-erro').forEach(el => el.classList.remove('com-erro'));
        form.action = acao;
        form.querySelector('[name="_method"]').value = metodo || 'POST';
        dialog.querySelectorAll('[data-modo]').forEach(el => { el.hidden = el.dataset.modo !== (metodo === 'PUT' ? 'editar' : 'novo'); });
        Object.entries(dados || {}).forEach(([campo, valor]) => {
          const el = form.elements[campo];
          if (!el) return;
          if (typeof RadioNodeList !== 'undefined' && el instanceof RadioNodeList) {
            el.value = valor ?? '';
            form.dispatchEvent(new Event('change', { bubbles: true }));
            return;
          }
          if (el.type === 'checkbox') el.checked = !!valor;
          else el.value = valor ?? '';
          el.dispatchEvent(new Event('change', { bubbles: true }));
        });
        dialog.showModal();
        const primeiro = form.querySelector('input:not([type=hidden]):not([disabled]), select, textarea');
        if (primeiro) primeiro.focus();
      },
    };
    document.addEventListener('click', function (e) {
      const b = e.target.closest('[data-fechar-dialogo]');
      if (b) b.closest('dialog').close();
    });
  </script>
  @stack('scripts')
</body>
</html>
