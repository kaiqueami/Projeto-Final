<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/conexao.php';
require_once __DIR__ . '/includes/funcoes.php';

$configFindIt = require __DIR__ . '/includes/config.php';
$authService  = new AuthService(new UsuarioRepositorio(Conexao::instancia((array) $configFindIt['db'])));

if ($authService->estaLogado()) {
    redirecionar('index.php');
}

$erroLogin = '';
$emailDigitado = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validarCsrf($_POST['csrf_token'] ?? null)) {
        $erroLogin = 'Sessão expirada. Recarregue a página e tente novamente.';
    } else {
        $emailDigitado = normalizarEmail((string) ($_POST['email'] ?? ''));
        $senhaDigitada = (string) ($_POST['senha'] ?? '');

        if ($emailDigitado === '' || $senhaDigitada === '') {
            $erroLogin = 'Informe e-mail e senha.';
        } else {
            $resultado = $authService->login($emailDigitado, $senhaDigitada);

            if ($resultado['ok']) {
                $destino = $authService->destinoPosLogin();
                $authService->limparIntencao();
                redirecionar($destino);
            }

            $erroLogin = $resultado['mensagem'] ?? 'E-mail ou senha inválidos.';
        }
    }
}

$tokenCsrf = gerarCsrf();
$tituloPagina = 'Entrar - FindIt';
$descricaoPagina = 'Entrar no FindIt para consultar o mural de objetos achados.';
$paginaAtiva = 'login';
require __DIR__ . '/includes/header.php';
?>

<div class="mx-auto w-full max-w-md">
  <div class="text-center mb-6">
    <p class="badge badge-soft badge-primary font-semibold mb-4">Acesso ao mural</p>
    <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-base-content">Entrar</h1>
    <p class="mt-3 text-base-content/70">Use seu e-mail institucional para consultar os objetos achados.</p>
  </div>

  <div class="card bg-base-100 border border-base-300/60 shadow-sm">
    <div class="card-body p-6 sm:p-8">
      <div class="alert alert-soft alert-error mb-2 <?= $erroLogin === '' ? 'hidden' : '' ?>" role="alert" id="erro-login" aria-live="polite"><?= e($erroLogin) ?></div>
      <form action="login.php" method="post" class="space-y-5" novalidate data-form="login">
        <input type="hidden" name="csrf_token" value="<?= e($tokenCsrf) ?>">

        <div>
          <label class="label-text font-medium mb-1.5 block" for="email">E-mail institucional <span class="text-error">*</span></label>
          <input id="email" name="email" type="email" class="input input-bordered w-full" placeholder="nome@ifsp.edu.br" autocomplete="email" required aria-invalid="false" aria-describedby="email-erro" value="<?= e($emailDigitado) ?>">
          <p id="email-erro" class="mt-2 text-sm text-error hidden" aria-live="polite"></p>
        </div>

        <div>
          <label class="label-text font-medium mb-1.5 block" for="senha">Senha <span class="text-error">*</span></label>
          <input id="senha" name="senha" type="password" class="input input-bordered w-full" placeholder="Digite sua senha" autocomplete="current-password" required aria-invalid="false" aria-describedby="senha-erro">
          <p id="senha-erro" class="mt-2 text-sm text-error hidden" aria-live="polite"></p>
        </div>

        <button type="submit" class="btn btn-primary w-full font-semibold">Entrar</button>
        <p class="text-sm text-base-content/65 text-center">* Campos obrigatórios.</p>
      </form>
    </div>
  </div>

  <p class="mt-6 text-center text-base-content/75">
    Não tem conta? <a href="cadastro.php" class="link link-primary font-semibold">Criar conta</a>
  </p>
</div>

<?php require __DIR__ . '/includes/footer.php';
