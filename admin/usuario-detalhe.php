<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/conexao.php';
require_once __DIR__ . '/../includes/funcoes.php';

$configFindIt = require __DIR__ . '/../includes/config.php';
$authService  = new AuthService(new UsuarioRepositorio(Conexao::instancia((array) $configFindIt['db'])));
$usuarioRepo  = new UsuarioRepositorio(Conexao::instancia((array) $configFindIt['db']));

exigirLogin();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if ($id === false || $id === null || (int) $id < 1) {
    definirFlash('erro', 'Usuário não encontrado.');
    redirecionar('admin/usuarios.php');
}

try {
    $usuario = $usuarioRepo->buscarPorId((int) $id);
} catch (\PDOException $e) {
    error_log('FindIt: falha ao carregar detalhe do usuário.');
    erroAmigavel('Não foi possível carregar o usuário agora. Tente novamente em instantes.');
}

if ($usuario === null || !$usuario->estaAtivo()) {
    definirFlash('erro', 'Usuário não encontrado.');
    redirecionar('admin/usuarios.php');
}

$usuarioLogado = $authService->usuarioAtual();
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
    <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-base-content"><?= e($usuario->nome) ?></h1>
    <p class="mt-3 text-base-content/70">Detalhes do cadastro do usuário.</p>
  </div>
  <div class="flex flex-wrap gap-2">
    <a href="usuarios.php" class="btn btn-ghost btn-sm font-semibold">Voltar</a>
    <?php if ($ehAdmin): ?>
      <a href="usuario-form.php?id=<?= (int) $usuario->id ?>" class="btn btn-outline btn-sm font-semibold">Editar</a>
      <form action="usuario-excluir.php" method="post" class="inline" data-confirmar="Excluir o usuário &quot;<?= e($usuario->nome) ?>&quot;? Esta ação é uma exclusão lógica.">
        <input type="hidden" name="csrf_token" value="<?= e($tokenCsrf) ?>">
        <input type="hidden" name="id" value="<?= (int) $usuario->id ?>">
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
        <dd class="mt-1 text-base-content">#<?= (int) $usuario->id ?></dd>
      </div>
      <div>
        <dt class="text-sm font-semibold text-base-content/60">Nome</dt>
        <dd class="mt-1 text-base-content"><?= e($usuario->nome) ?></dd>
      </div>
      <div>
        <dt class="text-sm font-semibold text-base-content/60">Prontuário</dt>
        <dd class="mt-1 text-base-content"><?= e($usuario->prontuario ?? '—') ?></dd>
      </div>
      <div>
        <dt class="text-sm font-semibold text-base-content/60">E-mail</dt>
        <dd class="mt-1 text-base-content break-words"><?= e($usuario->email) ?></dd>
      </div>
      <div>
        <dt class="text-sm font-semibold text-base-content/60">Perfil</dt>
        <dd class="mt-1 text-base-content"><?= $usuario->ehAdmin() ? 'Admin' : 'Comum' ?></dd>
      </div>
      <div>
        <dt class="text-sm font-semibold text-base-content/60">Status</dt>
        <dd class="mt-1">
          <span class="badge badge-<?= $usuario->estaAtivo() ? 'success' : 'error' ?> badge-soft badge-sm font-semibold">
            <?= $usuario->estaAtivo() ? 'Ativo' : 'Inativo' ?>
          </span>
        </dd>
      </div>
      <div>
        <dt class="text-sm font-semibold text-base-content/60">Criado em</dt>
        <dd class="mt-1 text-base-content"><?= e(formatarDataHora($usuario->criadoEm ?? null)) ?></dd>
      </div>
      <div>
        <dt class="text-sm font-semibold text-base-content/60">Atualizado em</dt>
        <dd class="mt-1 text-base-content"><?= e(formatarDataHora($usuario->atualizadoEm ?? null)) ?></dd>
      </div>
    </dl>
  </div>
</section>

<?php require __DIR__ . '/../includes/footer.php';
