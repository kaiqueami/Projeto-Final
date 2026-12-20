<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/conexao.php';

exigirLogin();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if ($id === false || $id === null || (int) $id < 1) {
    definirFlash('erro', 'Item não encontrado.');
    redirecionar('admin/itens.php');
}

try {
    $stmt = conexaoFindIt()->prepare(
        'SELECT i.id, i.nome, i.descricao, i.local_encontrado, i.data_encontrado, i.status, i.foto, i.criado_em, i.atualizado_em,
                c.nome AS categoria_nome
         FROM itens i
         INNER JOIN categorias c ON c.id = i.categoria_id
         WHERE i.id = :id AND i.excluido_em IS NULL
         LIMIT 1'
    );
    $stmt->execute([':id' => (int) $id]);
    $item = $stmt->fetch();
} catch (PDOException $e) {
    error_log('FindIt: falha ao carregar detalhe do item (admin).');
    erroAmigavel('Não foi possível carregar o item agora. Tente novamente em instantes.');
}

if ($item === false) {
    definirFlash('erro', 'Item não encontrado.');
    redirecionar('admin/itens.php');
}

$usuarioLogado = usuarioAtual();
$ehAdmin = $usuarioLogado !== null && $usuarioLogado['perfil'] === 'admin';
$tokenCsrf = gerarCsrf();
$tituloPagina = 'Detalhe do item - FindIt';
$descricaoPagina = 'Detalhes do item.';
$paginaAtiva = 'admin-itens';
$prefixo = '../';
require __DIR__ . '/../includes/header.php';
?>

<div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
  <div>
    <p class="text-sm font-semibold text-primary uppercase tracking-wider">Item</p>
    <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-base-content"><?= e((string) $item['nome']) ?></h1>
    <p class="mt-3 text-base-content/70">Detalhes do cadastro do item.</p>
  </div>
  <div class="flex flex-wrap gap-2">
    <a href="itens.php" class="btn btn-ghost btn-sm font-semibold">Voltar</a>
    <?php if ($ehAdmin): ?>
      <a href="item-form.php?id=<?= (int) $item['id'] ?>" class="btn btn-outline btn-sm font-semibold">Editar</a>
      <form action="item-excluir.php" method="post" class="inline" data-confirmar="Excluir o item &quot;<?= e((string) $item['nome']) ?>&quot;? Esta ação é uma exclusão lógica.">
        <input type="hidden" name="csrf_token" value="<?= e($tokenCsrf) ?>">
        <input type="hidden" name="id" value="<?= (int) $item['id'] ?>">
        <button type="submit" class="btn btn-error btn-outline btn-sm font-semibold">Excluir</button>
      </form>
    <?php endif; ?>
  </div>
</div>

<section class="mt-8 card bg-base-100 border border-base-300/60 shadow-sm max-w-4xl overflow-hidden">
  <div class="grid md:grid-cols-2">
    <div class="bg-base-200/60 min-h-[260px]">
      <img src="<?= e('../' . caminhoFoto((string) $item['foto'])) ?>" alt="Foto do item <?= e((string) $item['nome']) ?>" class="w-full h-full object-cover min-h-[260px]">
    </div>
    <div class="card-body p-6 sm:p-8">
      <div class="flex flex-wrap gap-2 mb-2">
        <span class="badge badge-outline"><?= e((string) $item['categoria_nome']) ?></span>
        <span class="badge badge-<?= ((string) $item['status'] === 'devolvido') ? 'warning' : 'success' ?> badge-soft font-semibold"><?= e(rotuloStatus((string) $item['status'])) ?></span>
      </div>
      <dl class="grid gap-4">
        <div><dt class="text-sm font-semibold text-base-content/60">ID</dt><dd class="mt-1">#<?= (int) $item['id'] ?></dd></div>
        <div><dt class="text-sm font-semibold text-base-content/60">Nome</dt><dd class="mt-1"><?= e((string) $item['nome']) ?></dd></div>
        <div><dt class="text-sm font-semibold text-base-content/60">Local encontrado</dt><dd class="mt-1"><?= e((string) $item['local_encontrado']) ?></dd></div>
        <div><dt class="text-sm font-semibold text-base-content/60">Data encontrado</dt><dd class="mt-1"><?= e(formatarData((string) $item['data_encontrado'])) ?></dd></div>
        <div><dt class="text-sm font-semibold text-base-content/60">Descrição</dt><dd class="mt-1 whitespace-pre-line"><?= e((string) $item['descricao']) ?></dd></div>
        <div><dt class="text-sm font-semibold text-base-content/60">Criado em</dt><dd class="mt-1"><?= e(formatarDataHora(isset($item['criado_em']) ? (string) $item['criado_em'] : null)) ?></dd></div>
        <div><dt class="text-sm font-semibold text-base-content/60">Atualizado em</dt><dd class="mt-1"><?= e(formatarDataHora(isset($item['atualizado_em']) ? (string) $item['atualizado_em'] : null)) ?></dd></div>
      </dl>
    </div>
  </div>
</section>

<?php require __DIR__ . '/../includes/footer.php';
