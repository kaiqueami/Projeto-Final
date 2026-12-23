<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/conexao.php';
require_once __DIR__ . '/../includes/funcoes.php';

$configFindIt = require __DIR__ . '/../includes/config.php';
$authService  = new AuthService(new UsuarioRepositorio(Conexao::instancia((array) $configFindIt['db'])));
$usuarioRepo  = new UsuarioRepositorio(Conexao::instancia((array) $configFindIt['db']));

exigirLogin();

$usuarioLogado = $authService->usuarioAtual();
$ehAdmin       = $usuarioLogado !== null && $usuarioLogado['perfil'] === 'admin';

try {
    $usuarios = $usuarioRepo->listarComuns();
} catch (\PDOException $e) {
    error_log('FindIt: falha ao listar usuários.');
    erroAmigavel('Não foi possível carregar os usuários agora. Tente novamente em instantes.');
}

$tokenCsrf = gerarCsrf();
$tituloPagina = 'Usuários - FindIt';
$descricaoPagina = 'Cadastro de usuários.';
$paginaAtiva = 'admin-usuarios';
$prefixo = '../';
require __DIR__ . '/../includes/header.php';
?>

<div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
  <div>
    <p class="text-sm font-semibold text-primary uppercase tracking-wider">Administração</p>
    <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-base-content">Usuários</h1>
    <p class="mt-3 text-base-content/70 max-w-2xl">Lista de usuários cadastrados no sistema.</p>
  </div>
  <?php if ($ehAdmin): ?>
    <div>
      <a href="usuario-form.php" class="btn btn-primary btn-sm font-semibold">Novo usuário</a>
    </div>
  <?php endif; ?>
</div>

<section class="mt-8 card bg-base-100 border border-base-300/60 shadow-sm" aria-labelledby="titulo-tabela-usuarios">
  <div class="card-body p-0 sm:p-2 overflow-x-auto">
    <table class="table table-zebra w-full" id="titulo-tabela-usuarios">
      <thead>
        <tr>
          <th>Nome</th>
          <th>Prontuário</th>
          <th>E-mail</th>
          <th>Perfil</th>
          <th>Status</th>
          <th class="text-right">Ações</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($usuarios === []): ?>
          <tr><td colspan="6" class="text-center text-base-content/65 py-8">Nenhum usuário cadastrado.</td></tr>
        <?php else: ?>
          <?php foreach ($usuarios as $usuario): ?>
            <?php
              $id        = (int) $usuario->id;
              $nome      = (string) $usuario->nome;
              $ehAdminLinha = $usuario->ehAdmin();
              $ativo     = $usuario->estaAtivo();
            ?>
            <tr class="hover">
              <td>
                <a href="usuario-detalhe.php?id=<?= $id ?>" class="font-semibold link link-hover text-base-content">
                  <?= e($nome) ?>
                </a>
              </td>
              <td><?= e($usuario->prontuario ?? '—') ?></td>
              <td class="max-w-[220px] truncate"><?= e($usuario->email) ?></td>
              <td>
                <span class="badge badge-<?= $ehAdminLinha ? 'primary' : 'neutral' ?> badge-soft badge-sm font-semibold">
                  <?= $ehAdminLinha ? 'Admin' : 'Comum' ?>
                </span>
              </td>
              <td>
                <span class="badge badge-<?= $ativo ? 'success' : 'error' ?> badge-soft badge-sm font-semibold">
                  <?= $ativo ? 'Ativo' : 'Inativo' ?>
                </span>
              </td>
              <td>
                <div class="flex justify-end gap-1">
                  <?php if ($ehAdmin): ?>
                    <a href="usuario-form.php?id=<?= $id ?>" class="btn btn-ghost btn-sm btn-square" aria-label="Editar usuário <?= e($nome) ?>" title="Editar">
                      <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>
                    </a>
                    <form action="usuario-excluir.php" method="post" class="inline" data-confirmar="Excluir o usuário &quot;<?= e($nome) ?>&quot;? Esta ação é uma exclusão lógica.">
                      <input type="hidden" name="csrf_token" value="<?= e($tokenCsrf) ?>">
                      <input type="hidden" name="id" value="<?= $id ?>">
                      <button type="submit" class="btn btn-ghost btn-sm btn-square text-error" aria-label="Excluir usuário <?= e($nome) ?>" title="Excluir">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/><line x1="10" x2="10" y1="11" y2="17"/><line x1="14" x2="14" y1="11" y2="17"/></svg>
                      </button>
                    </form>
                  <?php else: ?>
                    <span class="text-base-content/35 text-sm px-2">—</span>
                  <?php endif; ?>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</section>

<?php require __DIR__ . '/../includes/footer.php';
