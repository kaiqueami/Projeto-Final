<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/conexao.php';

exigirAdmin();

try {
    $itens = conexaoFindIt()->query(
        'SELECT i.id, i.nome, i.status, i.local_encontrado, i.data_encontrado,
                i.criado_em, c.nome AS categoria_nome, i.foto
         FROM itens i
         INNER JOIN categorias c ON c.id = i.categoria_id
         WHERE i.excluido_em IS NULL
         ORDER BY i.criado_em DESC, i.id DESC'
    )->fetchAll();
} catch (PDOException $e) {
    error_log('FindIt: falha ao listar itens no admin.');
    erroAmigavel('Não foi possível carregar a administração agora. Tente novamente em instantes.');
}

$tokenCsrf = gerarCsrf();
$tituloPagina = 'Administrar itens - FindIt';
$descricaoPagina = 'Administração dos objetos achados.';
$paginaAtiva = 'admin';
$prefixo = '../';
require __DIR__ . '/../includes/header.php';
?>

<div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
  <div>
    <p class="text-sm font-semibold text-primary uppercase tracking-wider">Secretaria</p>
    <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-base-content">Administrar itens</h1>
    <p class="mt-3 text-base-content/70 max-w-2xl">Cadastre, edite, altere o status e remova itens do mural.</p>
  </div>
  <div class="flex flex-wrap gap-2">
    <a href="usuarios.php" class="btn btn-outline btn-sm font-semibold">Usuários</a>
    <a href="item-form.php" class="btn btn-primary btn-sm font-semibold">Novo item</a>
  </div>
</div>

<section class="mt-8 card bg-base-100 border border-base-300/60 shadow-sm" aria-labelledby="titulo-tabela-itens">
  <div class="card-body p-0 sm:p-2 overflow-x-auto">
    <table class="table table-zebra w-full" id="titulo-tabela-itens" data-admin-itens>
      <thead>
        <tr>
          <th>Item</th>
          <th>Categoria</th>
          <th>Local</th>
          <th>Data encontrada</th>
          <th>Status</th>
          <th class="text-right">Ações</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($itens === []): ?>
          <tr><td colspan="6" class="text-center text-base-content/65 py-8">Nenhum item ativo cadastrado.</td></tr>
        <?php else: ?>
          <?php foreach ($itens as $item): ?>
            <?php
              $itemId = (int) $item['id'];
              $itemStatus = (string) $item['status'];
              $proximoStatus = $itemStatus === 'devolvido' ? 'disponivel' : 'devolvido';
              $rotuloProximo = $proximoStatus === 'devolvido' ? 'Marcar devolvido' : 'Marcar disponível';
            ?>
            <tr>
              <td>
                <div class="flex items-center gap-3">
                  <div class="h-12 w-12 shrink-0 rounded-lg bg-base-200/70 overflow-hidden">
                    <img src="<?= e('../' . caminhoFoto((string) $item['foto'])) ?>" alt="" class="h-full w-full object-cover" loading="lazy">
                  </div>
                  <div>
                    <p class="font-semibold"><?= e((string) $item['nome']) ?></p>
                    <p class="text-xs text-base-content/55">#<?= $itemId ?></p>
                  </div>
                </div>
              </td>
              <td><?= e((string) $item['categoria_nome']) ?></td>
              <td class="max-w-[180px] truncate"><?= e((string) $item['local_encontrado']) ?></td>
              <td><?= e(formatarData((string) $item['data_encontrado'])) ?></td>
              <td>
                <span class="badge badge-<?= $itemStatus === 'devolvido' ? 'warning' : 'success' ?> badge-soft badge-sm font-semibold"><?= e(rotuloStatus($itemStatus)) ?></span>
              </td>
              <td>
                <div class="flex flex-wrap justify-end gap-2">
                  <a href="item-form.php?id=<?= $itemId ?>" class="btn btn-ghost btn-xs">Editar</a>

                  <form action="item-status.php" method="post" class="inline">
                    <input type="hidden" name="csrf_token" value="<?= e($tokenCsrf) ?>">
                    <input type="hidden" name="id" value="<?= $itemId ?>">
                    <input type="hidden" name="status" value="<?= e($proximoStatus) ?>">
                    <button type="submit" class="btn btn-ghost btn-xs" data-acao="<?= $proximoStatus === 'devolvido' ? 'devolver' : 'disponibilizar' ?>" data-nome="<?= e((string) $item['nome']) ?>"><?= e($rotuloProximo) ?></button>
                  </form>

                  <form action="item-excluir.php" method="post" class="inline" data-form="excluir-item">
                    <input type="hidden" name="csrf_token" value="<?= e($tokenCsrf) ?>">
                    <input type="hidden" name="id" value="<?= $itemId ?>">
                    <button type="submit" class="btn btn-error btn-outline btn-xs" data-acao="excluir" data-nome="<?= e((string) $item['nome']) ?>">Remover</button>
                  </form>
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
