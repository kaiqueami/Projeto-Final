<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/conexao.php';

exigirLogin();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if ($id === false || $id === null || (int) $id < 1) {
    definirFlash('erro', 'Categoria não encontrada.');
    redirecionar(usuarioAtual()['perfil'] === 'admin' ? 'admin/categorias.php' : 'index.php');
}

try {
    $stmt = conexaoFindIt()->prepare(
        'SELECT c.id, c.nome, c.slug, c.criado_em, c.excluido_em,
                COUNT(i.id) AS total_itens
         FROM categorias c
         LEFT JOIN itens i ON i.categoria_id = c.id AND i.excluido_em IS NULL
         WHERE c.id = :id
         GROUP BY c.id, c.nome, c.slug, c.criado_em, c.excluido_em
         LIMIT 1'
    );
    $stmt->execute([':id' => (int) $id]);
    $categoria = $stmt->fetch();
} catch (PDOException $e) {
    error_log('FindIt: falha ao carregar detalhe da categoria.');
    erroAmigavel('Não foi possível carregar a categoria agora. Tente novamente em instantes.');
}

if ($categoria === false || $categoria['excluido_em'] !== null) {
    definirFlash('erro', 'Categoria não encontrada.');
    redirecionar('admin/categorias.php');
}

$usuario = usuarioAtual();
$ehAdmin = $usuario !== null && $usuario['perfil'] === 'admin';
$tokenCsrf = gerarCsrf();
$tituloPagina = 'Detalhe da categoria - FindIt';
$descricaoPagina = 'Detalhes da categoria.';
$paginaAtiva = 'admin-categorias';
$prefixo = '../';
require __DIR__ . '/../includes/header.php';
?>

<div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
  <div>
    <p class="text-sm font-semibold text-primary uppercase tracking-wider">Categoria</p>
    <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-base-content"><?= e((string) $categoria['nome']) ?></h1>
    <p class="mt-3 text-base-content/70">Detalhes do cadastro da categoria.</p>
  </div>
  <div class="flex flex-wrap gap-2">
    <a href="categorias.php" class="btn btn-ghost btn-sm font-semibold">Voltar</a>
    <?php if ($ehAdmin): ?>
      <a href="categoria-form.php?id=<?= (int) $categoria['id'] ?>" class="btn btn-outline btn-sm font-semibold">Editar</a>
      <form action="categoria-excluir.php" method="post" class="inline" data-confirmar="Excluir a categoria &quot;<?= e((string) $categoria['nome']) ?>&quot;? Ela será removida logicamente.">
        <input type="hidden" name="csrf_token" value="<?= e($tokenCsrf) ?>">
        <input type="hidden" name="id" value="<?= (int) $categoria['id'] ?>">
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
        <dd class="mt-1 text-base-content">#<?= (int) $categoria['id'] ?></dd>
      </div>
      <div>
        <dt class="text-sm font-semibold text-base-content/60">Nome</dt>
        <dd class="mt-1 text-base-content"><?= e((string) $categoria['nome']) ?></dd>
      </div>
      <div>
        <dt class="text-sm font-semibold text-base-content/60">Slug</dt>
        <dd class="mt-1 text-base-content"><?= e((string) $categoria['slug']) ?></dd>
      </div>
      <div>
        <dt class="text-sm font-semibold text-base-content/60">Itens vinculados</dt>
        <dd class="mt-1 text-base-content"><?= (int) $categoria['total_itens'] ?></dd>
      </div>
      <div class="sm:col-span-2">
        <dt class="text-sm font-semibold text-base-content/60">Criada em</dt>
        <dd class="mt-1 text-base-content"><?= e(formatarDataHora(isset($categoria['criado_em']) ? (string) $categoria['criado_em'] : null)) ?></dd>
      </div>
    </dl>
  </div>
</section>

<?php require __DIR__ . '/../includes/footer.php';
