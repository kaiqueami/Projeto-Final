<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/conexao.php';

if (estaLogado()) {
    redirecionar('mural.php');
}

$erroLogin = '';
$emailDigitado = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validarCsrf($_POST['csrf_token'] ?? null)) {
        $erroLogin = 'Sessão expirada. Recarregue a página e tente novamente.';
    } else {
        $emailDigitado = trim((string) ($_POST['email'] ?? ''));
        $senhaDigitada = (string) ($_POST['senha'] ?? '');

        if ($emailDigitado === '' || $senhaDigitada === '') {
            $erroLogin = 'Informe e-mail e senha.';
        } else {
            try {
                $stmt = $pdo->prepare(
                    'SELECT id, nome, email, senha_hash, perfil FROM usuarios WHERE email = :email LIMIT 1'
                );
                $stmt->execute([':email' => strtolower($emailDigitado)]);
                $usuario = $stmt->fetch();

                if ($usuario !== false && password_verify($senhaDigitada, (string) $usuario['senha_hash'])) {
                    session_regenerate_id(true);
                    $_SESSION['usuario_id'] = (int) $usuario['id'];
                    $_SESSION['usuario_nome'] = (string) $usuario['nome'];
                    $_SESSION['usuario_email'] = (string) $usuario['email'];
                    $_SESSION['usuario_perfil'] = (string) $usuario['perfil'];

                    $destino = $_SESSION['url_intencao'] ?? 'mural.php';
                    unset($_SESSION['url_intencao']);
                    redirecionar($destino);
                }

                $erroLogin = 'E-mail ou senha inválidos.';
            } catch (PDOException $e) {
                error_log('FindIt: falha ao autenticar usuário.');
                $erroLogin = 'Não foi possível entrar agora. Tente novamente em instantes.';
            }
        }
    }
}

$tokenCsrf = gerarCsrf();
?>
<!DOCTYPE html>
<html lang="pt-BR" data-theme="light">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Entrar no FindIt - Mural de objetos achados do campus.">
  <title>Entrar — FindIt</title>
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
        <a href="login.php" class="btn btn-ghost btn-sm sm:btn-md font-semibold" aria-current="page">Entrar</a>
        <a href="cadastro.php" class="btn btn-primary btn-sm sm:btn-md font-semibold">Criar conta</a>
      </div>
    </nav>
  </header>

  <main id="conteudo-principal" tabindex="-1" class="px-4 py-10 sm:py-14">
    <?= exibirFlash() ?>
    <div class="mx-auto w-full max-w-md">
      <div class="text-center mb-6">
        <p class="badge badge-soft badge-primary font-semibold mb-4">Acesso à comunidade</p>
        <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-base-content">Entrar no FindIt</h1>
        <p class="mt-3 text-base-content/70">Use seu e-mail institucional para consultar o mural de objetos achados.</p>
      </div>

      <div class="card bg-base-100 border border-base-300/60 shadow-sm">
        <div class="card-body p-6 sm:p-8">
          <div class="alert alert-soft alert-error mb-2 <?= $erroLogin === '' ? 'hidden' : '' ?>" role="alert" id="erro-geral" aria-live="polite"><?= e($erroLogin) ?></div>

          <form action="login.php" method="post" class="space-y-5" novalidate data-form="login" data-dominio="ifsp.edu.br,aluno.ifsp.edu.br,findit.com.br">
            <input type="hidden" name="csrf_token" value="<?= e($tokenCsrf) ?>">
            <div>
              <label class="label-text font-medium mb-1.5 block" for="email">E-mail institucional <span class="text-error">*</span></label>
              <input id="email" name="email" type="email" class="input input-bordered w-full" placeholder="nome@ifsp.edu.br" autocomplete="username" required aria-describedby="ajuda-email email-erro" value="<?= e($emailDigitado) ?>">
              <p id="ajuda-email" class="mt-2 text-sm text-base-content/60">Use o e-mail institucional (ex.: nome@ifsp.edu.br ou nome@aluno.ifsp.edu.br).</p>
              <p id="email-erro" class="mt-2 text-sm text-error hidden" aria-live="polite"></p>
            </div>

            <div>
              <div class="flex items-center justify-between gap-3 mb-1.5">
                <label class="label-text font-medium block" for="senha">Senha <span class="text-error">*</span></label>
              </div>
              <input id="senha" name="senha" type="password" class="input input-bordered w-full" placeholder="Digite sua senha" autocomplete="current-password" required aria-describedby="senha-erro">
              <p id="senha-erro" class="mt-2 text-sm text-error hidden" aria-live="polite"></p>
            </div>

            <button type="submit" class="btn btn-primary w-full font-semibold">Entrar</button>

            <p class="text-sm text-base-content/65 text-center">
              * Campos obrigatórios.
            </p>
          </form>
        </div>
      </div>

      <div class="mt-6 text-center space-y-3">
        <p class="text-base-content/75">
          Ainda não tem conta?
          <a href="cadastro.php" class="link link-primary font-semibold">Criar conta</a>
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
      <p>Acesso exclusivo com e-mail institucional.</p>
    </div>
  </footer>

  <script src="assets/js/app.js" defer></script>
</body>
</html>
