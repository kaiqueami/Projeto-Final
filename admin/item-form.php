<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/auth.php';
exigirAdmin(); ?>
<!DOCTYPE html>
<html lang="pt-BR" data-theme="light">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Cadastro e edição de item do mural - FindIt.">
  <title>Cadastrar item — FindIt</title>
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
  </header>

  <main id="conteudo-principal" tabindex="-1" class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8 py-8 sm:py-10">
    <?= exibirFlash() ?>
    <nav aria-label="Breadcrumb" class="mb-6">
      <ol class="flex flex-wrap items-center gap-2 text-sm text-base-content/65">
        <li><a href="itens.php" class="link link-hover hover:text-primary">Administração</a></li>
        <li aria-hidden="true">/</li>
        <li class="text-base-content font-medium" aria-current="page">Novo item</li>
      </ol>
    </nav>

    <div class="mb-6">
      <p class="text-sm font-semibold text-primary uppercase tracking-wider">Administração</p>
      <h1 class="mt-2 text-3xl sm:text-4xl font-extrabold tracking-tight text-base-content">Cadastrar item</h1>
      <p class="mt-3 text-base-content/70">Preencha os dados do objeto achado para publicar no mural.</p>
    </div>

    <div class="card bg-base-100 border border-base-300/60 shadow-sm">
      <div class="card-body p-6 sm:p-8">
        <div class="alert alert-soft alert-error mb-2 hidden" role="alert" id="erro-geral" aria-live="polite"></div>
        <form action="itens.php" method="get" class="space-y-6" novalidate data-form="item" data-modo="cadastro">
          <p class="text-sm text-base-content/65">* Campos obrigatórios</p>

          <div>
            <label class="label-text font-medium mb-1.5 block" for="nome-item">Nome do item <span class="text-error">*</span></label>
            
            <p id="nome-item-erro" class="mt-2 text-sm text-error hidden" aria-live="polite"></p>
            <p class="mt-2 text-sm text-base-content/60">Use um nome curto e fácil de reconhecer.</p>
          </div>

          <div class="grid gap-5 sm:grid-cols-2">
            <div>
              <label class="label-text font-medium mb-1.5 block" for="categoria-item">Categoria <span class="text-error">*</span></label>
              
                <option value="" selected disabled>Selecione uma categoria</option>
                <option value="mochila">Mochila</option>
                <option value="eletronico">Eletrônico</option>
                <option value="documento">Documento</option>
                <option value="chave">Chave</option>
                <option value="roupa">Roupa</option>
                <option value="outro">Outro</option>
                            <p id="categoria-item-erro" class="mt-2 text-sm text-error hidden" aria-live="polite"></p>
            Data em que foi achado <span class="text-error">*</span></label>
              
              <p id="data-encontrado-erro" class="mt-2 text-sm text-error hidden" aria-live="polite"></p>
            </div>
          </div>

          <div>
            <label class="label-text font-medium mb-1.5 block" for="local-item">Local onde foi encontrado <span class="text-error">*</span></label>
            <input id="local-item" name="local" type="text" class="input input-bordered w-full" placeholder="Ex.: Biblioteca, 2º andar" required maxlength="120">
          </div>

          <div>
            <label class="label-text font-medium mb-1.5 block" for="descricao-item">Descrição <span class="text-error">*</span></label>
            
            <p id="descricao-item-erro" class="mt-2 text-sm text-error hidden" aria-live="polite"></p>
            <p class="mt-2 text-sm text-base-content/60">Inclua detalhes que ajudem o dono a identificar o objeto.</p>
          </div>

          <div class="grid gap-5 sm:grid-cols-2">
            <div>
              <label class="label-text font-medium mb-1.5 block" for="status-item">Status <span class="text-error">*</span></label>
              <select id="status-item" name="status" class="select select-bordered w-full" required>
                <option value="disponivel" selected>Disponível</option>
                <option value="devolvido">Devolvido</option>
                            <p id="status-item-erro" class="mt-2 text-sm text-error hidden" aria-live="polite"></p>
            Foto do item <span class="text-error">*</span></label>
              <input id="foto-item" name="foto" type="file" class="input input-bordered w-full file:mr-3 file:font-medium" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" aria-describedby="ajuda-foto foto-item-erro">
              
              <p id="foto-item-erro" class="mt-2 text-sm text-error hidden" aria-live="polite"></p>
            </div>
          </div>

          <div class="rounded-2xl bg-base-200/60 border border-base-300/60 p-4 sm:p-5">
            <p class="text-sm font-semibold text-base-content mb-2">Pré-visualização da foto (protótipo)</p>
            <div class="flex items-center gap-4">
              <div class="h-24 w-32 rounded-xl bg-base-300/60 border border-base-300 flex items-center justify-center text-base-content/45 overflow-hidden" aria-hidden="true">
                <img id="preview-foto" src="" alt="Pré-visualização da foto selecionada" class="h-full w-full object-cover hidden">
                <svg id="preview-placeholder" xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="3" rx="2" ry="2"></rect><circle cx="9" cy="9" r="2"></circle><path d="m21 15-3.86-3.86a2 2 0 0 0-2.82 0L6 19"></path></svg>
              </div>
              <p class="text-sm text-base-content/65 leading-relaxed">No sistema real, a imagem selecionada aparece aqui antes do envio.</p>
            </div>
          </div>

          <div class="flex flex-col-reverse sm:flex-row gap-3 sm:justify-end pt-2">
            <a href="itens.php" class="btn btn-ghost font-semibold">Cancelar</a>
            <button type="submit" class="btn btn-primary font-semibold">Cadastrar item</button>
          </div>
        </form>
      </div>
    </div>
  </main>

  <footer class="border-t border-base-300/60 bg-base-100 mt-8">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-6 text-sm text-base-content/60 flex flex-col sm:flex-row gap-2 sm:items-center sm:justify-between">
      <p>&copy; 2026 FindIt — Administração</p>
      <a href="itens.php" class="link link-hover">Voltar para a lista</a>
    </div>
  </footer>
  
  <script src="../assets/js/app.js" defer></script>
</body>
</html>
