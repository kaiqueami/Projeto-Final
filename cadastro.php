<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/conexao.php';

if (estaLogado()) {
    redirecionar('index.php');
}

$configCadastro = require __DIR__ . '/includes/config.php';

$nomeDigitado = '';
$prontuarioDigitado = '';
$emailDigitado = '';
$erroGeral = '';
$erroCampo = [
    'nome'       => '',
    'prontuario' => '',
    'email'      => '',
    'senha'      => '',
    'confirmar'  => '',
    'termos'     => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validarCsrf($_POST['csrf_token'] ?? null)) {
        $erroGeral = 'Sessão expirada. Recarregue a página e tente novamente.';
    } else {
        $nomeDigitado = trim((string) ($_POST['nome'] ?? ''));
        $prontuarioDigitado = normalizarProntuario((string) ($_POST['prontuario'] ?? ''));
        $emailDigitado = normalizarEmail((string) ($_POST['email'] ?? ''));
        $senha = (string) ($_POST['senha'] ?? '');
        $confirmarSenha = (string) ($_POST['confirmar_senha'] ?? '');
        $termos = (string) ($_POST['termos'] ?? '');

        if ($nomeDigitado === '') {
            $erroCampo['nome'] = 'Informe seu nome.';
        } elseif (mb_strlen($nomeDigitado, 'UTF-8') > 100) {
            $erroCampo['nome'] = 'O nome deve ter no máximo 100 caracteres.';
        }

        if ($prontuarioDigitado === '') {
            $erroCampo['prontuario'] = 'Informe seu prontuário.';
        } elseif (!prontuarioValido($prontuarioDigitado)) {
            $erroCampo['prontuario'] = 'Use o formato GU + 7 números (ex.: GU3077578).';
        }

        $emailAdmin = normalizarEmail((string) ($configCadastro['emailAdmin'] ?? ''));
        $dominio = (string) ($configCadastro['dominioInstitucional'] ?? '');

        if ($emailDigitado === $emailAdmin) {
            $erroCampo['email'] = 'Este e-mail é reservado à secretaria. Use sua conta institucional.';
        } elseif ($emailDigitado === '' || !emailInstitucionalValido($emailDigitado, $dominio)) {
            $erroCampo['email'] = 'Use um e-mail @ifsp.edu.br (ou subdomínio, como @aluno.ifsp.edu.br).';
        }

        if (strlen($senha) < 8) {
            $erroCampo['senha'] = 'A senha deve ter no mínimo 8 caracteres.';
        }

        if ($confirmarSenha === '' || $confirmarSenha !== $senha) {
            $erroCampo['confirmar'] = 'As senhas não conferem.';
        }

        if ($termos !== '1') {
            $erroCampo['termos'] = 'Você precisa confirmar este campo para continuar.';
        }

        $mensagens = array_filter($erroCampo, static fn(string $item): bool => $item !== '');
        $erroGeral = implode(' ', $mensagens);

        if ($erroGeral === '') {
            try {
                $verificar = conexaoFindIt()->prepare(
                    'SELECT email, prontuario FROM usuarios WHERE email = :email OR prontuario = :prontuario LIMIT 1'
                );
                $verificar->execute([
                    ':email' => $emailDigitado,
                    ':prontuario' => $prontuarioDigitado,
                ]);
                $existente = $verificar->fetch();

                if ($existente !== false) {
                    if (normalizarEmail((string) ($existente['email'] ?? '')) === $emailDigitado) {
                        $erroGeral = 'Este e-mail já está cadastrado. Tente entrar.';
                    } else {
                        $erroGeral = 'Este prontuário já está cadastrado. Tente entrar.';
                    }
                } else {
                    $inserir = conexaoFindIt()->prepare(
                        'INSERT INTO usuarios (nome, prontuario, email, senha_hash, perfil, ativo)
                         VALUES (:nome, :prontuario, :email, :senha_hash, :perfil, :ativo)'
                    );
                    $inserir->execute([
                        ':nome' => $nomeDigitado,
                        ':prontuario' => $prontuarioDigitado,
                        ':email' => $emailDigitado,
                        ':senha_hash' => password_hash($senha, PASSWORD_DEFAULT),
                        ':perfil' => 'comum',
                        ':ativo' => 1,
                    ]);

                    definirFlash('sucesso', 'Conta criada com sucesso. Faça login para continuar.');
                    redirecionar('login.php');
                }
            } catch (PDOException $e) {
                error_log('FindIt: falha ao cadastrar usuário.');
                $erroGeral = 'Não foi possível concluir o cadastro agora. Tente novamente em instantes.';
            }
        }
    }
}

$tokenCsrf = gerarCsrf();
$tituloPagina = 'Criar conta - FindIt';
$descricaoPagina = 'Crie sua conta com e-mail institucional para acessar o mural.';
$paginaAtiva = 'cadastro';
require __DIR__ . '/includes/header.php';
?>

<div class="mx-auto w-full max-w-lg">
  <div class="text-center mb-6">
    <p class="badge badge-soft badge-primary font-semibold mb-4">Primeiro acesso</p>
    <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-base-content">Criar conta</h1>
    <p class="mt-3 text-base-content/70">Cadastre-se com seu e-mail institucional para acessar o mural de objetos achados.</p>
  </div>

  <div class="card bg-base-100 border border-base-300/60 shadow-sm">
    <div class="card-body p-6 sm:p-8">
      <div class="alert alert-soft alert-error mb-2 <?= $erroGeral === '' ? 'hidden' : '' ?>" role="alert" id="erro-geral" aria-live="polite"><?= e($erroGeral) ?></div>
      <form action="cadastro.php" method="post" class="space-y-5" novalidate data-form="cadastro">
        <input type="hidden" name="csrf_token" value="<?= e($tokenCsrf) ?>">

        <div>
          <label class="label-text font-medium mb-1.5 block" for="nome">Nome completo <span class="text-error">*</span></label>
          <input id="nome" name="nome" type="text" class="input input-bordered w-full <?= $erroCampo['nome'] !== '' ? 'input-error' : '' ?>" placeholder="Seu nome completo" autocomplete="name" required aria-invalid="<?= $erroCampo['nome'] !== '' ? 'true' : 'false' ?>" aria-describedby="nome-erro" value="<?= e($nomeDigitado) ?>">
          <p id="nome-erro" class="mt-2 text-sm text-error <?= $erroCampo['nome'] === '' ? 'hidden' : '' ?>" aria-live="polite"><?= e($erroCampo['nome']) ?></p>
        </div>

        <div>
          <label class="label-text font-medium mb-1.5 block" for="prontuario">Prontuário <span class="text-error">*</span></label>
          <input id="prontuario" name="prontuario" type="text" class="input input-bordered w-full <?= $erroCampo['prontuario'] !== '' ? 'input-error' : '' ?>" placeholder="GU0000000" autocomplete="username" required maxlength="9" aria-invalid="<?= $erroCampo['prontuario'] !== '' ? 'true' : 'false' ?>" aria-describedby="ajuda-prontuario prontuario-erro" value="<?= e($prontuarioDigitado) ?>">
          <p id="ajuda-prontuario" class="mt-2 text-sm text-base-content/60">Formato: GU + 7 números (ex.: GU3077578).</p>
          <p id="prontuario-erro" class="mt-2 text-sm text-error <?= $erroCampo['prontuario'] === '' ? 'hidden' : '' ?>" aria-live="polite"><?= e($erroCampo['prontuario']) ?></p>
        </div>

        <div>
          <label class="label-text font-medium mb-1.5 block" for="email">E-mail institucional <span class="text-error">*</span></label>
          <input id="email" name="email" type="email" class="input input-bordered w-full <?= $erroCampo['email'] !== '' ? 'input-error' : '' ?>" placeholder="nome@ifsp.edu.br" autocomplete="email" required aria-invalid="<?= $erroCampo['email'] !== '' ? 'true' : 'false' ?>" aria-describedby="ajuda-email email-erro" value="<?= e($emailDigitado) ?>">
          <p id="ajuda-email" class="mt-2 text-sm text-base-content/60">Use @ifsp.edu.br ou subdomínio válido.</p>
          <p id="email-erro" class="mt-2 text-sm text-error <?= $erroCampo['email'] === '' ? 'hidden' : '' ?>" aria-live="polite"><?= e($erroCampo['email']) ?></p>
        </div>

        <div>
          <label class="label-text font-medium mb-1.5 block" for="senha">Senha <span class="text-error">*</span></label>
          <input id="senha" name="senha" type="password" class="input input-bordered w-full <?= $erroCampo['senha'] !== '' ? 'input-error' : '' ?>" placeholder="Crie uma senha" autocomplete="new-password" required aria-invalid="<?= $erroCampo['senha'] !== '' ? 'true' : 'false' ?>" aria-describedby="ajuda-senha senha-erro">
          <p id="ajuda-senha" class="mt-2 text-sm text-base-content/60">Use pelo menos 8 caracteres.</p>
          <p id="senha-erro" class="mt-2 text-sm text-error <?= $erroCampo['senha'] === '' ? 'hidden' : '' ?>" aria-live="polite"><?= e($erroCampo['senha']) ?></p>
        </div>

        <div>
          <label class="label-text font-medium mb-1.5 block" for="confirmar-senha">Confirmar senha <span class="text-error">*</span></label>
          <input id="confirmar-senha" name="confirmar_senha" type="password" class="input input-bordered w-full <?= $erroCampo['confirmar'] !== '' ? 'input-error' : '' ?>" placeholder="Digite a senha novamente" autocomplete="new-password" required aria-invalid="<?= $erroCampo['confirmar'] !== '' ? 'true' : 'false' ?>" aria-describedby="confirmar-senha-erro">
          <p id="confirmar-senha-erro" class="mt-2 text-sm text-error <?= $erroCampo['confirmar'] === '' ? 'hidden' : '' ?>" aria-live="polite"><?= e($erroCampo['confirmar']) ?></p>
        </div>

        <div class="rounded-xl bg-base-200/70 border border-base-300/60 p-4">
          <label class="grid w-full grid-cols-[1.25rem_minmax(0,1fr)] items-start gap-3 cursor-pointer" for="termos">
            <input id="termos" name="termos" type="checkbox" value="1" class="checkbox checkbox-primary mt-0.5" aria-invalid="<?= $erroCampo['termos'] !== '' ? 'true' : 'false' ?>" aria-describedby="erro-termos" <?= $termos === '1' ? 'checked' : '' ?>>
            <span class="block min-w-0 text-sm text-base-content/75 leading-relaxed whitespace-normal break-words [overflow-wrap:anywhere]">Confirmo que sou da comunidade acadêmica e usarei o mural para consultar itens achados no campus. <span class="text-error">*</span></span>
          </label>
          <p id="erro-termos" class="mt-2 ml-8 text-sm text-error break-words <?= $erroCampo['termos'] === '' ? 'hidden' : '' ?>" aria-live="polite"><?= e($erroCampo['termos']) ?></p>
        </div>

        <button type="submit" class="btn btn-primary w-full font-semibold">Criar conta</button>
        <p class="text-sm text-base-content/65 text-center">* Campos obrigatórios.</p>
      </form>
    </div>
  </div>

  <p class="mt-6 text-center text-base-content/75">Já tem conta? <a href="login.php" class="link link-primary font-semibold">Entrar</a></p>
</div>

<?php require __DIR__ . '/includes/footer.php';
