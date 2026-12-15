/* assets/js/app.js - Interações do protótipo FindIt (progressive enhancement) */
(function () {
  'use strict';

  var DOMINIO_PADRAO = 'ifsp.edu.br';

  function qs(sel, ctx) { return (ctx || document).querySelector(sel); }
  function qsa(sel, ctx) { return Array.prototype.slice.call((ctx || document).querySelectorAll(sel)); }

  function normalizarEmail(valor) {
    return (valor || '').trim().toLowerCase();
  }

  function emailFormatoValido(valor) {
    return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(valor);
  }

  function dominiosPermitidos(dominio) {
    var bruto = (dominio || DOMINIO_PADRAO).toLowerCase();
    return bruto.split(',').map(function (d) { return d.trim(); }).filter(function (d) { return d.length > 0; });
  }

  function emailInstitucional(valor, dominio) {
    var v = normalizarEmail(valor);
    if (!emailFormatoValido(v)) return false;
    var dominios = dominiosPermitidos(dominio);
    for (var i = 0; i < dominios.length; i++) {
      var sufixo = '@' + dominios[i];
      if (v.slice(-sufixo.length) === sufixo) return true;
    }
    return false;
  }

  function exemploEmailDominio(dominio) {
    var dominios = dominiosPermitidos(dominio);
    var d = dominios[0] || DOMINIO_PADRAO;
    return 'nome@' + d;
  }

  function mostrarErroGeral(box, mensagem) {
    if (!box) return;
    box.textContent = mensagem;
    box.classList.remove('hidden');
  }

  function ocultarErroGeral(box) {
    if (!box) return;
    box.textContent = '';
    box.classList.add('hidden');
  }

  function marcarInvalido(campo, invalido) {
    if (!campo) return;
    if (invalido) {
      campo.setAttribute('aria-invalid', 'true');
      campo.classList.add('input-error', 'select-error', 'textarea-error');
    } else {
      campo.removeAttribute('aria-invalid');
      campo.classList.remove('input-error', 'select-error', 'textarea-error');
    }
  }

  function mostrarErroCampo(campo, mensagem) {
    if (!campo) return;
    marcarInvalido(campo, true);
    var id = campo.id ? campo.id + '-erro' : null;
    var el = id ? document.getElementById(id) : null;
    if (el) {
      el.textContent = mensagem;
      el.classList.remove('hidden');
    }
  }

  function limparErroCampo(campo) {
    if (!campo) return;
    marcarInvalido(campo, false);
    var id = campo.id ? campo.id + '-erro' : null;
    var el = id ? document.getElementById(id) : null;
    if (el) {
      el.textContent = '';
      el.classList.add('hidden');
    }
  }

  function focarPrimeiroInvalido(form) {
    var primeiro = qs('[aria-invalid="true"]', form);
    if (primeiro) primeiro.focus();
  }

  /* ---------- Login ---------- */
  function initLoginForm() {
    var form = qs('form[data-form="login"]');
    if (!form) return;
    var email = qs('#email', form);
    var senha = qs('#senha', form);
    var erroGeral = qs('#erro-geral', form) || qs('#erro-geral');
    var dominio = form.getAttribute('data-dominio') || DOMINIO_PADRAO;

    function validarEmail() {
      var v = normalizarEmail(email.value);
      if (!v) { mostrarErroCampo(email, 'Informe seu e-mail institucional.'); return false; }
      if (!emailInstitucional(v, dominio)) {
        var dominios = dominiosPermitidos(dominio);
        var exemplos = dominios.map(function (d) { return 'nome@' + d; }).join(' ou ');
        mostrarErroCampo(email, 'Use um e-mail institucional válido (ex.: ' + exemplos + ').');
        return false;
      }
      limparErroCampo(email);
      return true;
    }

    function validarSenha() {
      if (!senha.value) { mostrarErroCampo(senha, 'Informe sua senha.'); return false; }
      limparErroCampo(senha);
      return true;
    }

    email.addEventListener('blur', function () { if (email.value) validarEmail(); });
    email.addEventListener('input', function () { limparErroCampo(email); ocultarErroGeral(erroGeral); });
    senha.addEventListener('input', function () { limparErroCampo(senha); ocultarErroGeral(erroGeral); });
    senha.addEventListener('blur', function () { if (senha.value === '') { /* não reclama no blur vazio inicial */ } });

    form.addEventListener('submit', function (e) {
      ocultarErroGeral(erroGeral);
      var okEmail = validarEmail();
      var okSenha = validarSenha();
      if (!okEmail || !okSenha) {
        e.preventDefault();
        mostrarErroGeral(erroGeral, 'Revise os campos destacados e tente novamente.');
        focarPrimeiroInvalido(form);
      }
    });
  }

  /* ---------- Cadastro ---------- */
  function initCadastroForm() {
    var form = qs('form[data-form="cadastro"]');
    if (!form) return;
    var nome = qs('#nome', form);
    var email = qs('#email', form);
    var senha = qs('#senha', form);
    var confirmar = qs('#confirmar-senha', form);
    var termos = qs('#termos', form);
    var erroGeral = qs('#erro-geral', form) || qs('#erro-geral');
    var dominio = form.getAttribute('data-dominio') || DOMINIO_PADRAO;

    function validarNome() {
      var v = (nome.value || '').trim();
      if (!v) { mostrarErroCampo(nome, 'Informe seu nome completo.'); return false; }
      if (v.length < 3) { mostrarErroCampo(nome, 'O nome deve ter pelo menos 3 caracteres.'); return false; }
      limparErroCampo(nome);
      return true;
    }
    function validarEmail() {
      var v = normalizarEmail(email.value);
      if (!v) { mostrarErroCampo(email, 'Informe seu e-mail institucional.'); return false; }
      if (!emailInstitucional(v, dominio)) {
        var dominios = dominiosPermitidos(dominio);
        var exemplos = dominios.map(function (d) { return 'nome@' + d; }).join(' ou ');
        mostrarErroCampo(email, 'Use um e-mail institucional válido (ex.: ' + exemplos + ').');
        return false;
      }
      limparErroCampo(email);
      return true;
    }
    function validarSenha() {
      if (!senha.value) { mostrarErroCampo(senha, 'Crie uma senha.'); return false; }
      if (senha.value.length < 8) { mostrarErroCampo(senha, 'A senha deve ter pelo menos 8 caracteres.'); return false; }
      limparErroCampo(senha);
      return true;
    }
    function validarConfirmar() {
      if (!confirmar.value) { mostrarErroCampo(confirmar, 'Confirme sua senha.'); return false; }
      if (confirmar.value !== senha.value) { mostrarErroCampo(confirmar, 'As senhas não coincidem.'); return false; }
      limparErroCampo(confirmar);
      return true;
    }
    function validarTermos() {
      var erroTermos = qs('#erro-termos');
      if (!termos.checked) {
        if (erroTermos) { erroTermos.textContent = 'Você precisa confirmar este campo para continuar.'; erroTermos.classList.remove('hidden'); }
        termos.setAttribute('aria-invalid', 'true');
        return false;
      }
      if (erroTermos) { erroTermos.textContent = ''; erroTermos.classList.add('hidden'); }
      termos.removeAttribute('aria-invalid');
      return true;
    }

    nome.addEventListener('blur', function () { if (nome.value) validarNome(); });
    nome.addEventListener('input', function () { limparErroCampo(nome); ocultarErroGeral(erroGeral); });
    email.addEventListener('blur', function () { if (email.value) validarEmail(); });
    email.addEventListener('input', function () { limparErroCampo(email); ocultarErroGeral(erroGeral); });
    senha.addEventListener('input', function () { limparErroCampo(senha); if (confirmar.value) validarConfirmar(); ocultarErroGeral(erroGeral); });
    confirmar.addEventListener('input', function () { limparErroCampo(confirmar); ocultarErroGeral(erroGeral); });
    confirmar.addEventListener('blur', function () { if (confirmar.value) validarConfirmar(); });
    termos.addEventListener('change', function () { validarTermos(); ocultarErroGeral(erroGeral); });

    form.addEventListener('submit', function (e) {
      ocultarErroGeral(erroGeral);
      var ok = validarNome() & validarEmail() & validarSenha() & validarConfirmar() & validarTermos();
      // bitwise to evaluate all
      if (!ok) {
        e.preventDefault();
        mostrarErroGeral(erroGeral, 'Revise os campos destacados antes de continuar.');
        focarPrimeiroInvalido(form);
      }
    });
  }

  /* ---------- Consulta rápida (index) ---------- */
  function initConsultaRapida() {
    var form = qs('form[data-form="consulta-rapida"]');
    if (!form) return;
    var busca = qs('#busca-item', form);
    var categoria = qs('#categoria-item', form);
    var erro = qs('#erro-consulta-rapida', form);

    form.addEventListener('submit', function (e) {
      var termo = (busca.value || '').trim();
      var cat = (categoria.value || '').trim();
      if (!termo && !cat) {
        e.preventDefault();
        if (erro) { erro.textContent = 'Digite um termo ou escolha uma categoria para buscar.'; erro.classList.remove('hidden'); }
        busca.focus();
        return;
      }
      if (erro) { erro.textContent = ''; erro.classList.add('hidden'); }
    });

    function limpar() { if (erro) { erro.textContent = ''; erro.classList.add('hidden'); } }
    busca.addEventListener('input', limpar);
    categoria.addEventListener('change', limpar);
    busca.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') { busca.value = ''; limpar(); busca.focus(); }
    });
  }

  /* ---------- Mural: filtro em tempo real ---------- */
  function initMuralFiltros() {
    var form = qs('form[data-form="filtros-mural"]');
    var lista = qs('[data-lista-itens]');
    if (!form || !lista) return;
    var busca = qs('#busca', form);
    var categoria = qs('#categoria', form);
    var contador = qs('[data-contador-itens]');
    var vazio = qs('[data-estado-vazio]');
    var cards = qsa('[data-item-card]', lista);

    function normalizar(s) {
      return (s || '').toLowerCase().normalize ? (s || '').toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '') : (s || '').toLowerCase();
    }

    function aplicarFiltro() {
      var termo = normalizar((busca ? busca.value : '').trim());
      var cat = normalizar((categoria ? categoria.value : '').trim());
      var visiveis = 0;
      cards.forEach(function (card) {
        var texto = normalizar(card.getAttribute('data-nome') + ' ' + card.getAttribute('data-categoria') + ' ' + card.getAttribute('data-local'));
        var catCard = normalizar(card.getAttribute('data-categoria') || '');
        var okTermo = !termo || texto.indexOf(termo) !== -1;
        var okCat = !cat || catCard === cat;
        var mostrar = okTermo && okCat;
        card.style.display = mostrar ? '' : 'none';
        if (mostrar) visiveis++;
      });
      if (contador) {
        contador.textContent = String(visiveis);
      }
      if (vazio) {
        vazio.classList.toggle('hidden', visiveis !== 0);
      }
    }

    var timer = null;
    function debounceAplicar() {
      clearTimeout(timer);
      timer = setTimeout(aplicarFiltro, 200);
    }

    if (busca) {
      busca.addEventListener('input', debounceAplicar);
      busca.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
          busca.value = '';
          aplicarFiltro();
          busca.focus();
        }
      });
    }
    if (categoria) {
      categoria.addEventListener('change', aplicarFiltro);
    }

    form.addEventListener('submit', function (e) {
      // No protótipo sem backend, filtra localmente; se quiser manter GET, remova preventDefault.
      e.preventDefault();
      aplicarFiltro();
    });

    // Atualiza contador inicial
    aplicarFiltro();
  }

  /* ---------- Card clicável (mural) ---------- */
  function initCardsClicaveis() {
    var lista = qs('[data-lista-itens]');
    if (!lista) return;
    lista.addEventListener('click', function (e) {
      if (e.target.closest('a, button, input, select, textarea, label')) return;
      var card = e.target.closest('[data-item-card]');
      if (!card) return;
      var link = card.querySelector('a[href*="item.php"]');
      if (link) window.location.href = link.href;
    });
    // cursor visual
    qsa('[data-item-card]', lista).forEach(function (card) {
      card.classList.add('cursor-pointer');
    });
  }

  /* ---------- Admin: confirmação ---------- */
  function initAdminAcoes() {
    var tabela = qs('[data-admin-itens]');
    if (!tabela) return;
    tabela.addEventListener('click', function (e) {
      var btn = e.target.closest('button[data-acao]');
      if (!btn) return;
      var acao = btn.getAttribute('data-acao');
      var nome = btn.getAttribute('data-nome') || 'este item';
      if (acao === 'excluir') {
        var ok = window.confirm('Tem certeza que deseja excluir "' + nome + '"? Essa ação não pode ser desfeita.');
        if (!ok) e.preventDefault();
      }
      if (acao === 'devolver') {
        var ok2 = window.confirm('Marcar "' + nome + '" como devolvido?');
        if (!ok2) e.preventDefault();
      }
      if (acao === 'disponibilizar') {
        var ok3 = window.confirm('Marcar "' + nome + '" como disponível novamente?');
        if (!ok3) e.preventDefault();
      }
    });
  }

  /* ---------- Form de item: prévia de imagem ---------- */
  function initPreviewImagem() {
    var input = qs('#foto-item');
    var preview = qs('#preview-foto');
    var placeholder = qs('#preview-placeholder');
    if (!input || !preview) return;

    input.addEventListener('change', function () {
      var file = input.files && input.files[0];
      if (!file) {
        preview.src = '';
        preview.classList.add('hidden');
        if (placeholder) placeholder.classList.remove('hidden');
        return;
      }
      if (!file.type || file.type.indexOf('image/') !== 0) {
        mostrarErroCampo(input, 'Selecione um arquivo de imagem válido (JPG, PNG ou WEBP).');
        input.value = '';
        return;
      }
      var maxBytes = 2 * 1024 * 1024;
      if (file.size > maxBytes) {
        mostrarErroCampo(input, 'A imagem deve ter no máximo 2 MB.');
        input.value = '';
        return;
      }
      limparErroCampo(input);
      var url = URL.createObjectURL(file);
      preview.src = url;
      preview.classList.remove('hidden');
      if (placeholder) placeholder.classList.add('hidden');
      preview.onload = function () { URL.revokeObjectURL(url); };
    });
  }

  /* ---------- Form de item: validação básica ---------- */
  function initItemForm() {
    var form = qs('form[data-form="item"]');
    if (!form) return;
    var nome = qs('#nome-item', form);
    var categoria = qs('#categoria-item', form);
    var data = qs('#data-encontrado', form);
    var local = qs('#local-item', form);
    var descricao = qs('#descricao-item', form);
    var status = qs('#status-item', form);
    var foto = qs('#foto-item', form);
    var erroGeral = qs('#erro-geral', form) || qs('#erro-geral');

    function obrigatorio(campo, msg) {
      var v = (campo.value || '').trim();
      if (!v) { mostrarErroCampo(campo, msg); return false; }
      limparErroCampo(campo); return true;
    }

    [nome, local, descricao].forEach(function (campo) {
      if (!campo) return;
      campo.addEventListener('input', function () { limparErroCampo(campo); ocultarErroGeral(erroGeral); });
    });
    [categoria, data, status, foto].forEach(function (campo) {
      if (!campo) return;
      campo.addEventListener('change', function () { limparErroCampo(campo); ocultarErroGeral(erroGeral); });
    });

    form.addEventListener('submit', function (e) {
      ocultarErroGeral(erroGeral);
      var ok = true;
      if (!obrigatorio(nome, 'Informe o nome do item.')) ok = false;
      if (!obrigatorio(categoria, 'Selecione uma categoria.')) ok = false;
      if (!obrigatorio(data, 'Informe a data em que o item foi encontrado.')) ok = false;
      if (!obrigatorio(local, 'Informe o local onde o item foi encontrado.')) ok = false;
      if (!obrigatorio(descricao, 'Descreva o item.')) ok = false;
      if (!obrigatorio(status, 'Selecione o status.')) ok = false;
      // Foto: obrigatória no cadastro real; no protótipo avisamos mas não bloqueamos se já houver fluxo de edição.
      if (foto && !foto.value && form.getAttribute('data-modo') !== 'edicao') {
        mostrarErroCampo(foto, 'Selecione uma foto do item.');
        ok = false;
      }
      if (!ok) {
        e.preventDefault();
        mostrarErroGeral(erroGeral, 'Revise os campos destacados antes de salvar.');
        focarPrimeiroInvalido(form);
      }
    });
  }

  /* ---------- Acessibilidade: foco em âncoras ---------- */
  function initAnchorFocus() {
    document.addEventListener('click', function (e) {
      var a = e.target.closest('a[href^="#"]');
      if (!a) return;
      var id = a.getAttribute('href');
      if (!id || id === '#') return;
      var alvo = qs(id);
      if (!alvo) return;
      // deixa o navegador rolar, depois foca
      setTimeout(function () {
        if (!alvo.hasAttribute('tabindex')) alvo.setAttribute('tabindex', '-1');
        try { alvo.focus({ preventScroll: true }); } catch (err) { alvo.focus(); }
      }, 50);
    });
  }

  document.addEventListener('DOMContentLoaded', function () {
    initLoginForm();
    initCadastroForm();
    initConsultaRapida();
    initMuralFiltros();
    initCardsClicaveis();
    initAdminAcoes();
    initPreviewImagem();
    initItemForm();
    initAnchorFocus();
  });
})();
