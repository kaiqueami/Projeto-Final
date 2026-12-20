<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/conexao.php';

exigirLogin();

$usuarioLogado = usuarioAtual();
$ehAdmin = $usuarioLogado !== null && $usuarioLogado['perfil'] === 'admin';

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
    erroAmigavel('Não foi possível carregar os itens agora. Tente novamente em instantes.');
}

$tokenCsrf = gerarCsrf();
$tituloPagina = 'Itens - FindIt';
$descricaoPagina = 'Cadastro de itens encontrados.';
$paginaAtiva = 'admin-itens';
$prefixo = '../';
require __DIR__ . '/../includes/header.php';
?>

<div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
  <div>
    <p class="text-sm font-semibold text-primary uppercase tracking-wider">Administração</p>
    <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-base-content">Itens</h1>
    <p class="mt-3 text-base-content/70 max-w-2xl">Lista de itens cadastrados no mural.</p>
  </div>
  <?php if ($ehAdmin): ?>
    <div>
      <a href="item-form.php" class="btn btn-primary btn-sm font-semibold">Novo item</a>
    </div>
  <?php endif; ?>
</div>

<section class="mt-8 card bg-base-100 border border-base-300/60 shadow-sm" aria-labelledby="titulo-tabela-itens">
  <div class="card-body p-0 sm:p-2 overflow-x-auto">
    <table class="table table-zebra w-full" id="titulo-tabela-itens">
      <thead>
        <tr>
          <th>Item</th>
          <th>Categoria</th>
          <th>Local</th>
          <th>Data</th>
          <th>Status</th>
          <th class="text-right">Ações</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($itens === []): ?>
          <tr><td colspan="6" class="text-center text-base-content/65 py-8">Nenhum item cadastrado.</td></tr>
        <?php else: ?>
          <?php foreach ($itens as $item): ?>
            <?php
              $itemId = (int) $item['id'];
              $nome = (string) $item['nome'];
              $itemStatus = (string) $item['status'];
            ?>
            <tr class="hover">
              <td>
                <a href="item-detalhe.php?id=<?= $itemId ?>" class="flex items-center gap-3 group">
                  <div class="h-12 w-12 shrink-0 rounded-lg bg-base-200/70 overflow-hidden">
                    <img src="<?= e('../' . caminhoFoto((string) $item['foto'])) ?>" alt="" class="h-full w-full object-cover" loading="lazy">
                  </div>
                  <div>
                    <p class="font-semibold link link-hover text-base-content group-hover:text-primary"><?= e($nome) ?></p>
                    <p class="text-xs text-base-content/55">#<?= $itemId ?></p>
                  </div>
                </a>
              </td>
              <td><?= e((string) $item['categoria_nome']) ?></td>
              <td class="max-w-[180px] truncate"><?= e((string) $item['local_encontrado']) ?></td>
              <td><?= e(formatarData((string) $item['data_encontrado'])) ?></td>
              <td>
                <span class="badge badge-<?= $itemStatus === 'devolvido' ? 'warning' : 'success' ?> badge-soft badge-sm font-semibold"><?= e(rotuloStatus($itemStatus)) ?></span>
              </td>
              <td>
                <div class="flex justify-end gap-1">
                  <?php if ($ehAdmin): ?>
                    <a href="item-form.php?id=<?= $itemId ?>" class="btn btn-ghost btn-sm btn-square" aria-label="Editar item <?= e($nome) ?>" title="Editar">
                      <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>
                    </a>
                    <form action="item-excluir.php" method="post" class="inline" data-confirmar="Excluir o item &quot;<?= e($nome) ?>&quot;? Esta ação é uma exclusão lógica.">
                      <input type="hidden" name="csrf_token" value="<?= e($tokenCsrf) ?>">
                      <input type="hidden" name="id" value="<?= $itemId ?>">
                      <button type="submit" class="btn btn-ghost btn-sm btn-square text-error" aria-label="Excluir item <?= e($nome) ?>" title="Excluir">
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
