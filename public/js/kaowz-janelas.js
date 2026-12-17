/*
 * ERP Kaowz — janelas da área de trabalho.
 *
 * Cada tela do sistema abre numa janela (iframe do próprio ERP) encaixada
 * na área branca, ocupando-a quase toda e acompanhando o tamanho da tela.
 * Maximizar encosta a janela nas bordas da área, como um formulário
 * herdado. Várias janelas podem ficar abertas: a barra no rodapé da área
 * alterna entre elas e restaura as minimizadas. Abrir de novo uma tela que
 * já está aberta só traz a janela para a frente.
 *
 * API usada pelo menu e pelas telas (via parent.KaowzJanelas):
 *   KaowzJanelas.abrir(url, titulo)
 *   KaowzJanelas.fecharDe(window)   // fecha a janela que contém esse iframe
 */
(function () {
  'use strict';

  const area = document.getElementById('area');
  const camada = document.getElementById('camada-janelas');
  const barra = document.getElementById('barra-janelas');
  const janelas = new Map();          // id -> { el, iframe, url, titulo }
  let zTopo = 100;
  let ativa = null;
  const CHAVE_RECENTES = 'kaowz_recentes';

  const icones = {
    min: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 18h14"/></svg>',
    max: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="5" y="5" width="14" height="14" rx="1"/></svg>',
    restaurar: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="4" y="8" width="12" height="12" rx="1"/><path d="M8 8V4h12v12h-4"/></svg>',
    fechar: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 6l12 12M18 6L6 18"/></svg>',
  };

  function chave(url) {
    return new URL(url, location.origin).pathname;   // mesma tela = mesma janela, mesmo com filtros diferentes
  }

  function tituloDoDocumento(iframe, padrao) {
    try {
      const t = iframe.contentDocument && iframe.contentDocument.title;
      return t ? t.replace(/\s+—\s+ERP Kaowz$/, '') : padrao;
    } catch (e) {
      return padrao;
    }
  }

  function desenharBarra() {
    barra.innerHTML = '';
    janelas.forEach((j, id) => {
      const b = document.createElement('button');
      b.type = 'button';
      b.className = (id === ativa ? 'ativa ' : '') + (j.el.classList.contains('minimizada') ? 'minimizada' : '');
      b.title = j.titulo;
      b.innerHTML = '<span></span>';
      b.querySelector('span').textContent = j.titulo;
      b.addEventListener('click', () => {
        if (id === ativa && !j.el.classList.contains('minimizada')) minimizar(id);
        else focar(id);
      });
      barra.appendChild(b);
    });
    barra.hidden = janelas.size === 0;
    area.style.setProperty('--barra-janelas', janelas.size ? '40px' : '0px');
  }

  function focar(id) {
    const j = janelas.get(id);
    if (!j) return;
    j.el.classList.remove('minimizada');
    j.el.style.zIndex = ++zTopo;
    ativa = id;
    desenharBarra();
    marcarItemAtivo(j.url);
  }

  function abrir(url, titulo) {
    const id = chave(url);
    const existente = janelas.get(id);

    if (existente) {
      const atual = new URL(existente.iframe.src, location.origin);
      const nova = new URL(url, location.origin);
      if (atual.search !== nova.search) existente.iframe.src = nova.pathname + nova.search;
      focar(id);
      return existente;
    }

    const el = document.createElement('section');
    el.className = 'janela';
    el.setAttribute('role', 'dialog');
    el.setAttribute('aria-label', titulo);
    el.innerHTML =
      '<div class="janela-barra">' +
        '<div class="titulo"></div>' +
        '<button type="button" data-acao="min" title="Minimizar">' + icones.min + '</button>' +
        '<button type="button" data-acao="max" title="Maximizar">' + icones.max + '</button>' +
        '<button type="button" class="fechar" data-acao="fechar" title="Fechar">' + icones.fechar + '</button>' +
      '</div>' +
      '<div class="carregando">Carregando…</div>' +
      '<iframe title=""></iframe>';

    const iframe = el.querySelector('iframe');
    const rotulo = el.querySelector('.titulo');
    rotulo.textContent = titulo;
    iframe.title = titulo;

    iframe.addEventListener('load', function () {
      const carregando = el.querySelector('.carregando');
      if (carregando) carregando.remove();
      const t = tituloDoDocumento(iframe, titulo);
      rotulo.textContent = t;
      el.setAttribute('aria-label', t);
      const j = janelas.get(id);
      if (j) { j.titulo = t; desenharBarra(); }
    });

    const barraTitulo = el.querySelector('.janela-barra');
    barraTitulo.addEventListener('dblclick', e => {
      if (!e.target.closest('button')) alternarMaximizar(id);
    });
    barraTitulo.addEventListener('click', e => {
      const b = e.target.closest('button');
      if (!b) return;
      if (b.dataset.acao === 'fechar') fechar(id);
      if (b.dataset.acao === 'max') alternarMaximizar(id);
      if (b.dataset.acao === 'min') minimizar(id);
    });

    camada.appendChild(el);
    iframe.src = url;
    janelas.set(id, { el, iframe, url, titulo });
    focar(id);
    guardarRecente(url, titulo);
    return janelas.get(id);
  }

  function fechar(id) {
    const j = janelas.get(id);
    if (!j) return;
    j.el.remove();
    janelas.delete(id);
    if (ativa === id) ativa = null;
    focarMaisAlta();
  }

  function fecharDe(win) {
    janelas.forEach((j, id) => { if (j.iframe.contentWindow === win) fechar(id); });
  }

  function alternarMaximizar(id) {
    const j = janelas.get(id);
    if (!j) return;
    const max = j.el.classList.toggle('maximizada');
    const b = j.el.querySelector('[data-acao="max"]');
    b.innerHTML = max ? icones.restaurar : icones.max;
    b.title = max ? 'Restaurar' : 'Maximizar';
  }

  function minimizar(id) {
    const j = janelas.get(id);
    if (!j) return;
    j.el.classList.add('minimizada');
    if (ativa === id) ativa = null;
    focarMaisAlta();
  }

  // traz para a frente a janela visível mais alta; sem nenhuma, mostra o painel
  function focarMaisAlta() {
    const visiveis = [...janelas.entries()].filter(([, j]) => !j.el.classList.contains('minimizada'));
    if (visiveis.length) {
      visiveis.sort((a, b) => (+b[1].el.style.zIndex) - (+a[1].el.style.zIndex));
      focar(visiveis[0][0]);
    } else {
      desenharBarra();
      marcarItemAtivo(null);
    }
  }

  /* ---------- Recentes ---------- */
  function lerRecentes() {
    try { return JSON.parse(localStorage.getItem(CHAVE_RECENTES)) || []; } catch (e) { return []; }
  }
  function guardarRecente(url, titulo) {
    try {
      const id = chave(url);
      const lista = lerRecentes().filter(r => chave(r.url) !== id);
      lista.unshift({ url, titulo });
      localStorage.setItem(CHAVE_RECENTES, JSON.stringify(lista.slice(0, 12)));
    } catch (e) { /* armazenamento indisponível: segue sem recentes */ }
    desenharRecentes();
  }
  function desenharRecentes() {
    const alvo = document.getElementById('lista-recentes');
    if (!alvo) return;
    const lista = lerRecentes();
    alvo.innerHTML = '';
    if (!lista.length) {
      alvo.innerHTML = '<p class="menu-vazio">As telas que você abrir aparecem aqui.</p>';
      return;
    }
    lista.forEach(r => {
      const a = document.createElement('a');
      a.href = r.url;
      a.className = 'item-menu pronto';
      a.dataset.janelaUrl = r.url;
      a.dataset.janelaTitulo = r.titulo;
      a.innerHTML = '<span class="nome"></span>';
      a.querySelector('.nome').textContent = r.titulo;
      alvo.appendChild(a);
    });
  }

  /* ---------- Menu ---------- */
  function marcarItemAtivo(url) {
    const id = url ? chave(url) : null;
    document.querySelectorAll('.menu [data-janela-url]').forEach(a => {
      a.classList.toggle('ativo', id !== null && chave(a.dataset.janelaUrl) === id
        && new URL(a.dataset.janelaUrl, location.origin).search === new URL(url, location.origin).search);
    });
  }

  document.addEventListener('click', function (e) {
    const a = e.target.closest('[data-janela-url]');
    if (!a) return;
    e.preventDefault();
    abrir(a.dataset.janelaUrl, a.dataset.janelaTitulo || a.textContent.trim());
    document.body.classList.remove('menu-aberto');
  });

  // grupos do menu (sanfona), lembrando quais ficaram abertos
  const CHAVE_GRUPOS = 'kaowz_grupos_abertos';
  const GRUPOS_MENU = '.menu-painel[data-aba="menu"] .grupo';
  let abertos = [];
  try { abertos = JSON.parse(localStorage.getItem(CHAVE_GRUPOS)) || ['pedidos', 'catalogo']; } catch (e) { abertos = ['pedidos', 'catalogo']; }
  document.querySelectorAll(GRUPOS_MENU).forEach(g => {
    if (abertos.includes(g.dataset.grupo)) g.classList.add('aberto');
    g.querySelector('.grupo-titulo').setAttribute('aria-expanded', g.classList.contains('aberto'));
    g.querySelector('.grupo-titulo').addEventListener('click', function () {
      g.classList.toggle('aberto');
      this.setAttribute('aria-expanded', g.classList.contains('aberto'));
      const lista = [...document.querySelectorAll(GRUPOS_MENU + '.aberto')].map(x => x.dataset.grupo);
      abertos = lista;
      try { localStorage.setItem(CHAVE_GRUPOS, JSON.stringify(lista)); } catch (e) {}
    });
  });

  // busca no menu
  const buscaMenu = document.getElementById('busca-menu');
  if (buscaMenu) {
    buscaMenu.addEventListener('input', function () {
      const termo = this.value.trim().toLowerCase();
      document.querySelectorAll(GRUPOS_MENU).forEach(g => {
        let algum = false;
        g.querySelectorAll('.item-menu').forEach(i => {
          const bate = !termo || i.textContent.toLowerCase().includes(termo) || g.dataset.nome.toLowerCase().includes(termo);
          i.hidden = !bate;
          algum = algum || bate;
        });
        g.hidden = !algum;
        if (termo) g.classList.toggle('aberto', algum);
      });
      if (!termo) {
        document.querySelectorAll(GRUPOS_MENU).forEach(g => g.classList.toggle('aberto', abertos.includes(g.dataset.grupo)));
      }
      mostrarAba('menu');
    });
  }

  // abas do menu
  function mostrarAba(nome) {
    document.querySelectorAll('.menu-abas [role="tab"]').forEach(t => t.setAttribute('aria-selected', t.dataset.aba === nome));
    document.querySelectorAll('.menu-painel').forEach(p => { p.hidden = p.dataset.aba !== nome; });
  }
  document.querySelectorAll('.menu-abas [role="tab"]').forEach(t => t.addEventListener('click', () => mostrarAba(t.dataset.aba)));

  // busca do topo abre os resultados numa janela
  const formBusca = document.getElementById('form-busca');
  if (formBusca) {
    formBusca.addEventListener('submit', function (e) {
      e.preventDefault();
      const dados = new URLSearchParams(new FormData(formBusca));
      abrir(formBusca.action + '?' + dados.toString(), 'Busca');
    });
  }

  // menu do usuário
  const btnUsuario = document.getElementById('btn-usuario');
  const menuUsuario = document.getElementById('menu-usuario');
  if (btnUsuario && menuUsuario) {
    btnUsuario.addEventListener('click', e => { e.stopPropagation(); menuUsuario.hidden = !menuUsuario.hidden; });
    document.addEventListener('click', e => { if (!menuUsuario.contains(e.target)) menuUsuario.hidden = true; });
  }

  // menu no celular
  const btnMenu = document.getElementById('btn-menu-mobile');
  if (btnMenu) btnMenu.addEventListener('click', () => document.body.classList.toggle('menu-aberto'));

  desenharRecentes();

  // /dashboard?abrir=/clientes abre a tela direto (usado quando uma tela é acessada fora da janela)
  const pedir = new URLSearchParams(location.search).get('abrir');
  if (pedir && pedir.startsWith('/') && !pedir.startsWith('//')) {
    abrir(pedir, 'Carregando…');
    history.replaceState(null, '', location.pathname);
  }

  window.KaowzJanelas = { abrir, fechar, fecharDe };
})();
