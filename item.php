<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/auth.php';
exigirLogin(); ?>
<!DOCTYPE html>
<html lang="pt-BR" data-theme="light">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Detalhes do item achado no campus - FindIt.">
  <title>Detalhe do item — FindIt</title>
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
          <li><a href="mural.php" class="rounded-lg">Mural</a></li>
          <li><a href="admin/itens.php" class="rounded-lg">Administração</a></li>
        </ul>
      </div>
      <div class="navbar-end gap-3">
        <div class="hidden sm:flex items-center gap-2 text-sm text-base-content/70 mr-1">
          <span class="avatar placeholder"><span class="bg-primary/10 text-primary rounded-full w-9 h-9 flex items-center justify-center font-semibold"><?= e(mb_substr(usuarioAtual()['nome'] ?? '', 0, 1)) ?></span></span>
          <span class="max-w-[140px] truncate"><?= e(usuarioAtual()['nome'] ?? '') ?></span>
        </div>
        <a href="logout.php" class="btn btn-ghost btn-sm font-semibold">Sair</a>
      </div>
    </nav>
  </header>

  <main id="conteudo-principal" tabindex="-1" class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-8 sm:py-10">
    <?= exibirFlash() ?>
    <nav aria-label="Breadcrumb" class="mb-6">
      <ol class="flex flex-wrap items-center gap-2 text-sm text-base-content/65">
        <li><a href="mural.php" class="link link-hover hover:text-primary">Mural</a></li>
        <li aria-hidden="true">/</li>
        <li><a href="mural.php?categoria=mochila" class="link link-hover hover:text-primary">Mochila</a></li>
        <li aria-hidden="true">/</li>
        <li class="text-base-content font-medium" aria-current="page">Mochila preta com caderno</li>
      </ol>
    </nav>

    <div class="grid gap-8 lg:grid-cols-[1.1fr_0.9fr] items-start">
      <!-- Coluna da imagem -->
      <section aria-label="Foto do item" class="card bg-base-100 border border-base-300/60 shadow-sm overflow-hidden">
        <div class="aspect-[4/3] bg-gradient-to-br from-slate-100 to-slate-200 flex items-center justify-center text-slate-500">
          <div class="text-center p-8">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-24 w-24 mx-auto" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 10a4 4 0 0 1 4-4h8a4 4 0 0 1 4 4v8a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2z"></path><path d="M9 6V4"></path><path d="M15 6V4"></path><path d="M9 10h6"></path><path d="M9 14h4"></path></svg>
            <p class="mt-4 text-base font-medium">Foto do item</p>
            <p class="mt-1 text-sm text-slate-500">Imagem ilustrativa (protótipo)</p>
          </div>
        </div>
        <div class="p-4 sm:p-5 border-t border-base-300/50 flex flex-wrap items-center justify-between gap-3">
          <p class="text-sm text-base-content/65">Registrado pela secretaria em <time datetime="2026-05-12">12/05/2026</time></p>
          <span class="badge badge-success badge-soft font-semibold">Disponível para retirada</span>
        </div>
      </section>

      <!-- Coluna de detalhes -->
      <section aria-labelledby="titulo-item" class="space-y-6">
        <div class="card bg-base-100 border border-base-300/60 shadow-sm">
          <div class="card-body p-6 sm:p-7">
            <div class="flex flex-wrap items-center gap-2 mb-3">
              <span class="badge badge-soft badge-neutral font-medium">Mochila</span>
              <span class="badge badge-success badge-soft font-semibold">Disponível</span>
            </div>

            <h1 id="titulo-item" class="text-3xl sm:text-4xl font-extrabold tracking-tight text-base-content">Mochila preta com caderno</h1>
            <p class="mt-4 text-base-content/75 leading-relaxed">
              Mochila preta de tecido, tamanho médio, com um caderno universitário azul e um estojo simples no bolso da frente. O item foi encontrado sem identificação visível do dono.
            </p>

            <div class="divider my-2"></div>

            <dl class="grid gap-4 sm:grid-cols-2">
              <div class="rounded-2xl bg-base-200/60 p-4">
                <dt class="text-sm font-medium text-base-content/60">Categoria</dt>
                <dd class="mt-1 font-semibold text-base-content">Mochila</dd>
              </div>
              <div class="rounded-2xl bg-base-200/60 p-4">
                <dt class="text-sm font-medium text-base-content/60">Local onde foi achado</dt>
                <dd class="mt-1 font-semibold text-base-content">Biblioteca, 2º andar</dd>
              </div>
              <div class="rounded-2xl bg-base-200/60 p-4">
                <dt class="text-sm font-medium text-base-content/60">Data</dt>
                <dd class="mt-1 font-semibold text-base-content"><time datetime="2026-05-12">12/05/2026</time></dd>
              </div>
              <div class="rounded-2xl bg-base-200/60 p-4">
                <dt class="text-sm font-medium text-base-content/60">Status</dt>
                <dd class="mt-1 font-semibold text-success">Disponível para retirada</dd>
              </div>
            </dl>

            <div class="card-actions mt-6 flex-col sm:flex-row">
              <a href="mural.php" class="btn btn-primary font-semibold">Voltar ao mural</a>
              <a href="#como-retirar" class="btn btn-outline font-semibold">Como retirar</a>
            </div>
          </div>
        </div>

        <div id="como-retirar" class="card bg-base-100 border border-base-300/60 shadow-sm">
          <div class="card-body p-6 sm:p-7">
            <p class="badge badge-soft badge-primary font-semibold w-fit">Como retirar</p>
            <h2 class="mt-4 text-xl font-bold text-base-content">Retirada na secretaria</h2>
            <p class="mt-2 text-base-content/70 leading-relaxed">
              Para retirar este item, procure a secretaria e apresente um documento de identificação. A equipe vai confirmar os detalhes do objeto antes da entrega.
            </p>

            <div class="divider my-2"></div>

            <dl class="space-y-4 text-sm sm:text-base">
              <div class="flex gap-3">
                <dt class="font-medium text-base-content min-w-[90px]">Local:</dt>
                <dd class="text-base-content/75">Bloco G, CAE, sala 38</dd>
              </div>
              <div class="flex gap-3">
                <dt class="font-medium text-base-content min-w-[90px]">Telefone:</dt>
                <dd><a href="tel:+551188888888" class="link link-primary font-medium">(11) 8888-8888</a></dd>
              </div>
              <div class="flex gap-3">
                <dt class="font-medium text-base-content min-w-[90px]">E-mail:</dt>
                <dd><a href="mailto:secretaria@ifsp.edu.br" class="link link-primary font-medium break-all">secretaria@ifsp.edu.br</a></dd>
              </div>
              <div class="flex gap-3">
                <dt class="font-medium text-base-content min-w-[90px]">Horário:</dt>
                <dd class="text-base-content/75">Segunda a sexta, 7h às 18h</dd>
              </div>
            </dl>
          </div>
        </div>
      </section>
    </div>
  </main>

  <footer class="border-t border-base-300/60 bg-base-100 mt-8">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-8">
      <div class="flex flex-col gap-6 md:flex-row md:items-center md:justify-between">
        <div>
          <p class="font-bold text-base-content">Find<span class="text-primary">It</span></p>
          <p class="text-sm text-base-content/65">Mural de objetos achados do campus</p>
        </div>
        <div class="text-sm text-base-content/70">
          <p>Em caso de dúvida, procure a secretaria do campus.</p>
        </div>
      </div>
    </div>
  </footer>
  
  <script src="assets/js/app.js" defer></script>
</body>
</html>
