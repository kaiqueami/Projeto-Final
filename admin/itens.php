<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/auth.php';
exigirAdmin(); ?>
<!DOCTYPE html>
<html lang="pt-BR" data-theme="light">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Administração de itens do mural - FindIt.">
  <title>Administração de itens — FindIt</title>
  <link href="https://cdn.jsdelivr.net/npm/flyonui@2.4.1/flyonui.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
  <link rel="stylesheet" href="../assets/css/estilo.css">
</head>
<body class="min-h-screen bg-base-200 text-base-content font-[system-ui,-apple-system,'Segoe_UI',Roboto,'Helvetica_Neue',Arial,sans-serif]">
  <a class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-[100] btn btn-primary shadow-lg" href="#conteudo-principal">Pular para o conteúdo</a>

  <header class="bg-base-100 border-b border-base-300/60 sticky top-0 z-50">
    <nav class="navbar mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 min-h-[72px]" aria-label="Navegação principal">
      <div class="navbar-start gap-3">
        <a href="../mural.php" class="flex items-center gap-2 text-2xl font-extrabold tracking-tight" aria-label="FindIt - mural">
          <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-primary text-primary-content" aria-hidden="true">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="7"></circle><path d="m20 20-3.5-3.5"></path><path d="M8 11h6"></path><path d="M11 8v6"></path></svg>
          </span>
          <span>Find<span class="text-primary">It</span></span>
        </a>
      </div>
      <div class="navbar-center hidden md:flex">
        <ul class="menu menu-horizontal gap-1 px-1 text-[0.95rem] font-medium">
          <li><a href="../mural.php" class="rounded-lg">Mural</a></li>
          <li><a href="itens.php" class="rounded-lg bg-primary/10 text-primary font-semibold" aria-current="page">Administração</a></li>
        </ul>
      </div>
      <div class="navbar-end gap-3">
        <span class="hidden sm:inline text-sm text-base-content/70"><?= e(usuarioAtual()['nome'] ?? 'Secretaria') ?></span>
        <a href="../logout.php" class="btn btn-ghost btn-sm font-semibold">Sair</a>
      </div>
    </nav>
    <div class="border-t border-base-300/50 md:hidden">
      <ul class="menu menu-horizontal flex-wrap justify-center gap-1 px-4 py-2 text-sm font-medium">
        <li><a href="../mural.php" class="rounded-lg">Mural</a></li>
        <li><a href="itens.php" class="rounded-lg bg-primary/10 text-primary font-semibold" aria-current="page">Administração</a></li>
      </ul>
    </div>
  </header>

  <main id="conteudo-principal" tabindex="-1" class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-8 sm:py-10">
    <?= exibirFlash() ?>
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
      <div>
        <p class="text-sm font-semibold text-primary uppercase tracking-wider">Administração</p>
        <h1 class="mt-2 text-3xl sm:text-4xl font-extrabold tracking-tight text-base-content">Itens do mural</h1>
        <p class="mt-3 text-base-content/70 max-w-2xl">Cadastre, edite, marque como devolvido ou remova itens achados.</p>
      </div>
      <a href="item-form.php" class="btn btn-primary font-semibold">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"></path><path d="M12 5v14"></path></svg>
        Novo item
      </a>
    </div>

    <!-- Resumo -->
    <div class="mt-8 grid gap-4 sm:grid-cols-3">
      <div class="rounded-2xl bg-base-100 border border-base-300/60 p-5">
        <p class="text-sm text-base-content/65">Total de itens</p>
        <p class="mt-1 text-3xl font-extrabold text-base-content">13</p>
      </div>
      <div class="rounded-2xl bg-base-100 border border-base-300/60 p-5">
        <p class="text-sm text-base-content/65">Disponíveis</p>
        <p class="mt-1 text-3xl font-extrabold text-success">9</p>
      </div>
      <div class="rounded-2xl bg-base-100 border border-base-300/60 p-5">
        <p class="text-sm text-base-content/65">Devolvidos</p>
        <p class="mt-1 text-3xl font-extrabold text-warning">4</p>
      </div>
    </div>

    <!-- Filtro admin -->
    <section class="mt-8 card bg-base-100 border border-base-300/60 shadow-sm" aria-labelledby="titulo-filtro-admin">
      <div class="card-body p-4 sm:p-6">
        <h2 id="titulo-filtro-admin" class="text-lg font-bold text-base-content mb-4">Filtrar itens</h2>
        <form action="itens.php" method="get" class="grid gap-4 md:grid-cols-[1fr_220px_220px_auto] md:items-end">
          <div>
            <label class="label-text font-medium mb-1.5 block" for="busca-admin">Buscar por nome</label>
            <input id="busca-admin" name="q" type="search" class="input input-bordered w-full" placeholder="Ex.: mochila, chave">
          </div>
          <div>
            <label class="label-text font-medium mb-1.5 block" for="categoria-admin">Categoria</label>
            <select id="categoria-admin" name="categoria" class="select select-bordered w-full">
              <option value="">Todas</option>
              <option value="mochila">Mochila</option>
              <option value="eletronico">Eletrônico</option>
              <option value="documento">Documento</option>
              <option value="chave">Chave</option>
              <option value="roupa">Roupa</option>
              <option value="outro">Outro</option>
            </select>
          </div>
          <div>
            <label class="label-text font-medium mb-1.5 block" for="status-admin">Status</label>
            <select id="status-admin" name="status" class="select select-bordered w-full">
              <option value="">Todos</option>
              <option value="disponivel">Disponível</option>
              <option value="devolvido">Devolvido</option>
            </select>
          </div>
          <button type="submit" class="btn btn-primary font-semibold">Filtrar</button>
        </form>
      </div>
    </section>

    <!-- Tabela/lista -->
    <section class="mt-8 card bg-base-100 border border-base-300/60 shadow-sm overflow-hidden" aria-labelledby="titulo-tabela-itens">
      <div class="px-4 sm:px-6 py-4 border-b border-base-300/60 flex items-center justify-between gap-3">
        <h2 id="titulo-tabela-itens" class="text-lg font-bold text-base-content">Lista de itens</h2>
        <p class="text-sm text-base-content/60">Dados fictícios</p>
      </div>

      <div class="overflow-x-auto">
        <table class="table" data-admin-itens>
          <thead>
            <tr>
              <th>Item</th>
              <th>Categoria</th>
              <th>Local</th>
              <th>Data</th>
              <th>Status</th>
              <th class="text-right">Ações</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>
                <div class="font-semibold text-base-content">Mochila preta com caderno</div>
                <div class="text-xs text-base-content/55">#1</div>
              </td>
              <td>Mochila</td>
              <td>Biblioteca</td>
              <td><time datetime="2026-05-12">12/05/2026</time></td>
              <td><span class="badge badge-success badge-soft badge-sm font-semibold">Disponível</span></td>
              <td>
                <div class="flex justify-end gap-2 flex-wrap">
                  <a href="item-form.php?id=1" class="btn btn-ghost btn-xs font-semibold">Editar</a>
                  <button type="button" class="btn btn-soft btn-warning btn-xs font-semibold" aria-label="Marcar Mochila preta com caderno como devolvido" data-acao="devolver" data-nome="Mochila preta com caderno">Marcar devolvido</button>
                  <button type="button" class="btn btn-soft btn-error btn-xs font-semibold" aria-label="Excluir Mochila preta com caderno" data-acao="excluir" data-nome="Mochila preta com caderno">Excluir</button>
                </div>
              </td>
            </tr>
            <tr>
              <td>
                <div class="font-semibold text-base-content">Chave com chaveiro azul</div>
                <div class="text-xs text-base-content/55">#2</div>
              </td>
              <td>Chave</td>
              <td>Bloco B, corredor</td>
              <td><time datetime="2026-05-10">10/05/2026</time></td>
              <td><span class="badge badge-success badge-soft badge-sm font-semibold">Disponível</span></td>
              <td>
                <div class="flex justify-end gap-2 flex-wrap">
                  <a href="item-form.php?id=2" class="btn btn-ghost btn-xs font-semibold">Editar</a>
                  <button type="button" class="btn btn-soft btn-warning btn-xs font-semibold" data-acao="devolver" data-nome="este item">Marcar devolvido</button>
                  <button type="button" class="btn btn-soft btn-error btn-xs font-semibold" data-acao="excluir" data-nome="este item">Excluir</button>
                </div>
              </td>
            </tr>
            <tr>
              <td>
                <div class="font-semibold text-base-content">Garrafa térmica azul</div>
                <div class="text-xs text-base-content/55">#3</div>
              </td>
              <td>Outro</td>
              <td>Refeitório</td>
              <td><time datetime="2026-05-09">09/05/2026</time></td>
              <td><span class="badge badge-success badge-soft badge-sm font-semibold">Disponível</span></td>
              <td>
                <div class="flex justify-end gap-2 flex-wrap">
                  <a href="item-form.php?id=3" class="btn btn-ghost btn-xs font-semibold">Editar</a>
                  <button type="button" class="btn btn-soft btn-warning btn-xs font-semibold" data-acao="devolver" data-nome="este item">Marcar devolvido</button>
                  <button type="button" class="btn btn-soft btn-error btn-xs font-semibold" data-acao="excluir" data-nome="este item">Excluir</button>
                </div>
              </td>
            </tr>
            <tr>
              <td>
                <div class="font-semibold text-base-content">Cartão de identificação</div>
                <div class="text-xs text-base-content/55">#5</div>
              </td>
              <td>Documento</td>
              <td>Secretaria</td>
              <td><time datetime="2026-05-08">08/05/2026</time></td>
              <td><span class="badge badge-warning badge-soft badge-sm font-semibold">Devolvido</span></td>
              <td>
                <div class="flex justify-end gap-2 flex-wrap">
                  <a href="item-form.php?id=5" class="btn btn-ghost btn-xs font-semibold">Editar</a>
                  <button type="button" class="btn btn-soft btn-success btn-xs font-semibold" data-acao="disponibilizar" data-nome="Cartão de identificação">Marcar disponível</button>
                  <button type="button" class="btn btn-soft btn-error btn-xs font-semibold" data-acao="excluir" data-nome="este item">Excluir</button>
                </div>
              </td>
            </tr>
            <tr>
              <td>
                <div class="font-semibold text-base-content">Fone de ouvido preto</div>
                <div class="text-xs text-base-content/55">#4</div>
              </td>
              <td>Eletrônico</td>
              <td>Laboratório 2</td>
              <td><time datetime="2026-05-07">07/05/2026</time></td>
              <td><span class="badge badge-success badge-soft badge-sm font-semibold">Disponível</span></td>
              <td>
                <div class="flex justify-end gap-2 flex-wrap">
                  <a href="item-form.php?id=4" class="btn btn-ghost btn-xs font-semibold">Editar</a>
                  <button type="button" class="btn btn-soft btn-warning btn-xs font-semibold" data-acao="devolver" data-nome="este item">Marcar devolvido</button>
                  <button type="button" class="btn btn-soft btn-error btn-xs font-semibold" data-acao="excluir" data-nome="este item">Excluir</button>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <div class="px-4 sm:px-6 py-4 border-t border-base-300/60 flex flex-col sm:flex-row items-center justify-between gap-3">
        <p class="text-sm text-base-content/65">Mostrando 5 de 13 itens (exemplo)</p>
        <div class="join">
          <button type="button" class="join-item btn btn-sm btn-disabled" disabled>Anterior</button>
          <button type="button" class="join-item btn btn-sm btn-primary" aria-current="page">1</button>
          <button type="button" class="join-item btn btn-sm">2</button>
          <button type="button" class="join-item btn btn-sm">3</button>
          <button type="button" class="join-item btn btn-sm">Próxima</button>
        </div>
      </div>
    </section>

    <p class="mt-4 text-sm text-base-content/60">
      * Protótipo: os botões de status/exclusão são apenas visuais nesta versão (sem backend).
    </p>
  </main>

  <footer class="border-t border-base-300/60 bg-base-100 mt-8">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-6 text-sm text-base-content/60 flex flex-col sm:flex-row gap-2 sm:items-center sm:justify-between">
      <p>&copy; 2026 FindIt — Administração</p>
      <a href="../mural.php" class="link link-hover">Voltar ao mural</a>
    </div>
  </footer>
  
  <script src="../assets/js/app.js" defer></script>
</body>
</html>
