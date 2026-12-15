<!DOCTYPE html>
<html lang="pt-BR" data-theme="light">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="FindIt - Mural de objetos achados do campus. Consulte itens encontrados e saiba como retirar na secretaria.">
  <title>FindIt — Mural de objetos achados do campus</title>

  <!-- FlyonUI (biblioteca de componentes) + Tailwind CSS (utilitários) -->
  <link href="https://cdn.jsdelivr.net/npm/flyonui@2.4.1/flyonui.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
  <link rel="stylesheet" href="assets/css/estilo.css">
</head>
<body class="min-h-screen bg-base-200 text-base-content font-[system-ui,-apple-system,'Segoe_UI',Roboto,'Helvetica_Neue',Arial,sans-serif]">

  <!-- Link de pular para o conteúdo (navegação por teclado) -->
  <a class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-[100] btn btn-primary shadow-lg" href="#conteudo-principal">
    Pular para o conteúdo
  </a>

  <!-- ==================== CABEÇALHO / NAVBAR ==================== -->
  <header class="bg-base-100 border-b border-base-300/60 sticky top-0 z-50">
    <nav class="navbar mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 min-h-[72px]" aria-label="Navegação principal">
      <div class="navbar-start">
        <a href="abertura.php" class="flex items-center gap-2 text-2xl font-extrabold tracking-tight" aria-label="FindIt - página inicial">
          <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-primary text-primary-content" aria-hidden="true">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
              <circle cx="11" cy="11" r="7"></circle>
              <path d="m20 20-3.5-3.5"></path>
              <path d="M8 11h6"></path>
              <path d="M11 8v6"></path>
            </svg>
          </span>
          <span>Find<span class="text-primary">It</span></span>
        </a>
      </div>

      <div class="navbar-center hidden lg:flex">
        <ul class="menu menu-horizontal gap-1 px-1 text-[0.95rem] font-medium">
          <li><a href="#como-funciona" class="rounded-lg">Como funciona</a></li>
          <li><a href="#itens-recentes" class="rounded-lg">Itens recentes</a></li>
          <li><a href="#contato" class="rounded-lg">Contato</a></li>
        </ul>
      </div>

      <div class="navbar-end gap-2">
        <a href="login.php" class="btn btn-ghost btn-sm sm:btn-md font-semibold">Entrar</a>
        <a href="cadastro.php" class="btn btn-primary btn-sm sm:btn-md font-semibold">Criar conta</a>
      </div>
    </nav>

    <!-- Menu móvel (visível em telas pequenas, sem JS) -->
    <div class="border-t border-base-300/50 lg:hidden">
      <ul class="menu menu-horizontal flex-wrap justify-center gap-1 px-4 py-2 text-sm font-medium">
        <li><a href="#como-funciona" class="rounded-lg">Como funciona</a></li>
        <li><a href="#itens-recentes" class="rounded-lg">Itens recentes</a></li>
        <li><a href="#contato" class="rounded-lg">Contato</a></li>
      </ul>
    </div>
  </header>
  <main id="conteudo-principal" tabindex="-1">

    <!-- ==================== HERO / ABERTURA ==================== -->
    <section class="bg-base-100 border-b border-base-300/50" aria-labelledby="titulo-hero">
      <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-12 lg:py-20">
        <div class="grid items-center gap-10 lg:grid-cols-2 lg:gap-14">

          <!-- Coluna de texto -->
          <div>
            <p class="badge badge-soft badge-primary badge-lg mb-5 font-semibold tracking-wide">
              Mural digital do campus
            </p>

            <h1 id="titulo-hero" class="text-4xl sm:text-5xl font-extrabold leading-tight tracking-tight text-base-content">
              Perdeu algo no campus?
              <span class="text-primary">A gente ajuda a encontrar.</span>
            </h1>

            <p class="mt-5 text-lg leading-relaxed text-base-content/75 max-w-xl">
              O <strong class="text-base-content">FindIt</strong> é o mural de objetos achados da instituição.
              Consulte os itens entregues à secretaria, filtre por categoria e saiba como retirar o que é seu.
            </p>

            <div class="mt-8 flex flex-col sm:flex-row gap-3">
              <a href="cadastro.php" class="btn btn-primary btn-lg font-semibold shadow-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                  <circle cx="9" cy="7" r="4"></circle>
                  <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
                  <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                </svg>
                Criar minha conta
              </a>
              <a href="login.php" class="btn btn-outline btn-lg font-semibold">
                Já tenho conta
              </a>
            </div>

            <p class="mt-5 text-sm text-base-content/65 flex items-start gap-2">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-primary shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                <path d="m9 12 2 2 4-4"></path>
              </svg>
              <span>Acesso exclusivo para a comunidade acadêmica com <strong>e-mail institucional</strong>.</span>
            </p>

            <!-- Consulta rápida (demonstração visual com campos rotulados) -->
            <form class="mt-8 rounded-2xl border border-base-300 bg-base-100 p-4 sm:p-5 shadow-sm max-w-xl" action="login.php" method="get" aria-labelledby="titulo-consulta-rapida" data-form="consulta-rapida" novalidate>
              <div class="flex items-center justify-between gap-3 mb-4">
                <div>
                  <h2 id="titulo-consulta-rapida" class="text-base font-bold text-base-content">Consulta rápida</h2>
                  <p class="text-sm text-base-content/65">Exemplo de busca (faça login para acessar o mural).</p>
                </div>
                <span class="badge badge-soft badge-neutral badge-sm">Demonstração</span>
              </div>

              <div class="grid gap-4 sm:grid-cols-2">
                <div>
                  <label class="label-text font-medium mb-1.5 block" for="busca-item">O que você perdeu?</label>
                  <input id="busca-item" name="q" type="text" class="input input-bordered w-full" placeholder="Ex.: mochila, chave, fone" autocomplete="off">
                </div>
                <div>
                  <label class="label-text font-medium mb-1.5 block" for="categoria-item">Categoria</label>
                  <select id="categoria-item" name="categoria" class="select select-bordered w-full">
                    <option value="">Todas as categorias</option>
                    <option value="mochila">Mochila</option>
                    <option value="eletronico">Eletrônico</option>
                    <option value="documento">Documento</option>
                    <option value="chave">Chave</option>
                    <option value="roupa">Roupa</option>
                    <option value="outro">Outro</option>
                  </select>
                </div>
              </div>

              <div class="mt-4 flex flex-col sm:flex-row sm:items-center gap-3">
                <button type="submit" class="btn btn-primary font-semibold">
                  Buscar no mural
                </button>
                <p id="erro-consulta-rapida" class="text-sm text-error hidden sm:order-last sm:w-full" aria-live="polite"></p>
                <p class="text-xs text-base-content/60">Você será direcionado para entrar na sua conta.</p>
              </div>
            </form>

            <!-- Indicadores rápidos -->
            <dl class="mt-10 grid grid-cols-3 gap-4 max-w-lg">
              <div class="rounded-2xl bg-base-200/70 px-4 py-4 text-center">
                <dt class="text-2xl font-extrabold text-primary">24</dt>
                <dd class="mt-1 text-xs sm:text-sm text-base-content/70 leading-snug">itens no mural</dd>
              </div>
              <div class="rounded-2xl bg-base-200/70 px-4 py-4 text-center">
                <dt class="text-2xl font-extrabold text-primary">18</dt>
                <dd class="mt-1 text-xs sm:text-sm text-base-content/70 leading-snug">devolvidos</dd>
              </div>
              <div class="rounded-2xl bg-base-200/70 px-4 py-4 text-center">
                <dt class="text-2xl font-extrabold text-primary">6</dt>
                <dd class="mt-1 text-xs sm:text-sm text-base-content/70 leading-snug">categorias</dd>
              </div>
            </dl>
          </div>

          <!-- Coluna visual: prévia do mural (dados fictícios) -->
          <div class="relative" aria-label="Prévia do mural de itens achados">
            <div class="absolute -inset-3 rounded-[2rem] bg-primary/5 blur-sm" aria-hidden="true"></div>
            <div class="relative rounded-[1.5rem] border border-base-300 bg-base-100 shadow-xl p-4 sm:p-6">
              <div class="flex items-center justify-between gap-4 mb-5">
                <div>
                  <p class="text-sm font-semibold text-primary">Prévia do mural</p>
                  <p class="text-xs text-base-content/60 mt-0.5">Itens achados recentemente</p>
                </div>
                <span class="badge badge-soft badge-success font-medium">Atualizado hoje</span>
              </div>

              <div class="space-y-3">
                <!-- Item prévia 1 -->
                <article class="flex items-center gap-4 rounded-2xl border border-base-300/80 bg-base-100 p-3 hover:border-primary/30 transition-colors">
                  <div class="h-16 w-16 shrink-0 rounded-xl bg-primary/10 flex items-center justify-center text-primary" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                      <path d="M4 10a4 4 0 0 1 4-4h8a4 4 0 0 1 4 4v8a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2z"></path>
                      <path d="M9 6V4"></path><path d="M15 6V4"></path><path d="M9 10h6"></path>
                    </svg>
                  </div>
                  <div class="min-w-0 flex-1">
                    <div class="flex items-start justify-between gap-2">
                      <h2 class="font-semibold text-base-content truncate">Mochila preta</h2>
                      <span class="badge badge-success badge-soft badge-sm shrink-0">Disponível</span>
                    </div>
                    <p class="text-sm text-base-content/65 mt-1 truncate">Biblioteca · Achado em 12/05/2026</p>
                  </div>
                </article>

                <!-- Item prévia 2 -->
                <article class="flex items-center gap-4 rounded-2xl border border-base-300/80 bg-base-100 p-3 hover:border-primary/30 transition-colors">
                  <div class="h-16 w-16 shrink-0 rounded-xl bg-amber-100 flex items-center justify-center text-amber-700" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                      <path d="M21 2l-2 2"></path><path d="M7 7l1.5 1.5"></path>
                      <path d="M10 10a5 5 0 1 0 7 7l2-2a5 5 0 0 0-7-7z"></path>
                      <path d="M8 8 2 14a3 3 0 0 0 4 4l6-6"></path>
                    </svg>
                  </div>
                  <div class="min-w-0 flex-1">
                    <div class="flex items-start justify-between gap-2">
                      <h2 class="font-semibold text-base-content truncate">Chave com chaveiro azul</h2>
                      <span class="badge badge-success badge-soft badge-sm shrink-0">Disponível</span>
                    </div>
                    <p class="text-sm text-base-content/65 mt-1 truncate">Bloco B · Achado em 10/05/2026</p>
                  </div>
                </article>

                <!-- Item prévia 3 -->
                <article class="flex items-center gap-4 rounded-2xl border border-base-300/80 bg-base-100 p-3 hover:border-primary/30 transition-colors">
                  <div class="h-16 w-16 shrink-0 rounded-xl bg-sky-100 flex items-center justify-center text-sky-700" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                      <rect x="2" y="4" width="20" height="14" rx="2"></rect>
                      <path d="M2 10h20"></path>
                    </svg>
                  </div>
                  <div class="min-w-0 flex-1">
                    <div class="flex items-start justify-between gap-2">
                      <h2 class="font-semibold text-base-content truncate">Cartão de identificação</h2>
                      <span class="badge badge-warning badge-soft badge-sm shrink-0">Devolvido</span>
                    </div>
                    <p class="text-sm text-base-content/65 mt-1 truncate">Secretaria · Achado em 08/05/2026</p>
                  </div>
                </article>
              </div>

              <p class="mt-5 text-xs text-base-content/55 text-center">
                Exemplos ilustrativos. Faça login para ver o mural completo.
              </p>
            </div>
          </div>

        </div>
      </div>
    </section>
    <!-- ==================== COMO FUNCIONA ==================== -->
    <section id="como-funciona" class="py-16 lg:py-20" aria-labelledby="titulo-como-funciona">
      <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="max-w-2xl">
          <p class="text-sm font-semibold text-primary uppercase tracking-wider">Como funciona</p>
          <h2 id="titulo-como-funciona" class="mt-2 text-3xl sm:text-4xl font-extrabold tracking-tight text-base-content">
            Encontre seu objeto em 3 passos
          </h2>
          <p class="mt-4 text-base text-base-content/70 leading-relaxed">
            O processo é simples: a secretaria registra o que foi achado e você consulta pelo mural.
          </p>
        </div>

        <div class="mt-10 grid gap-6 md:grid-cols-3">
          <!-- Passo 1 -->
          <article class="card bg-base-100 border border-base-300/60 shadow-sm">
            <div class="card-body">
              <div class="flex items-center gap-4">
                <span class="inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-primary text-primary-content text-lg font-bold" aria-hidden="true">1</span>
                <span class="badge badge-soft badge-primary font-medium">Cadastro</span>
              </div>
              <h3 class="card-title mt-4 text-xl">Crie sua conta</h3>
              <p class="text-base-content/70 leading-relaxed">
                Use seu <strong class="text-base-content/90">e-mail institucional</strong> para criar uma conta segura e acessar o mural.
              </p>
            </div>
          </article>

          <!-- Passo 2 -->
          <article class="card bg-base-100 border border-base-300/60 shadow-sm">
            <div class="card-body">
              <div class="flex items-center gap-4">
                <span class="inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-primary text-primary-content text-lg font-bold" aria-hidden="true">2</span>
                <span class="badge badge-soft badge-primary font-medium">Consulta</span>
              </div>
              <h3 class="card-title mt-4 text-xl">Procure no mural</h3>
              <p class="text-base-content/70 leading-relaxed">
                Veja os itens achados, filtre por <strong class="text-base-content/90">categoria</strong> e confira a foto, local e data.
              </p>
            </div>
          </article>

          <!-- Passo 3 -->
          <article class="card bg-base-100 border border-base-300/60 shadow-sm">
            <div class="card-body">
              <div class="flex items-center gap-4">
                <span class="inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-primary text-primary-content text-lg font-bold" aria-hidden="true">3</span>
                <span class="badge badge-soft badge-primary font-medium">Retirada</span>
              </div>
              <h3 class="card-title mt-4 text-xl">Retire na secretaria</h3>
              <p class="text-base-content/70 leading-relaxed">
                Encontrou o que era seu? Vá até a <strong class="text-base-content/90">secretaria</strong> com um documento para fazer a retirada.
              </p>
            </div>
          </article>
        </div>
      </div>
    </section>

    <!-- ==================== ITENS RECENTES (DADOS FICTÍCIOS) ==================== -->
    <section id="itens-recentes" class="py-16 lg:py-20 bg-base-100 border-y border-base-300/50" aria-labelledby="titulo-itens-recentes">
      <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
          <div class="max-w-2xl">
            <p class="text-sm font-semibold text-primary uppercase tracking-wider">Itens recentes</p>
            <h2 id="titulo-itens-recentes" class="mt-2 text-3xl sm:text-4xl font-extrabold tracking-tight text-base-content">
              Achados registrados no mural
            </h2>
            <p class="mt-4 text-base text-base-content/70 leading-relaxed">
              Veja alguns exemplos de itens que a secretaria registra. Para ver detalhes e o mural completo, entre com sua conta.
            </p>
          </div>
          <a href="login.php" class="btn btn-outline btn-primary font-semibold shrink-0">
            Ver mural completo
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path>
            </svg>
          </a>
        </div>

        <!-- Filtros de categoria (visuais, com dados fictícios) -->
        <div class="mt-8" aria-label="Categorias de exemplo">
          <p class="text-sm font-medium text-base-content/70 mb-3" id="label-categorias">Categorias</p>
          <div class="flex flex-wrap gap-2" role="group" aria-labelledby="label-categorias">
            <span class="badge badge-primary badge-lg font-medium px-4 py-3">Todas</span>
            <span class="badge badge-soft badge-neutral badge-lg font-medium px-4 py-3">Mochila</span>
            <span class="badge badge-soft badge-neutral badge-lg font-medium px-4 py-3">Eletrônico</span>
            <span class="badge badge-soft badge-neutral badge-lg font-medium px-4 py-3">Documento</span>
            <span class="badge badge-soft badge-neutral badge-lg font-medium px-4 py-3">Chave</span>
            <span class="badge badge-soft badge-neutral badge-lg font-medium px-4 py-3">Roupa</span>
            <span class="badge badge-soft badge-neutral badge-lg font-medium px-4 py-3">Outro</span>
          </div>
        </div>

        <!-- Grade de cards (dados fictícios) -->
        <div class="mt-8 grid gap-6 sm:grid-cols-2 xl:grid-cols-4">

          <!-- Card 1 -->
          <article class="card bg-base-100 border border-base-300/70 shadow-sm hover:shadow-md transition-shadow">
            <figure class="h-48 bg-gradient-to-br from-slate-100 to-slate-200 flex items-center justify-center text-slate-500">
              <div class="text-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-14 w-14 mx-auto" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <path d="M4 10a4 4 0 0 1 4-4h8a4 4 0 0 1 4 4v8a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2z"></path>
                  <path d="M9 6V4"></path><path d="M15 6V4"></path><path d="M9 10h6"></path><path d="M9 14h4"></path>
                </svg>
                <span class="block mt-2 text-xs font-medium">Foto do item</span>
              </div>
            </figure>
            <div class="card-body gap-3">
              <div class="flex items-center justify-between gap-2">
                <span class="badge badge-soft badge-neutral badge-sm">Mochila</span>
                <span class="badge badge-success badge-soft badge-sm font-semibold">Disponível</span>
              </div>
              <h3 class="card-title text-lg leading-snug">Mochila preta com caderno</h3>
              <dl class="space-y-1.5 text-sm text-base-content/70">
                <div class="flex gap-2">
                  <dt class="font-medium text-base-content/80 min-w-[44px]">Local:</dt>
                  <dd>Biblioteca</dd>
                </div>
                <div class="flex gap-2">
                  <dt class="font-medium text-base-content/80 min-w-[44px]">Data:</dt>
                  <dd><time datetime="2026-05-12">12/05/2026</time></dd>
                </div>
              </dl>
            </div>
          </article>

          <!-- Card 2 -->
          <article class="card bg-base-100 border border-base-300/70 shadow-sm hover:shadow-md transition-shadow">
            <figure class="h-48 bg-gradient-to-br from-amber-50 to-orange-100 flex items-center justify-center text-amber-600">
              <div class="text-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-14 w-14 mx-auto" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <path d="M21 2l-2 2"></path><path d="M7 7l1.5 1.5"></path>
                  <path d="M10 10a5 5 0 1 0 7 7l2-2a5 5 0 0 0-7-7z"></path>
                  <path d="M8 8 2 14a3 3 0 0 0 4 4l6-6"></path>
                </svg>
                <span class="block mt-2 text-xs font-medium">Foto do item</span>
              </div>
            </figure>
            <div class="card-body gap-3">
              <div class="flex items-center justify-between gap-2">
                <span class="badge badge-soft badge-neutral badge-sm">Chave</span>
                <span class="badge badge-success badge-soft badge-sm font-semibold">Disponível</span>
              </div>
              <h3 class="card-title text-lg leading-snug">Chave com chaveiro azul</h3>
              <dl class="space-y-1.5 text-sm text-base-content/70">
                <div class="flex gap-2">
                  <dt class="font-medium text-base-content/80 min-w-[44px]">Local:</dt>
                  <dd>Bloco B, corredor</dd>
                </div>
                <div class="flex gap-2">
                  <dt class="font-medium text-base-content/80 min-w-[44px]">Data:</dt>
                  <dd><time datetime="2026-05-10">10/05/2026</time></dd>
                </div>
              </dl>
            </div>
          </article>

          <!-- Card 3 -->
          <article class="card bg-base-100 border border-base-300/70 shadow-sm hover:shadow-md transition-shadow">
            <figure class="h-48 bg-gradient-to-br from-sky-50 to-blue-100 flex items-center justify-center text-sky-600">
              <div class="text-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-14 w-14 mx-auto" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <path d="M18 8a2 2 0 0 0 0-4 2 2 0 0 0-4 0 2 2 0 0 0-4 0 2 2 0 0 0-4 0 2 2 0 0 0 0 4"></path>
                  <path d="M10 22 7 8"></path><path d="m14 22 3-14"></path>
                  <path d="M8 13h8"></path><path d="M9 17h6"></path>
                </svg>
                <span class="block mt-2 text-xs font-medium">Foto do item</span>
              </div>
            </figure>
            <div class="card-body gap-3">
              <div class="flex items-center justify-between gap-2">
                <span class="badge badge-soft badge-neutral badge-sm">Garrafa</span>
                <span class="badge badge-success badge-soft badge-sm font-semibold">Disponível</span>
              </div>
              <h3 class="card-title text-lg leading-snug">Garrafa térmica azul</h3>
              <dl class="space-y-1.5 text-sm text-base-content/70">
                <div class="flex gap-2">
                  <dt class="font-medium text-base-content/80 min-w-[44px]">Local:</dt>
                  <dd>Refeitório</dd>
                </div>
                <div class="flex gap-2">
                  <dt class="font-medium text-base-content/80 min-w-[44px]">Data:</dt>
                  <dd><time datetime="2026-05-09">09/05/2026</time></dd>
                </div>
              </dl>
            </div>
          </article>

          <!-- Card 4 -->
          <article class="card bg-base-100 border border-base-300/70 shadow-sm hover:shadow-md transition-shadow">
            <figure class="h-48 bg-gradient-to-br from-violet-50 to-purple-100 flex items-center justify-center text-violet-600">
              <div class="text-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-14 w-14 mx-auto" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <path d="M3 14h3a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-7a9 9 0 0 1 18 0v7a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3"></path>
                </svg>
                <span class="block mt-2 text-xs font-medium">Foto do item</span>
              </div>
            </figure>
            <div class="card-body gap-3">
              <div class="flex items-center justify-between gap-2">
                <span class="badge badge-soft badge-neutral badge-sm">Eletrônico</span>
                <span class="badge badge-warning badge-soft badge-sm font-semibold">Devolvido</span>
              </div>
              <h3 class="card-title text-lg leading-snug">Fone de ouvido preto</h3>
              <dl class="space-y-1.5 text-sm text-base-content/70">
                <div class="flex gap-2">
                  <dt class="font-medium text-base-content/80 min-w-[44px]">Local:</dt>
                  <dd>Laboratório 2</dd>
                </div>
                <div class="flex gap-2">
                  <dt class="font-medium text-base-content/80 min-w-[44px]">Data:</dt>
                  <dd><time datetime="2026-05-07">07/05/2026</time></dd>
                </div>
              </dl>
            </div>
          </article>

        </div>

        <p class="mt-6 text-sm text-base-content/60">
          * Itens exibidos acima são exemplos fictícios para demonstração do protótipo.
        </p>
      </div>
    </section>
    <!-- ==================== BENEFÍCIOS / CONFIANÇA ==================== -->
    <section class="py-16 lg:py-20" aria-labelledby="titulo-beneficios">
      <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid gap-10 lg:grid-cols-2 lg:items-center">
          <div>
            <p class="text-sm font-semibold text-primary uppercase tracking-wider">Por que usar o FindIt</p>
            <h2 id="titulo-beneficios" class="mt-2 text-3xl sm:text-4xl font-extrabold tracking-tight text-base-content">
              Um canal oficial, simples e seguro
            </h2>
            <p class="mt-4 text-base text-base-content/70 leading-relaxed max-w-xl">
              Em vez de depender de mensagens soltas ou cartazes, a comunidade tem um lugar único para consultar os objetos achados no campus.
            </p>

            <ul class="mt-8 space-y-5">
              <li class="flex gap-4">
                <span class="mt-0.5 inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-primary/10 text-primary" aria-hidden="true">
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path><path d="m9 12 2 2 4-4"></path></svg>
                </span>
                <div>
                  <p class="font-semibold text-base-content">Acesso restrito à comunidade</p>
                  <p class="mt-1 text-sm text-base-content/70 leading-relaxed">Somente pessoas com e-mail institucional podem criar conta e consultar o mural.</p>
                </div>
              </li>
              <li class="flex gap-4">
                <span class="mt-0.5 inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-primary/10 text-primary" aria-hidden="true">
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><path d="m21 21-4.3-4.3"></path></svg>
                </span>
                <div>
                  <p class="font-semibold text-base-content">Busca rápida por categoria</p>
                  <p class="mt-1 text-sm text-base-content/70 leading-relaxed">Filtre por mochila, eletrônico, documento, chave e outras categorias para achar mais rápido.</p>
                </div>
              </li>
              <li class="flex gap-4">
                <span class="mt-0.5 inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-primary/10 text-primary" aria-hidden="true">
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13S3 17 3 10a9 9 0 0 1 18 0Z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                </span>
                <div>
                  <p class="font-semibold text-base-content">Informação clara de retirada</p>
                  <p class="mt-1 text-sm text-base-content/70 leading-relaxed">Cada item mostra local, data e o contato da secretaria para você saber onde retirar.</p>
                </div>
              </li>
            </ul>
          </div>

          <!-- Card de contato / CTA lateral -->
          <div id="contato" class="card bg-base-100 border border-base-300/60 shadow-sm">
            <div class="card-body p-6 sm:p-8">
              <p class="badge badge-soft badge-primary font-semibold w-fit">Contato da secretaria</p>
              <h3 class="mt-4 text-2xl font-bold text-base-content">Encontrou seu item no mural?</h3>
              <p class="mt-2 text-base-content/70 leading-relaxed">
                Procure a secretaria para confirmar e retirar o objeto. Leve um documento de identificação.
              </p>

              <div class="divider my-2"></div>

              <dl class="space-y-4 text-sm sm:text-base">
                <div class="flex gap-3">
                  <dt class="font-medium text-base-content min-w-[90px]">Local:</dt>
                  <dd class="text-base-content/75">Bloco G, CAE, sala 38</dd>
                </div>
                <div class="flex gap-3">
                  <dt class="font-medium text-base-content min-w-[90px]">Telefone:</dt>
                  <dd>
                    <a href="tel:+551188888888" class="link link-primary font-medium">(11) 8888-8888</a>
                  </dd>
                </div>
                <div class="flex gap-3">
                  <dt class="font-medium text-base-content min-w-[90px]">E-mail:</dt>
                  <dd>
                    <a href="mailto:secretaria@ifsp.edu.br" class="link link-primary font-medium break-all">secretaria@ifsp.edu.br</a>
                  </dd>
                </div>
                <div class="flex gap-3">
                  <dt class="font-medium text-base-content min-w-[90px]">Horário:</dt>
                  <dd class="text-base-content/75">Segunda a sexta, 7h às 18h</dd>
                </div>
              </dl>

              <div class="card-actions mt-6">
                <a href="cadastro.php" class="btn btn-primary w-full sm:w-auto font-semibold">Acessar o mural</a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ==================== CTA FINAL ==================== -->
    <section class="px-4 sm:px-6 lg:px-8 pb-16 lg:pb-20" aria-labelledby="titulo-cta-final">
      <div class="mx-auto max-w-7xl rounded-3xl bg-primary text-primary-content px-6 py-10 sm:px-10 sm:py-12">
        <div class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
          <div class="max-w-2xl">
            <h2 id="titulo-cta-final" class="text-2xl sm:text-3xl font-extrabold tracking-tight">
              Pronto para procurar seu item?
            </h2>
            <p class="mt-3 text-primary-content/85 text-base leading-relaxed">
              Crie sua conta com o e-mail institucional e consulte o mural de objetos achados do campus.
            </p>
          </div>
          <div class="flex flex-col sm:flex-row gap-3 shrink-0">
            <a href="cadastro.php" class="btn bg-white text-primary hover:bg-base-100 border-0 font-semibold">Criar conta</a>
            <a href="login.php" class="btn btn-outline border-white/50 text-white hover:bg-white/10 hover:border-white font-semibold">Entrar</a>
          </div>
        </div>
      </div>
    </section>

  </main>
  <!-- ==================== RODAPÉ ==================== -->
  <footer class="border-t border-base-300/60 bg-base-100">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-8">
      <div class="flex flex-col gap-6 md:flex-row md:items-center md:justify-between">
        <div class="flex items-center gap-3">
          <span class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-primary/10 text-primary" aria-hidden="true">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
              <circle cx="11" cy="11" r="7"></circle>
              <path d="m20 20-3.5-3.5"></path>
              <path d="M8 11h6"></path>
              <path d="M11 8v6"></path>
            </svg>
          </span>
          <div>
            <p class="font-bold text-base-content">Find<span class="text-primary">It</span></p>
            <p class="text-sm text-base-content/65">Mural de objetos achados do campus</p>
          </div>
        </div>

        <nav aria-label="Links do rodapé">
          <ul class="flex flex-wrap gap-x-5 gap-y-2 text-sm text-base-content/75">
            <li><a href="login.php" class="link link-hover hover:text-primary">Entrar</a></li>
            <li><a href="cadastro.php" class="link link-hover hover:text-primary">Criar conta</a></li>
            <li><a href="#como-funciona" class="link link-hover hover:text-primary">Como funciona</a></li>
            <li><a href="#contato" class="link link-hover hover:text-primary">Contato</a></li>
          </ul>
        </nav>
      </div>

      <div class="divider my-4"></div>

      <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between text-sm text-base-content/60">
        <p>&copy; 2026 FindIt — Projeto acadêmico do campus.</p>
        <p>Acesso exclusivo com e-mail institucional.</p>
      </div>
    </div>
  </footer>

  <!-- JS do FlyonUI (carregado para componentes interativos; a página funciona sem JS) -->
  
  <script src="assets/js/app.js" defer></script>
</body>
</html>
