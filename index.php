<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/conexao.php';

exigirLogin();

$porPagina = 12;
$pagina = filter_input(INPUT_GET, 'pagina', FILTER_VALIDATE_INT);
$pagina = ($pagina === false || $pagina === null || $pagina < 1) ? 1 : (int) $pagina;

$slugInformado = trim((string) ($_GET['categoria'] ?? ''));
$slug = preg_match('/^[a-z0-9-]{1,50}$/', $slugInformado) === 1 ? $slugInformado : '';
$avisoFiltro = ($slugInformado !== '' && $slug === '') ? 'Filtro inválido; mostrando todas as categorias.' : '';

try {
    $categorias = conexaoFindIt()->query('SELECT nome, slug FROM categorias ORDER BY nome ASC')->fetchAll();

    if ($slug !== '') {
        $slugExiste = false;
        foreach ($categorias as $categoria) {
            if ((string) $categoria['slug'] === $slug) {
                $slugExiste = true;
                break;
            }
        }
        if (!$slugExiste) {
            $slug = '';
            $avisoFiltro = 'Categoria inexistente; mostrando todas as categorias.';
        }
    }

    $condicoes = ['i.excluido_em IS NULL'];
    $parametros = [];

    if ($slug !== '') {
        $condicoes[] = 'c.slug = :slug';
        $parametros[':slug'] = $slug;
    }

    $onde = implode(' AND ', $condicoes);

    $contar = conexaoFindIt()->prepare(
        'SELECT COUNT(*) AS total
         FROM itens i
         INNER JOIN categorias c ON c.id = i.categoria_id
         WHERE ' . $onde
    );
    $contar->execute($parametros);
    $totalItens = (int) $contar->fetchColumn();

    $totalPaginas = max(1, (int) ceil($totalItens / $porPagina));
    if ($pagina > $totalPaginas) {
        $pagina = $totalPaginas;
    }
    $offset = ($pagina - 1) * $porPagina;

    $listar = conexaoFindIt()->prepare(
        'SELECT i.id, i.nome, i.descricao, i.local_encontrado, i.data_encontrado,
                i.status, i.foto, i.criado_em, c.nome AS categoria_nome, c.slug AS categoria_slug
         FROM itens i
         INNER JOIN categorias c ON c.id = i.categoria_id
         WHERE ' . $onde . '
         ORDER BY i.criado_em DESC, i.id DESC
         LIMIT :limite OFFSET :offset'
    );

    foreach ($parametros as $chave => $valor) {
        $listar->bindValue($chave, $valor, PDO::PARAM_STR);
    }
    $listar->bindValue(':limite', $porPagina, PDO::PARAM_INT);
    $listar->bindValue(':offset', $offset, PDO::PARAM_INT);
    $listar->execute();
    $itens = $listar->fetchAll();
} catch (PDOException $e) {
    error_log('FindIt: falha ao listar itens do mural.');
    erroAmigavel('Não foi possível carregar o mural agora. Tente novamente em instantes.');
}

/** Monta URL interna preservando filtro e paginação. */
function urlMural(int $paginaDestino, string $slugDestino, int $padrao = 1): string
{
    $parametros = [];
    if ($slugDestino !== '') {
        $parametros['categoria'] = $slugDestino;
    }
    if ($paginaDestino !== $padrao) {
        $parametros['pagina'] = $paginaDestino;
    }

    return 'index.php' . ($parametros === [] ? '' : '?' . http_build_query($parametros));
}

$tituloPagina = 'Mural - FindIt';
$descricaoPagina = 'Mural de objetos achados do campus.';
$paginaAtiva = 'mural';
require __DIR__ . '/includes/header.php';
?>

<div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
  <div>
    <p class="text-sm font-semibold text-primary uppercase tracking-wider">Mural do campus</p>
    <h1 class="mt-2 text-3xl sm:text-4xl font-extrabold tracking-tight text-base-content">Objetos achados</h1>
    <p class="mt-3 text-base-content/70 max-w-2xl">Consulte os itens entregues à secretaria. Encontrou algo seu? Abra o item para ver como retirar.</p>
  </div>
  <div class="rounded-2xl bg-base-100 border border-base-300/60 px-4 py-3 text-sm">
    <span class="text-base-content/65">Total:</span> <strong class="text-base-content"><?= $totalItens ?></strong> <span class="text-base-content/65">item(ns)</span>
  </div>
</div>

<?php if ($avisoFiltro !== ''): ?>
  <div class="alert alert-soft alert-warning mt-6" role="status"><?= e($avisoFiltro) ?></div>
<?php endif; ?>

<section class="mt-8 card bg-base-100 border border-base-300/60 shadow-sm" aria-labelledby="titulo-filtros">
  <div class="card-body p-4 sm:p-6">
    <div class="flex items-center justify-between gap-3 mb-4">
      <div>
        <h2 id="titulo-filtros" class="text-lg font-bold text-base-content">Filtrar por categoria</h2>
        <p class="text-sm text-base-content/65">Escolha uma categoria para reduzir a lista.</p>
      </div>
      <?php if ($slug !== ''): ?>
        <a href="<?= e(urlMural(1, '')) ?>" class="link link-hover text-sm text-primary font-medium">Limpar filtro</a>
      <?php endif; ?>
    </div>

    <form action="index.php" method="get" class="flex flex-col sm:flex-row gap-3 sm:items-end" aria-label="Filtro por categoria">
      <div class="flex-1">
        <label class="label-text font-medium mb-1.5 block" for="categoria">Categoria</label>
        <select id="categoria" name="categoria" class="select select-bordered w-full">
          <option value="" <?= $slug === '' ? 'selected' : '' ?>>Todas as categorias</option>
          <?php foreach ($categorias as $categoria): ?>
            <option value="<?= e((string) $categoria['slug']) ?>" <?= $slug === (string) $categoria['slug'] ? 'selected' : '' ?>>
              <?= e((string) $categoria['nome']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <button type="submit" class="btn btn-primary font-semibold">Filtrar</button>
    </form>

    <div class="mt-4 flex flex-wrap gap-2" aria-label="Atalhos de categoria">
      <a href="<?= e(urlMural(1, '')) ?>" class="badge badge-<?= $slug === '' ? 'primary' : 'soft badge-neutral' ?> badge-lg font-medium px-4 py-3">Todas</a>
      <?php foreach ($categorias as $categoria): ?>
        <?php $categoriaSlug = (string) $categoria['slug']; ?>
        <a href="<?= e(urlMural(1, $categoriaSlug)) ?>" class="badge badge-<?= $slug === $categoriaSlug ? 'primary' : 'soft badge-neutral' ?> badge-lg font-medium px-4 py-3">
          <?= e((string) $categoria['nome']) ?>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="mt-8" aria-labelledby="titulo-lista-itens">
  <h2 id="titulo-lista-itens" class="text-xl font-bold text-base-content mb-5">Itens encontrados</h2>

  <?php if ($itens === []): ?>
    <div class="card bg-base-100 border border-base-300/60 shadow-sm">
      <div class="card-body items-center text-center py-12">
        <h3 class="card-title">Nenhum item encontrado</h3>
        <p class="text-base-content/70">Não há itens ativos nesta listagem. Tente outra categoria ou volte mais tarde.</p>
      </div>
    </div>
  <?php else: ?>
    <div class="grid gap-6 sm:grid-cols-2 xl:grid-cols-4">
      <?php foreach ($itens as $item): ?>
        <?php
          $itemId = (int) $item['id'];
          $itemStatus = (string) $item['status'];
          $itemSlug = (string) $item['categoria_slug'];
          $linkItem = 'item.php?id=' . $itemId
            . '&pagina=' . $pagina
            . ($slug !== '' ? '&categoria=' . rawurlencode($slug) : '');
        ?>
        <article class="card bg-base-100 border border-base-300/70 shadow-sm hover:shadow-md transition-shadow">
          <figure class="h-48 bg-base-200/60 flex items-center justify-center overflow-hidden">
            <img src="<?= e(caminhoFoto((string) $item['foto'])) ?>" alt="Foto de <?= e((string) $item['nome']) ?>" class="h-full w-full object-cover" loading="lazy">
          </figure>
          <div class="card-body gap-3">
            <div class="flex items-center justify-between gap-2">
              <span class="badge badge-soft badge-neutral badge-sm"><?= e((string) $item['categoria_nome']) ?></span>
              <span class="badge badge-<?= $itemStatus === 'devolvido' ? 'warning' : 'success' ?> badge-soft badge-sm font-semibold"><?= e(rotuloStatus($itemStatus)) ?></span>
            </div>
            <h3 class="card-title text-lg leading-snug"><?= e((string) $item['nome']) ?></h3>
            <dl class="space-y-1.5 text-sm text-base-content/70">
              <div class="flex gap-2"><dt class="font-medium text-base-content/80 min-w-[52px]">Local:</dt><dd class="min-w-0 truncate"><?= e((string) $item['local_encontrado']) ?></dd></div>
              <div class="flex gap-2"><dt class="font-medium text-base-content/80 min-w-[52px]">Data:</dt><dd><time datetime="<?= e((string) $item['data_encontrado']) ?>"><?= e(formatarData((string) $item['data_encontrado'])) ?></time></dd></div>
            </dl>
            <div class="card-actions mt-2">
              <a href="<?= e($linkItem) ?>" class="btn btn-primary btn-sm w-full font-semibold">Ver detalhes</a>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>

    <?php if ($totalPaginas > 1): ?>
      <nav class="mt-8 flex flex-wrap items-center justify-center gap-2" aria-label="Paginação do mural">
        <?php if ($pagina > 1): ?>
          <a href="<?= e(urlMural($pagina - 1, $slug)) ?>" class="btn btn-sm btn-outline">Anterior</a>
        <?php endif; ?>

        <?php for ($p = 1; $p <= $totalPaginas; $p++): ?>
          <a href="<?= e(urlMural($p, $slug)) ?>" class="btn btn-sm <?= $p === $pagina ? 'btn-primary' : 'btn-ghost' ?>" <?= $p === $pagina ? 'aria-current="page"' : '' ?>><?= $p ?></a>
        <?php endfor; ?>

        <?php if ($pagina < $totalPaginas): ?>
          <a href="<?= e(urlMural($pagina + 1, $slug)) ?>" class="btn btn-sm btn-outline">Próxima</a>
        <?php endif; ?>
      </nav>
    <?php endif; ?>
  <?php endif; ?>
</section>

<?php require __DIR__ . '/includes/footer.php';
