<!DOCTYPE html>
<html lang="pt-BR" data-theme="light">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Criar conta no FindIt - Mural de objetos achados do campus.">
  <title>Criar conta — FindIt</title>
  <link href="https://cdn.jsdelivr.net/npm/flyonui@2.4.1/flyonui.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
  <link rel="stylesheet" href="assets/css/estilo.css">
</head>
<body class="min-h-screen bg-base-200 text-base-content font-[system-ui,-apple-system,'Segoe_UI',Roboto,'Helvetica_Neue',Arial,sans-serif]">
  <a class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-[100] btn btn-primary shadow-lg" href="#conteudo-principal">Pular para o conteúdo</a>

  <header class="bg-base-100 border-b border-base-300/60">
    <nav class="navbar mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 min-h-[72px]" aria-label="Navegação principal">
      <div class="navbar-start">
        <a href="index.php" class="flex items-center gap-2 text-2xl font-extrabold tracking-tight" aria-label="FindIt - página inicial">
          <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-primary text-primary-content" aria-hidden="true">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="7"></circle><path d="m20 20-3.5-3.5"></path><path d="M8 11h6"></path><path d="M11 8v6"></path></svg>
          </span>
          <span>Find<span class="text-primary">It</span></span>
        </a>
      </div>
      <div class="navbar-end gap-2">
        <a href="login.php" class="btn btn-ghost btn-sm sm:btn-md font-semibold">Entrar</a>
        <a href="cadastro.php" class="btn btn-primary btn-sm sm:btn-md font-semibold" aria-current="page">Criar conta</a>
      </div>
    </nav>
  </header>

  <main id="conteudo-principal" tabindex="-1" class="px-4 py-10 sm:py-14">
    <div class="mx-auto w-full max-w-lg">
      <div class="text-center mb-6">
        <p class="badge badge-soft badge-primary font-semibold mb-4">Primeiro acesso</p>
        <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-base-content">Criar conta</h1>
        <p class="mt-3 text-base-content/70">Cadastre-se com seu e-mail institucional para acessar o mural de objetos achados.</p>
      </div>

      <div class="card bg-base-100 border border-base-300/60 shadow-sm">
        <div class="card-body p-6 sm:p-8">
          <div class="alert alert-soft alert-error mb-2 hidden" role="alert" id="erro-geral" aria-live="polite"></div>
          <form action="login.php" method="get" class="space-y-5" novalidate data-form="cadastro" data-dominio="ifsp.edu.br,aluno.ifsp.edu.br">
            <div>
              <label class="label-text font-medium mb-1.5 block" for="nome">Nome completo <span class="text-error">*</span></label>
              <input id="nome" name="nome" type="text" class="input input-bordered w-full" placeholder="Seu nome completo" autocomplete="name" required>
              <p id="nome-erro" class="mt-2 text-sm text-error hidden" aria-live="polite"></p>
            </div>

            <div>
              <label class="label-text font-medium mb-1.5 block" for="email">E-mail institucional <span class="text-error">*</span></label>
              <input id="email" name="email" type="email" class="input input-bordered w-full" placeholder="nome@ifsp.edu.br" autocomplete="email" required aria-describedby="ajuda-email">
              <p id="ajuda-email" class="mt-2 text-sm text-base-content/60">Use seu e-mail institucional (@ifsp.edu.br ou @aluno.ifsp.edu.br).</p>
            </div>

            <div>
              <label class="label-text font-medium mb-1.5 block" for="senha">Senha <span class="text-error">*</span></label>
              <input id="senha" name="senha" type="password" class="input input-bordered w-full" placeholder="Crie uma senha" autocomplete="new-password" required aria-describedby="ajuda-senha senha-erro">
              <p id="ajuda-senha" class="mt-2 text-sm text-base-content/60">Use pelo menos 8 caracteres.</p>
              <p id="senha-erro" class="mt-2 text-sm text-error hidden" aria-live="polite"></p>
            </div>

            <div>
              <label class="label-text font-medium mb-1.5 block" for="confirmar-senha">Confirmar senha <span class="text-error">*</span></label>
              <input id="confirmar-senha" name="confirmar_senha" type="password" class="input input-bordered w-full" placeholder="Digite a senha novamente" autocomplete="new-password" required>
              <p id="confirmar-senha-erro" class="mt-2 text-sm text-error hidden" aria-live="polite"></p>
            </div>

            <div class="rounded-xl bg-base-200/70 border border-base-300/60 p-4">
              <label class="flex items-start gap-3 cursor-pointer" for="termos">
                <input id="termos" name="termos" type="checkbox" class="checkbox checkbox-primary mt-0.5" required>
                <span class="text-sm text-base-content/75 leading-relaxed">
                  Confirmo que sou da comunidade acadêmica e usarei o mural para consultar itens achados no campus. <span class="text-error">*</span>
                </span>
              </label>
              <p id="erro-termos" class="mt-2 text-sm text-error hidden" aria-live="polite"></p>
            </div>

            <button type="submit" class="btn btn-primary w-full font-semibold">Criar conta</button>

            <p class="text-sm text-base-content/65 text-center">* Campos obrigatórios.</p>
          </form>
        </div>
      </div>

      <div class="mt-6 text-center space-y-3">
        <p class="text-base-content/75">
          Já tem conta?
          <a href="login.php" class="link link-primary font-semibold">Entrar</a>
        </p>
        <p>
          <a href="index.php" class="link link-hover text-sm text-base-content/65">Voltar para a página inicial</a>
        </p>
      </div>
    </div>
  </main>

  <footer class="border-t border-base-300/60 bg-base-100 mt-auto">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-6 text-sm text-base-content/60 flex flex-col sm:flex-row gap-2 sm:items-center sm:justify-between">
      <p>&copy; 2026 FindIt — Mural de objetos achados do campus.</p>
      <p>Cadastro restrito ao e-mail institucional.</p>
    </div>
  </footer>
  
  <script src="assets/js/app.js" defer></script>
</body>
</html>
