<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/auth.php';
exigirLogin(); ?>
<!DOCTYPE html>
<html lang="pt-BR" data-theme="light">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Mural de objetos achados do campus - FindIt.">
  <title>Mural — FindIt</title>
  <link href="https://cdn.jsdelivr.net/npm/flyonui@2.4.1/flyonui.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
  <link rel="stylesheet" href="assets/css/estilo.css">
</head>
<body class="min-h-screen bg-base-200 text-base-content font-[system-ui,-apple-system,'Segoe_UI',Roboto,'Helvetica_Neue',Arial,sans-serif]">
  <a class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-[100] btn btn-primary shadow-lg" href="#conteudo-principal">Pular para o conteúdo</a>

  <header class="bg-base-100 border-b border-base-300/60 sticky top-0 z-50">
    <nav class="navbar mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 min-h-[72px]" aria-label="Navegação principal">
      <div class="navbar-start gap-3">
        <a href="mural.php" class="flex items-center gap-2 text-2xl font-extrabold tracking-tight" aria-label="FindIt - mural">
          <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-primary text-primary-content" aria-hidden="true">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="7"></circle><path d="m20 20-3.5-3.5"></path><path d="M8 11h6"></path><path d="M11 8v6"></path></svg>
          </span>
          <span>Find<span class="text-primary">It</span></span>
        </a>
      </div>
      <div class="navbar-center hidden md:flex">
        <ul class="menu menu-horizontal gap-1 px-1 text-[0.95rem] font-medium">
          <li><a href="mural.php" class="rounded-lg bg-primary/10 text-primary font-semibold" aria-current="page">Mural</a></li>
          <li><a href="admin/itens.php" class="rounded-lg">Administração</a></li>
        </ul>
      </div>
      <div class="navbar-end gap-3">
        <div class="hidden sm:flex items-center gap-2 text-sm text-base-content/70 mr-1">
          <span class="avatar placeholder">
            <span class="bg-primary/10 text-primary rounded-full w-9 h-9 flex items-center justify-center font-semibold"><?= e(mb_substr(usuarioAtual()['nome'] ?? '', 0, 1)) ?></span>
          </span>
          <span class="max-w-[140px] truncate"><?= e(usuarioAtual()['nome'] ?? '') ?></span>
        </div>
        <a href="logout.php" class="btn btn-ghost btn-sm font-semibold">Sair</a>
      </div>
    </nav>
    <div class="border-t border-base-300/50 md:hidden">
      <ul class="menu menu-horizontal flex-wrap justify-center gap-1 px-4 py-2 text-sm font-medium">
        <li><a href="mural.php" class="rounded-lg bg-primary/10 text-primary font-semibold" aria-current="page">Mural</a></li>
        <li><a href="admin/itens.php" class="rounded-lg">Administração</a></li>
      </ul>
    </div>
  </header>

  <main id="conteudo-principal" tabindex="-1" class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-8 sm:py-10">
    <?= exibirFlash() ?>
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
      <div>
        <p class="text-sm font-semibold text-primary uppercase tracking-wider">Mural do campus</p>
        <h1 class="mt-2 text-3xl sm:text-4xl font-extrabold tracking-tight text-base-content">Objetos achados</h1>
        <p class="mt-3 text-base-content/70 max-w-2xl">Consulte os itens entregues à secretaria. Encontrou algo seu? Abra o item para ver como retirar.</p>
      </div>
      <div class="rounded-2xl bg-base-100 border border-base-300/60 px-4 py-3 text-sm">
        <span class="text-base-content/65">Mostrando</span> <strong class="text-base-content" data-contador-itens>8</strong> <span class="text-base-content/65">itens encontrados (nesta página)</span>
      </div>
    </div>

    <!-- Filtros -->
    <section class="mt-8 card bg-base-100 border border-base-300/60 shadow-sm" aria-labelledby="titulo-filtros">
      <div class="card-body p-4 sm:p-6">
        <div class="flex items-center justify-between gap-3 mb-4">
          <div>
            <h2 id="titulo-filtros" class="text-lg font-bold text-base-content">Buscar itens</h2>
            <p class="text-sm text-base-content/65">Filtre por nome ou categoria para encontrar mais rápido.</p>
          </div>
          <a href="mural.php" class="link link-hover text-sm text-primary font-medium">Limpar filtros</a>
        </div>

        <form action="mural.php" method="get" class="grid gap-4 md:grid-cols-[1fr_220px_auto] md:items-end" data-form="filtros-mural">
          <div>
            <label class="label-text font-medium mb-1.5 block" for="busca">Buscar por nome</label>
            <div class="relative">
              <span class="absolute inset-y-0 left-3 flex items-center text-base-content/45 pointer-events-none" aria-hidden="true">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><path d="m21 21-4.3-4.3"></path></svg>
              </span>
              <input id="busca" name="q" type="search" class="input input-bordered w-full pl-10" placeholder="Ex.: mochila, garrafa, chave" value="">
            </div>
          </div>
          <div>
            <label class="label-text font-medium mb-1.5 block" for="categoria">Categoria</label>
            <select id="categoria" name="categoria" class="select select-bordered w-full">
              <option value="" selected>Todas as categorias</option>
              <option value="mochila">Mochila</option>
              <option value="eletronico">Eletrônico</option>
              <option value="documento">Documento</option>
              <option value="chave">Chave</option>
              <option value="roupa">Roupa</option>
              <option value="outro">Outro</option>
            </select>
          </div>
          <div class="flex gap-2">
            <button type="submit" class="btn btn-primary font-semibold w-full md:w-auto">Filtrar</button>
          </div>
        </form>

        <div class="mt-4 flex flex-wrap gap-2" aria-label="Atalhos de categoria">
          <span class="text-sm text-base-content/60 self-center mr-1">Atalhos:</span>
          <a href="mural.php" class="badge badge-primary badge-soft font-medium px-3 py-3">Todas</a>
          <a href="mural.php?categoria=mochila" class="badge badge-soft badge-neutral font-medium px-3 py-3 hover:badge-primary">Mochila</a>
          <a href="mural.php?categoria=eletronico" class="badge badge-soft badge-neutral font-medium px-3 py-3 hover:badge-primary">Eletrônico</a>
          <a href="mural.php?categoria=documento" class="badge badge-soft badge-neutral font-medium px-3 py-3 hover:badge-primary">Documento</a>
          <a href="mural.php?categoria=chave" class="badge badge-soft badge-neutral font-medium px-3 py-3 hover:badge-primary">Chave</a>
          <a href="mural.php?categoria=roupa" class="badge badge-soft badge-neutral font-medium px-3 py-3 hover:badge-primary">Roupa</a>
          <a href="mural.php?categoria=outro" class="badge badge-soft badge-neutral font-medium px-3 py-3 hover:badge-primary">Outro</a>
        </div>
      </div>
    </section>

    <!-- Lista de itens -->
    <section class="mt-8" aria-labelledby="titulo-lista-itens">
      <div class="flex items-center justify-between gap-3 mb-5">
        <h2 id="titulo-lista-itens" class="text-xl font-bold text-base-content">Itens encontrados</h2>
        <p class="text-sm text-base-content/60">Página 1 de 2</p>
      </div>

      <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4" data-lista-itens>
        <!-- Card 1 -->
        <article class="card bg-base-100 border border-base-300/70 shadow-sm hover:shadow-md transition-shadow" data-item-card data-nome="Mochila preta com caderno" data-categoria="mochila" data-local="Biblioteca">
          <figure class="h-48 bg-gradient-to-br from-slate-100 to-slate-200 flex items-center justify-center text-slate-500">
            <div class="text-center">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-14 w-14 mx-auto" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 10a4 4 0 0 1 4-4h8a4 4 0 0 1 4 4v8a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2z"></path><path d="M9 6V4"></path><path d="M15 6V4"></path><path d="M9 10h6"></path><path d="M9 14h4"></path></svg>
              <span class="block mt-2 text-xs font-medium">Foto do item</span>
            </div>
          </figure>
          <div class="card-body gap-3">
            <div class="flex items-center justify-between gap-2">
              <span class="badge badge-soft badge-neutral badge-sm">Mochila</span>
              <span class="badge badge-success badge-soft badge-sm font-semibold">Disponível</span>
            </div>
            <h3 class="card-title text-lg leading-snug">
              <a href="item.php?id=1" class="link-hover text-base-content">Mochila preta com caderno</a>
            </h3>
            <dl class="space-y-1.5 text-sm text-base-content/70">
              <div class="flex gap-2"><dt class="font-medium text-base-content/80 min-w-[44px]">Local:</dt><dd>Biblioteca</dd></div>
              <div class="flex gap-2"><dt class="font-medium text-base-content/80 min-w-[44px]">Data:</dt><dd><time datetime="2026-05-12">12/05/2026</time></dd></div>
            </dl>
            <div class="card-actions mt-2">
              <a href="item.php?id=1" class="btn btn-primary btn-sm btn-soft font-semibold w-full">Ver detalhes</a>
            </div>
          </div>
        </article>

        <!-- Card 2 -->
        <article class="card bg-base-100 border border-base-300/70 shadow-sm hover:shadow-md transition-shadow" data-item-card data-nome="Chave com chaveiro azul" data-categoria="chave" data-local="Bloco B, corredor">
          <figure class="h-48 bg-gradient-to-br from-amber-50 to-orange-100 flex items-center justify-center text-amber-600">
            <div class="text-center">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-14 w-14 mx-auto" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 2l-2 2"></path><path d="M7 7l1.5 1.5"></path><path d="M10 10a5 5 0 1 0 7 7l2-2a5 5 0 0 0-7-7z"></path><path d="M8 8 2 14a3 3 0 0 0 4 4l6-6"></path></svg>
              <span class="block mt-2 text-xs font-medium">Foto do item</span>
            </div>
          </figure>
          <div class="card-body gap-3">
            <div class="flex items-center justify-between gap-2">
              <span class="badge badge-soft badge-neutral badge-sm">Chave</span>
              <span class="badge badge-success badge-soft badge-sm font-semibold">Disponível</span>
            </div>
            <h3 class="card-title text-lg leading-snug"><a href="item.php?id=2" class="link-hover text-base-content">Chave com chaveiro azul</a></h3>
            <dl class="space-y-1.5 text-sm text-base-content/70">
              <div class="flex gap-2"><dt class="font-medium text-base-content/80 min-w-[44px]">Local:</dt><dd>Bloco B, corredor</dd></div>
              <div class="flex gap-2"><dt class="font-medium text-base-content/80 min-w-[44px]">Data:</dt><dd><time datetime="2026-05-10">10/05/2026</time></dd></div>
            </dl>
            <div class="card-actions mt-2">
              <a href="item.php?id=2" class="btn btn-primary btn-sm btn-soft font-semibold w-full">Ver detalhes</a>
            </div>
          </div>
        </article>

        <!-- Card 3 -->
        <article class="card bg-base-100 border border-base-300/70 shadow-sm hover:shadow-md transition-shadow" data-item-card data-nome="Garrafa térmica azul" data-categoria="outro" data-local="Refeitório">
          <figure class="h-48 bg-gradient-to-br from-sky-50 to-blue-100 flex items-center justify-center text-sky-600">
            <div class="text-center">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-14 w-14 mx-auto" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 8a2 2 0 0 0 0-4 2 2 0 0 0-4 0 2 2 0 0 0-4 0 2 2 0 0 0-4 0 2 2 0 0 0 0 4"></path><path d="M10 22 7 8"></path><path d="m14 22 3-14"></path><path d="M8 13h8"></path><path d="M9 17h6"></path></svg>
              <span class="block mt-2 text-xs font-medium">Foto do item</span>
            </div>
          </figure>
          <div class="card-body gap-3">
            <div class="flex items-center justify-between gap-2">
              <span class="badge badge-soft badge-neutral badge-sm">Outro</span>
              <span class="badge badge-success badge-soft badge-sm font-semibold">Disponível</span>
            </div>
            <h3 class="card-title text-lg leading-snug"><a href="item.php?id=3" class="link-hover text-base-content">Garrafa térmica azul</a></h3>
            <dl class="space-y-1.5 text-sm text-base-content/70">
              <div class="flex gap-2"><dt class="font-medium text-base-content/80 min-w-[44px]">Local:</dt><dd>Refeitório</dd></div>
              <div class="flex gap-2"><dt class="font-medium text-base-content/80 min-w-[44px]">Data:</dt><dd><time datetime="2026-05-09">09/05/2026</time></dd></div>
            </dl>
            <div class="card-actions mt-2">
              <a href="item.php?id=3" class="btn btn-primary btn-sm btn-soft font-semibold w-full">Ver detalhes</a>
            </div>
          </div>
        </article>

        <!-- Card 4 -->
        <article class="card bg-base-100 border border-base-300/70 shadow-sm hover:shadow-md transition-shadow" data-item-card data-nome="Fone de ouvido preto" data-categoria="eletronico" data-local="Laboratório 2">
          <figure class="h-48 bg-gradient-to-br from-violet-50 to-purple-100 flex items-center justify-center text-violet-600">
            <div class="text-center">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-14 w-14 mx-auto" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 14h3a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-7a9 9 0 0 1 18 0v7a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3"></path></svg>
              <span class="block mt-2 text-xs font-medium">Foto do item</span>
            </div>
          </figure>
          <div class="card-body gap-3">
            <div class="flex items-center justify-between gap-2">
              <span class="badge badge-soft badge-neutral badge-sm">Eletrônico</span>
              <span class="badge badge-success badge-soft badge-sm font-semibold">Disponível</span>
            </div>
            <h3 class="card-title text-lg leading-snug"><a href="item.php?id=4" class="link-hover text-base-content">Fone de ouvido preto</a></h3>
            <dl class="space-y-1.5 text-sm text-base-content/70">
              <div class="flex gap-2"><dt class="font-medium text-base-content/80 min-w-[44px]">Local:</dt><dd>Laboratório 2</dd></div>
              <div class="flex gap-2"><dt class="font-medium text-base-content/80 min-w-[44px]">Data:</dt><dd><time datetime="2026-05-07">07/05/2026</time></dd></div>
            </dl>
            <div class="card-actions mt-2">
              <a href="item.php?id=4" class="btn btn-primary btn-sm btn-soft font-semibold w-full">Ver detalhes</a>
            </div>
          </div>
        </article>

        <!-- Card 5 -->
        <article class="card bg-base-100 border border-base-300/70 shadow-sm hover:shadow-md transition-shadow" data-item-card data-nome="Cartão de identificação" data-categoria="documento" data-local="Secretaria">
          <figure class="h-48 bg-gradient-to-br from-emerald-50 to-green-100 flex items-center justify-center text-emerald-700">
            <div class="text-center">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-14 w-14 mx-auto" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="4" width="20" height="14" rx="2"></rect><path d="M2 10h20"></path></svg>
              <span class="block mt-2 text-xs font-medium">Foto do item</span>
            </div>
          </figure>
          <div class="card-body gap-3">
            <div class="flex items-center justify-between gap-2">
              <span class="badge badge-soft badge-neutral badge-sm">Documento</span>
              <span class="badge badge-warning badge-soft badge-sm font-semibold">Devolvido</span>
            </div>
            <h3 class="card-title text-lg leading-snug"><a href="item.php?id=5" class="link-hover text-base-content">Cartão de identificação</a></h3>
            <dl class="space-y-1.5 text-sm text-base-content/70">
              <div class="flex gap-2"><dt class="font-medium text-base-content/80 min-w-[44px]">Local:</dt><dd>Secretaria</dd></div>
              <div class="flex gap-2"><dt class="font-medium text-base-content/80 min-w-[44px]">Data:</dt><dd><time datetime="2026-05-08">08/05/2026</time></dd></div>
            </dl>
            <div class="card-actions mt-2">
              <a href="item.php?id=5" class="btn btn-primary btn-sm btn-soft font-semibold w-full">Ver detalhes</a>
            </div>
          </div>
        </article>

        <!-- Card 6 -->
        <article class="card bg-base-100 border border-base-300/70 shadow-sm hover:shadow-md transition-shadow" data-item-card data-nome="Jaqueta jeans" data-categoria="roupa" data-local="Sala 204, Bloco C">
          <figure class="h-48 bg-gradient-to-br from-rose-50 to-pink-100 flex items-center justify-center text-rose-600">
            <div class="text-center">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-14 w-14 mx-auto" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 2v6"></path><path d="m4.93 10.93 4.24 4.24"></path><path d="M2 18h6"></path><path d="m19.07 10.93-4.24 4.24"></path><path d="M22 18h-6"></path><path d="m9 22 3-8 3 8"></path></svg>
              <span class="block mt-2 text-xs font-medium">Foto do item</span>
            </div>
          </figure>
          <div class="card-body gap-3">
            <div class="flex items-center justify-between gap-2">
              <span class="badge badge-soft badge-neutral badge-sm">Roupa</span>
              <span class="badge badge-success badge-soft badge-sm font-semibold">Disponível</span>
            </div>
            <h3 class="card-title text-lg leading-snug"><a href="item.php?id=6" class="link-hover text-base-content">Jaqueta jeans</a></h3>
            <dl class="space-y-1.5 text-sm text-base-content/70">
              <div class="flex gap-2"><dt class="font-medium text-base-content/80 min-w-[44px]">Local:</dt><dd>Sala 204, Bloco C</dd></div>
              <div class="flex gap-2"><dt class="font-medium text-base-content/80 min-w-[44px]">Data:</dt><dd><time datetime="2026-05-06">06/05/2026</time></dd></div>
            </dl>
            <div class="card-actions mt-2">
              <a href="item.php?id=6" class="btn btn-primary btn-sm btn-soft font-semibold w-full">Ver detalhes</a>
            </div>
          </div>
        </article>

        <!-- Card 7 -->
        <article class="card bg-base-100 border border-base-300/70 shadow-sm hover:shadow-md transition-shadow" data-item-card data-nome="Carregador USB-C branco" data-categoria="eletronico" data-local="Biblioteca, mesa 3">
          <figure class="h-48 bg-gradient-to-br from-cyan-50 to-sky-100 flex items-center justify-center text-cyan-700">
            <div class="text-center">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-14 w-14 mx-auto" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="14" height="20" x="5" y="2" rx="2" ry="2"></rect><path d="M12 18h.01"></path></svg>
              <span class="block mt-2 text-xs font-medium">Foto do item</span>
            </div>
          </figure>
          <div class="card-body gap-3">
            <div class="flex items-center justify-between gap-2">
              <span class="badge badge-soft badge-neutral badge-sm">Eletrônico</span>
              <span class="badge badge-success badge-soft badge-sm font-semibold">Disponível</span>
            </div>
            <h3 class="card-title text-lg leading-snug"><a href="item.php?id=7" class="link-hover text-base-content">Carregador USB-C branco</a></h3>
            <dl class="space-y-1.5 text-sm text-base-content/70">
              <div class="flex gap-2"><dt class="font-medium text-base-content/80 min-w-[44px]">Local:</dt><dd>Biblioteca, mesa 3</dd></div>
              <div class="flex gap-2"><dt class="font-medium text-base-content/80 min-w-[44px]">Data:</dt><dd><time datetime="2026-05-05">05/05/2026</time></dd></div>
            </dl>
            <div class="card-actions mt-2">
              <a href="item.php?id=7" class="btn btn-primary btn-sm btn-soft font-semibold w-full">Ver detalhes</a>
            </div>
          </div>
        </article>

        <!-- Card 8 -->
        <article class="card bg-base-100 border border-base-300/70 shadow-sm hover:shadow-md transition-shadow" data-item-card data-nome="Caderno universitário azul" data-categoria="documento" data-local="Auditório">
          <figure class="h-48 bg-gradient-to-br from-stone-100 to-stone-200 flex items-center justify-center text-stone-600">
            <div class="text-center">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-14 w-14 mx-auto" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path></svg>
              <span class="block mt-2 text-xs font-medium">Foto do item</span>
            </div>
          </figure>
          <div class="card-body gap-3">
            <div class="flex items-center justify-between gap-2">
              <span class="badge badge-soft badge-neutral badge-sm">Documento</span>
              <span class="badge badge-success badge-soft badge-sm font-semibold">Disponível</span>
            </div>
            <h3 class="card-title text-lg leading-snug"><a href="item.php?id=8" class="link-hover text-base-content">Caderno universitário azul</a></h3>
            <dl class="space-y-1.5 text-sm text-base-content/70">
              <div class="flex gap-2"><dt class="font-medium text-base-content/80 min-w-[44px]">Local:</dt><dd>Auditório</dd></div>
              <div class="flex gap-2"><dt class="font-medium text-base-content/80 min-w-[44px]">Data:</dt><dd><time datetime="2026-05-04">04/05/2026</time></dd></div>
            </dl>
            <div class="card-actions mt-2">
              <a href="item.php?id=8" class="btn btn-primary btn-sm btn-soft font-semibold w-full">Ver detalhes</a>
            </div>
          </div>
        </article>
      </div>

      <div class="hidden mt-6 rounded-2xl border border-dashed border-base-300 bg-base-100 p-8 text-center" data-estado-vazio>
          <p class="text-lg font-semibold text-base-content">Nenhum item encontrado</p>
          <p class="mt-2 text-sm text-base-content/65">Tente outro termo ou limpe os filtros para ver todos os itens.</p>
        </div>
      
      <nav class="mt-10 flex flex-col sm:flex-row items-center justify-between gap-4" aria-label="Paginação do mural">
        <p class="text-sm text-base-content/65">Mostrando <strong>1-8</strong> de <strong>13</strong> itens</p>
        <div class="join">
          <a href="mural.php?pagina=1" class="join-item btn btn-sm btn-disabled" aria-disabled="true" tabindex="-1">Anterior</a>
          <a href="mural.php?pagina=1" class="join-item btn btn-sm btn-primary" aria-current="page" aria-label="Página 1, página atual">1</a>
          <a href="mural.php?pagina=2" class="join-item btn btn-sm" aria-label="Ir para página 2">2</a>
          <a href="mural.php?pagina=2" class="join-item btn btn-sm">Próxima</a>
        </div>
      </nav>
    </section>
  </main>

  <footer class="border-t border-base-300/60 bg-base-100 mt-8">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-8">
      <div class="flex flex-col gap-6 md:flex-row md:items-center md:justify-between">
        <div>
          <p class="font-bold text-base-content">Find<span class="text-primary">It</span></p>
          <p class="text-sm text-base-content/65">Mural de objetos achados do campus</p>
        </div>
        <div class="text-sm text-base-content/70">
          <p class="font-medium text-base-content/80">Secretaria</p>
          <p>Bloco G, CAE, sala 38 · Seg a Sex, 7h às 18h</p>
        </div>
      </div>
    </div>
  </footer>
  
  <script src="assets/js/app.js" defer></script>
</body>
</html>
