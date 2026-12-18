<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/conexao.php';

exigirAdmin();

$admin = usuarioAtual();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validarCsrf($_POST['csrf_token'] ?? null)) {
        definirFlash('erro', 'Sessão expirada. Tente novamente.');
        redirecionar('admin/usuarios.php');
    }

    $acao = (string) ($_POST['acao'] ?? '');
    $idAlvo = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

    if ($idAlvo === false || (int) $idAlvo < 1) {
        definirFlash('erro', 'Usuário inválido.');
        redirecionar('admin/usuarios.php');
    }

    try {
        $buscar = conexaoFindIt()->prepare('SELECT id, nome, email, perfil, ativo FROM usuarios WHERE id = :id LIMIT 1');
        $buscar->execute([':id' => (int) $idAlvo]);
        $alvo = $buscar->fetch();

        if ($alvo === false) {
            definirFlash('erro', 'Usuário não encontrado.');
            redirecionar('admin/usuarios.php');
        }

        $perfilAlvo = (string) $alvo['perfil'];
        $ehProprio = (int) $alvo['id'] === (int) ($admin['id'] ?? 0);

        if ($perfilAlvo === 'admin' && !$ehProprio) {
            definirFlash('erro', 'Não é permitido alterar outro administrador por esta tela.');
            redirecionar('admin/usuarios.php');
        }

        if ($acao === 'redefinir') {
            $senha = (string) ($_POST['senha'] ?? '');
            $confirmar = (string) ($_POST['confirmar_senha'] ?? '');

            if (strlen($senha) < 8 || $senha !== $confirmar) {
                definirFlash('erro', 'A senha temporária deve ter no mínimo 8 caracteres e a confirmação deve coincidir.');
                redirecionar('admin/usuarios.php');
            }

            $atualizar = conexaoFindIt()->prepare('UPDATE usuarios SET senha_hash = :senha_hash WHERE id = :id LIMIT 1');
            $atualizar->execute([
                ':senha_hash' => password_hash($senha, PASSWORD_DEFAULT),
                ':id' => (int) $alvo['id'],
            ]);

            definirFlash('sucesso', 'Senha temporária definida. Comunique-a presencialmente ao usuário.');
        } elseif ($acao === 'bloquear') {
            if ($ehProprio || $perfilAlvo !== 'comum') {
                definirFlash('erro', 'Somente usuários comuns podem ser bloqueados, e nunca a própria secretaria.');
                redirecionar('admin/usuarios.php');
            }

            $atualizar = conexaoFindIt()->prepare("UPDATE usuarios SET ativo = 0 WHERE id = :id AND perfil = 'comum' LIMIT 1");
            $atualizar->execute([':id' => (int) $alvo['id']]);
            definirFlash('sucesso', 'Usuário bloqueado. Ele não poderá fazer login.');
        } elseif ($acao === 'desbloquear') {
            if ($perfilAlvo !== 'comum') {
                definirFlash('erro', 'Somente usuários comuns podem ser desbloqueados.');
                redirecionar('admin/usuarios.php');
            }

            $atualizar = conexaoFindIt()->prepare("UPDATE usuarios SET ativo = 1 WHERE id = :id AND perfil = 'comum' LIMIT 1");
            $atualizar->execute([':id' => (int) $alvo['id']]);
            definirFlash('sucesso', 'Usuário desbloqueado.');
        } else {
            definirFlash('erro', 'Ação desconhecida.');
        }
    } catch (PDOException $e) {
        error_log('FindIt: falha ao gerenciar usuário.');
        definirFlash('erro', 'Não foi possível concluir a ação agora.');
    }

    redirecionar('admin/usuarios.php');
}

try {
    $usuarios = conexaoFindIt()->query(
        'SELECT id, nome, prontuario, email, perfil, ativo, criado_em
         FROM usuarios
         ORDER BY perfil ASC, ativo DESC, nome ASC'
    )->fetchAll();
} catch (PDOException $e) {
    error_log('FindIt: falha ao listar usuários.');
    erroAmigavel('Não foi possível carregar os usuários agora. Tente novamente em instantes.');
}

$tokenCsrf = gerarCsrf();
$tituloPagina = 'Usuários - FindIt';
$descricaoPagina = 'Administração de usuários da secretaria.';
$paginaAtiva = 'admin';
$prefixo = '../';
require __DIR__ . '/../includes/header.php';
?>

<div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
  <div>
    <p class="text-sm font-semibold text-primary uppercase tracking-wider">Secretaria</p>
    <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-base-content">Usuários</h1>
    <p class="mt-3 text-base-content/70 max-w-2xl">Redefina senhas e bloqueie usuários comuns. A própria secretaria também pode redefinir sua senha aqui.</p>
  </div>
  <a href="itens.php" class="btn btn-ghost btn-sm font-semibold">Voltar aos itens</a>
</div>

<section class="mt-8 space-y-4" aria-label="Lista de usuários">
  <?php foreach ($usuarios as $usuario): ?>
    <?php
      $id = (int) $usuario['id'];
      $ehAdmin = (string) $usuario['perfil'] === 'admin';
      $ativo = (int) $usuario['ativo'] === 1;
      $ehProprio = $id === (int) ($admin['id'] ?? 0);
    ?>
    <article class="card bg-base-100 border border-base-300/60 shadow-sm">
      <div class="card-body p-5 sm:p-6">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
          <div>
            <div class="flex flex-wrap items-center gap-2">
              <h2 class="text-lg font-bold"><?= e((string) $usuario['nome']) ?></h2>
              <span class="badge badge-<?= $ehAdmin ? 'primary' : 'neutral' ?> badge-soft badge-sm font-semibold"><?= $ehAdmin ? 'Secretaria' : 'Comum' ?></span>
              <span class="badge badge-<?= $ativo ? 'success' : 'error' ?> badge-soft badge-sm font-semibold"><?= $ativo ? 'Ativo' : 'Bloqueado' ?></span>
              <?php if ($ehProprio): ?><span class="badge badge-outline badge-sm">Você</span><?php endif; ?>
            </div>
            <p class="mt-2 text-sm text-base-content/70">Prontuário: <strong><?= e((string) ($usuario['prontuario'] ?? '—')) ?></strong></p>
            <p class="text-sm text-base-content/70">E-mail: <strong><?= e((string) $usuario['email']) ?></strong></p>
          </div>

          <div class="flex flex-col gap-3 lg:w-[420px]">
            <form action="usuarios.php" method="post" class="rounded-xl bg-base-200/60 p-4" novalidate>
              <input type="hidden" name="csrf_token" value="<?= e($tokenCsrf) ?>">
              <input type="hidden" name="id" value="<?= $id ?>">
              <input type="hidden" name="acao" value="redefinir">
              <p class="text-sm font-semibold mb-2">Redefinir senha temporária</p>
              <div class="grid gap-2 sm:grid-cols-2">
                <input name="senha" type="password" class="input input-bordered input-sm w-full" placeholder="Nova senha" minlength="8" required aria-label="Nova senha temporária">
                <input name="confirmar_senha" type="password" class="input input-bordered input-sm w-full" placeholder="Confirmar senha" minlength="8" required aria-label="Confirmar senha temporária">
              </div>
              <button type="submit" class="btn btn-primary btn-sm mt-3 w-full font-semibold">Definir senha</button>
            </form>

            <?php if (!$ehAdmin): ?>
              <form action="usuarios.php" method="post" class="flex gap-2">
                <input type="hidden" name="csrf_token" value="<?= e($tokenCsrf) ?>">
                <input type="hidden" name="id" value="<?= $id ?>">
                <input type="hidden" name="acao" value="<?= $ativo ? 'bloquear' : 'desbloquear' ?>">
                <button type="submit" class="btn btn-<?= $ativo ? 'error' : 'success' ?> btn-outline btn-sm w-full font-semibold">
                  <?= $ativo ? 'Bloquear usuário' : 'Desbloquear usuário' ?>
                </button>
              </form>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </article>
  <?php endforeach; ?>
</section>

<?php require __DIR__ . '/../includes/footer.php';
