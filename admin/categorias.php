<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/conexao.php';

exigirLogin();

$usuarioLogado = usuarioAtual();
$ehAdmin = $usuarioLogado !== null && $usuarioLogado['perfil'] === 'admin';

try {
    $categorias = conexaoFindIt()->query(
        'SELECT c.id, c.nome, c.slug, c.criado_em,
                COUNT(i.id) AS total_itens
         FROM categorias c
         LEFT JOIN itens i ON i.categoria_id = c.id AND i.excluido_em IS NULL
         WHERE c.excluido_em IS NULL
         GROUP BY c.id, c.nome, c.slug, c.criado_em
         ORDER BY c.nome ASC'
    )->fetchAll();
} catch (PDOException $e) {
    error_log('FindIt: falha ao listar categorias.');
    erroAmigavel('Não foi possível carregar as categorias agora. Tente novamente em instantes.');
}

$tokenCsrf = gerarCsrf();
$tituloPagina = 'Categorias - FindIt';
$descricaoPagina = 'Cadastro de categorias.';
$paginaAtiva = 'admin-categorias';
$prefixo = '../';
require __DIR__ . '/../includes/header.php';
?>

<div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
  <div>
    <p class="text-sm font-semibold text-primary uppercase tracking-wider">Administração</p>
    <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-base-content">Categorias</h1>
    <p class="mt-3 text-base-content/70 max-w-2xl">Lista de categorias usadas no cadastro dos itens.</p>
  </div>
  <?php if ($ehAdmin): ?>
    <div>
      <a href="categoria-form.php" class="btn btn-primary btn-sm font-semibold">Nova categoria</a>
    </div>
  <?php endif; ?>
</div>

<section class="mt-8 card bg-base-100 border border-base-300/60 shadow-sm" aria-labelledby="titulo-tabela-categorias">
  <div class="card-body p-0 sm:p-2 overflow-x-auto">
    <table class="table table-zebra w-full" id="titulo-tabela-categorias">
      <thead>
        <tr>
          <th>Nome</th>
          <th>Slug</th>
          <th>Itens</th>
          <th>Criada em</th>
          <th class="text-right">Ações</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($categorias === []): ?>
          <tr><td colspan="5" class="text-center text-base-content/65 py-8">Nenhuma categoria cadastrada.</td></tr>
        <?php else: ?>
          <?php foreach ($categorias as $categoria): ?>
            <?php $categoriaId = (int) $categoria['id']; $nomeCategoria = (string) $categoria['nome']; ?>
            <tr class="hover">
              <td>
                <a href="categoria-detalhe.php?id=<?= $categoriaId ?>" class="font-semibold link link-hover text-base-content">
                  <?= e($nomeCategoria) ?>
                </a>
              </td>
              <td class="text-base-content/70"><?= e((string) $categoria['slug']) ?></td>
              <td><?= (int) $categoria['total_itens'] ?></td>
              <td><?= e(formatarDataHora(isset($categoria['criado_em']) ? (string) $categoria['criado_em'] : null)) ?></td>
              <td>
                <div class="flex justify-end gap-1">
                  <?php if ($ehAdmin): ?>
                    <a href="categoria-form.php?id=<?= $categoriaId ?>" class="btn btn-ghost btn-sm btn-square" aria-label="Editar categoria <?= e($nomeCategoria) ?>" title="Editar">
                      <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>
                    </a>
                    <form action="categoria-excluir.php" method="post" class="inline" data-confirmar="Excluir a categoria &quot;<?= e($nomeCategoria) ?>&quot;? Esta ação é uma exclusão lógica.">
                      <input type="hidden" name="csrf_token" value="<?= e($tokenCsrf) ?>">
                      <input type="hidden" name="id" value="<?= $categoriaId ?>">
                      <button type="submit" class="btn btn-ghost btn-sm btn-square text-error" aria-label="Excluir categoria <?= e($nomeCategoria) ?>" title="Excluir">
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
