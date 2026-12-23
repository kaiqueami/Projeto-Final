<?php
declare(strict_types=1);

require_once __DIR__ . '/auth.php';

if (!isset($tituloPagina) || !is_string($tituloPagina)) {
    $tituloPagina = 'FindIt';
}
if (!isset($descricaoPagina) || !is_string($descricaoPagina)) {
    $descricaoPagina = 'Mural de objetos achados do campus';
}
if (!isset($prefixo) || !is_string($prefixo)) {
    $prefixo = '';
}
if (!isset($paginaAtiva) || !is_string($paginaAtiva)) {
    $paginaAtiva = '';
}

$usuarioCabecalho = usuarioAtual();
?>
<!DOCTYPE html>
<html lang="pt-BR" data-theme="light">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="<?= e($descricaoPagina) ?>">
  <title><?= e($tituloPagina) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/flyonui@2.4.1/flyonui.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
  <link rel="stylesheet" href="<?= e($prefixo) ?>assets/css/estilo.css">
</head>
<body class="min-h-screen bg-base-200 text-base-content font-[system-ui,-apple-system,'Segoe_UI',Roboto,'Helvetica_Neue',Arial,sans-serif]">
  <a class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-[100] btn btn-primary shadow-lg" href="#conteudo-principal">Pular para o conteúdo</a>

  <header class="bg-base-100 border-b border-base-300/60 sticky top-0 z-50">
    <nav class="navbar mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 min-h-[72px]" aria-label="Navegação principal">
      <div class="navbar-start gap-3">
        <a href="<?= $usuarioCabecalho === null ? e($prefixo . 'login.php') : e($prefixo . 'index.php') ?>" class="flex items-center gap-2 text-2xl font-extrabold tracking-tight" aria-label="FindIt - início">
          <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-primary text-primary-content" aria-hidden="true">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="7"></circle><path d="m20 20-3.5-3.5"></path><path d="M8 11h6"></path><path d="M11 8v6"></path></svg>
          </span>
          <span>Find<span class="text-primary">It</span></span>
        </a>
      </div>

      <div class="navbar-center hidden md:flex">
        <ul class="menu menu-horizontal gap-1 px-1 text-[0.95rem] font-medium">
          <?php if ($usuarioCabecalho !== null): ?>
            <li><a href="<?= e($prefixo . 'index.php') ?>" class="rounded-lg <?= $paginaAtiva === 'mural' ? 'bg-primary/10 text-primary font-semibold' : '' ?>" <?= $paginaAtiva === 'mural' ? 'aria-current="page"' : '' ?>>Mural</a></li>
            <?php if ($usuarioCabecalho['perfil'] === 'admin'): ?>
            <li><a href="<?= e($prefixo . 'admin/itens.php') ?>" class="rounded-lg <?= $paginaAtiva === 'admin-itens' ? 'bg-primary/10 text-primary font-semibold' : '' ?>" <?= $paginaAtiva === 'admin-itens' ? 'aria-current="page"' : '' ?>>Itens</a></li>
            <li><a href="<?= e($prefixo . 'admin/categorias.php') ?>" class="rounded-lg <?= $paginaAtiva === 'admin-categorias' ? 'bg-primary/10 text-primary font-semibold' : '' ?>" <?= $paginaAtiva === 'admin-categorias' ? 'aria-current="page"' : '' ?>>Categorias</a></li>
            <li><a href="<?= e($prefixo . 'admin/usuarios.php') ?>" class="rounded-lg <?= $paginaAtiva === 'admin-usuarios' ? 'bg-primary/10 text-primary font-semibold' : '' ?>" <?= $paginaAtiva === 'admin-usuarios' ? 'aria-current="page"' : '' ?>>Usuários</a></li>
            <?php endif; ?>
          <?php else: ?>
            <li><a href="<?= e($prefixo . 'login.php') ?>" class="rounded-lg">Entrar</a></li>
            <li><a href="<?= e($prefixo . 'cadastro.php') ?>" class="rounded-lg">Criar conta</a></li>
          <?php endif; ?>
        </ul>
      </div>

      <div class="navbar-end gap-3">
        <?php if ($usuarioCabecalho !== null): ?>
          <div class="hidden sm:flex items-center gap-2 text-sm text-base-content/70 mr-1">
            <span class="avatar placeholder">
              <span class="bg-primary/10 text-primary rounded-full w-9 h-9 flex items-center justify-center font-semibold"><?= e(mb_substr((string) $usuarioCabecalho['nome'], 0, 1)) ?></span>
            </span>
            <span class="max-w-[140px] truncate"><?= e($usuarioCabecalho['nome']) ?></span>
          </div>
          <a href="<?= e($prefixo . 'logout.php') ?>" class="btn btn-ghost btn-sm font-semibold">Sair</a>
        <?php else: ?>
          <a href="<?= e($prefixo . 'login.php') ?>" class="btn btn-ghost btn-sm sm:btn-md font-semibold">Entrar</a>
          <a href="<?= e($prefixo . 'cadastro.php') ?>" class="btn btn-primary btn-sm sm:btn-md font-semibold">Criar conta</a>
        <?php endif; ?>
      </div>
    </nav>

    <?php if ($usuarioCabecalho !== null): ?>
      <div class="border-t border-base-300/50 md:hidden">
        <ul class="menu menu-horizontal flex-wrap justify-center gap-1 px-4 py-2 text-sm font-medium">
          <li><a href="<?= e($prefixo . 'index.php') ?>" class="rounded-lg <?= $paginaAtiva === 'mural' ? 'bg-primary/10 text-primary font-semibold' : '' ?>">Mural</a></li>
          <?php if ($usuarioCabecalho['perfil'] === 'admin'): ?>
          <li><a href="<?= e($prefixo . 'admin/itens.php') ?>" class="rounded-lg <?= $paginaAtiva === 'admin-itens' ? 'bg-primary/10 text-primary font-semibold' : '' ?>">Itens</a></li>
          <li><a href="<?= e($prefixo . 'admin/categorias.php') ?>" class="rounded-lg <?= $paginaAtiva === 'admin-categorias' ? 'bg-primary/10 text-primary font-semibold' : '' ?>">Categorias</a></li>
          <li><a href="<?= e($prefixo . 'admin/usuarios.php') ?>" class="rounded-lg <?= $paginaAtiva === 'admin-usuarios' ? 'bg-primary/10 text-primary font-semibold' : '' ?>">Usuários</a></li>
          <?php endif; ?>
        </ul>
      </div>
    <?php endif; ?>
  </header>

  <main id="conteudo-principal" tabindex="-1" class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-8 sm:py-10">
    <?= exibirFlash() ?>
