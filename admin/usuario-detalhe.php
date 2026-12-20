<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/conexao.php';

exigirLogin();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if ($id === false || $id === null || (int) $id < 1) {
    definirFlash('erro', 'Usuário não encontrado.');
    redirecionar('admin/usuarios.php');
}

try {
    $stmt = conexaoFindIt()->prepare(
        'SELECT id, nome, prontuario, email, perfil, ativo, excluido_em, criado_em, atualizado_em
         FROM usuarios
         WHERE id = :id
         LIMIT 1'
    );
    $stmt->execute([':id' => (int) $id]);
    $usuario = $stmt->fetch();
} catch (PDOException $e) {
    error_log('FindIt: falha ao carregar detalhe do usuário.');
    erroAmigavel('Não foi possível carregar o usuário agora. Tente novamente em instantes.');
}

if ($usuario === false || $usuario['excluido_em'] !== null) {
    definirFlash('erro', 'Usuário não encontrado.');
    redirecionar('admin/usuarios.php');
}

$usuarioLogado = usuarioAtual();
$ehAdmin = $usuarioLogado !== null && $usuarioLogado['perfil'] === 'admin';
$tokenCsrf = gerarCsrf();
$tituloPagina = 'Detalhe do usuário - FindIt';
$descricaoPagina = 'Detalhes do usuário.';
$paginaAtiva = 'admin-usuarios';
$prefixo = '../';
require __DIR__ . '/../includes/header.php';
?>

<div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
  <div>
    <p class="text-sm font-semibold text-primary uppercase tracking-wider">Usuário</p>
    <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-base-content"><?= e((string) $usuario['nome']) ?></h1>
    <p class="mt-3 text-base-content/70">Detalhes do cadastro do usuário.</p>
  </div>
  <div class="flex flex-wrap gap-2">
    <a href="usuarios.php" class="btn btn-ghost btn-sm font-semibold">Voltar</a>
    <?php if ($ehAdmin): ?>
      <a href="usuario-form.php?id=<?= (int) $usuario['id'] ?>" class="btn btn-outline btn-sm font-semibold">Editar</a>
      <form action="usuario-excluir.php" method="post" class="inline" data-confirmar="Excluir o usuário &quot;<?= e((string) $usuario['nome']) ?>&quot;? Esta ação é uma exclusão lógica.">
        <input type="hidden" name="csrf_token" value="<?= e($tokenCsrf) ?>">
        <input type="hidden" name="id" value="<?= (int) $usuario['id'] ?>">
        <button type="submit" class="btn btn-error btn-outline btn-sm font-semibold">Excluir</button>
      </form>
    <?php endif; ?>
  </div>
</div>

<section class="mt-8 card bg-base-100 border border-base-300/60 shadow-sm max-w-3xl">
  <div class="card-body p-6 sm:p-8">
    <dl class="grid gap-5 sm:grid-cols-2">
      <div>
        <dt class="text-sm font-semibold text-base-content/60">ID</dt>
        <dd class="mt-1 text-base-content">#<?= (int) $usuario['id'] ?></dd>
      </div>
      <div>
        <dt class="text-sm font-semibold text-base-content/60">Nome</dt>
        <dd class="mt-1 text-base-content"><?= e((string) $usuario['nome']) ?></dd>
      </div>
      <div>
        <dt class="text-sm font-semibold text-base-content/60">Prontuário</dt>
        <dd class="mt-1 text-base-content"><?= e((string) ($usuario['prontuario'] ?? '—')) ?></dd>
      </div>
      <div>
        <dt class="text-sm font-semibold text-base-content/60">E-mail</dt>
        <dd class="mt-1 text-base-content break-words"><?= e((string) $usuario['email']) ?></dd>
      </div>
      <div>
        <dt class="text-sm font-semibold text-base-content/60">Perfil</dt>
        <dd class="mt-1 text-base-content"><?= ((string) $usuario['perfil'] === 'admin') ? 'Admin' : 'Comum' ?></dd>
      </div>
      <div>
        <dt class="text-sm font-semibold text-base-content/60">Status</dt>
        <dd class="mt-1">
          <span class="badge badge-<?= ((int) $usuario['ativo'] === 1) ? 'success' : 'error' ?> badge-soft badge-sm font-semibold">
            <?= ((int) $usuario['ativo'] === 1) ? 'Ativo' : 'Inativo' ?>
          </span>
        </dd>
      </div>
      <div>
        <dt class="text-sm font-semibold text-base-content/60">Criado em</dt>
        <dd class="mt-1 text-base-content"><?= e(formatarDataHora(isset($usuario['criado_em']) ? (string) $usuario['criado_em'] : null)) ?></dd>
      </div>
      <div>
        <dt class="text-sm font-semibold text-base-content/60">Atualizado em</dt>
        <dd class="mt-1 text-base-content"><?= e(formatarDataHora(isset($usuario['atualizado_em']) ? (string) $usuario['atualizado_em'] : null)) ?></dd>
      </div>
    </dl>
  </div>
</section>

<?php require __DIR__ . '/../includes/footer.php';
