<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/conexao.php';
require_once __DIR__ . '/includes/funcoes.php';

$configFindIt = require __DIR__ . '/includes/config.php';
$authService  = new AuthService(new UsuarioRepositorio(Conexao::instancia((array) $configFindIt['db'])));
$itemRepo     = new ItemRepositorio(Conexao::instancia((array) $configFindIt['db']));

exigirLogin();

$idInformado = (string) ($_GET['id'] ?? '');
$idValido = filter_var($idInformado, FILTER_VALIDATE_INT);
$item = null;

if ($idValido !== false && (int) $idValido > 0) {
    try {
        $item = $itemRepo->buscarPorId((int) $idValido);
    } catch (\PDOException $e) {
        error_log('FindIt: falha ao buscar detalhe do item.');
        erroAmigavel('Não foi possível carregar este item agora. Tente novamente em instantes.');
    }
}

$paginaVolta = filter_input(INPUT_GET, 'pagina', FILTER_VALIDATE_INT);
$paginaVolta = ($paginaVolta === false || $paginaVolta === null || $paginaVolta < 1) ? 1 : (int) $paginaVolta;
$slugVolta = trim((string) ($_GET['categoria'] ?? ''));
$slugVolta = preg_match('/^[a-z0-9-]{1,50}$/', $slugVolta) === 1 ? $slugVolta : '';
$voltar = 'index.php';
if ($slugVolta !== '' || $paginaVolta !== 1) {
    $parametrosVolta = [];
    if ($slugVolta !== '') {
        $parametrosVolta['categoria'] = $slugVolta;
    }
    if ($paginaVolta !== 1) {
        $parametrosVolta['pagina'] = $paginaVolta;
    }
    $voltar .= '?' . http_build_query($parametrosVolta);
}

$tituloPagina = $item === null ? 'Item não encontrado - FindIt' : e((string) $item->nome) . ' - FindIt';
$descricaoPagina = 'Detalhes de um objeto achado no campus.';
$paginaAtiva = 'mural';
require __DIR__ . '/includes/header.php';
?>

<?php if ($item === null): ?>
  <?php http_response_code(404); ?>
  <div class="card bg-base-100 border border-base-300/60 shadow-sm max-w-2xl mx-auto">
    <div class="card-body items-center text-center py-12">
      <h1 class="card-title text-2xl">Item não encontrado</h1>
      <p class="text-base-content/70">O item solicitado não existe ou foi removido do mural.</p>
      <div class="card-actions mt-4">
        <a href="<?= e($voltar) ?>" class="btn btn-primary font-semibold">Voltar ao mural</a>
      </div>
    </div>
  </div>
<?php else: ?>
  <?php $status = (string) $item->status; ?>
  <nav aria-label="Breadcrumb" class="mb-6">
    <ol class="flex flex-wrap items-center gap-2 text-sm text-base-content/65">
      <li><a href="<?= e($voltar) ?>" class="link link-hover hover:text-primary">Mural</a></li>
      <li aria-hidden="true">/</li>
      <li class="text-base-content font-medium" aria-current="page"><?= e($item->nome) ?></li>
    </ol>
  </nav>

  <div class="grid gap-8 lg:grid-cols-[1.1fr_0.9fr] items-start">
    <section aria-label="Foto do item" class="card bg-base-100 border border-base-300/60 shadow-sm overflow-hidden">
      <div class="aspect-[4/3] bg-base-200/60 flex items-center justify-center overflow-hidden">
        <img src="<?= e(caminhoFoto($item->foto)) ?>" alt="Foto de <?= e($item->nome) ?>" class="h-full w-full object-contain">
      </div>
      <div class="p-4 sm:p-5 border-t border-base-300/50 flex flex-wrap items-center justify-between gap-3">
        <p class="text-sm text-base-content/65">Registrado em <time datetime="<?= e((string) $item->criadoEm ?? '') ?>"><?= e(formatarData(substr((string) ($item->criadoEm ?? ''), 0, 10))) ?></time></p>
        <span class="badge badge-<?= $item->classeBadgeStatus() ?> badge-soft font-semibold"><?= e($item->rotuloStatus()) ?></span>
      </div>
    </section>

    <section aria-labelledby="titulo-item" class="space-y-6">
      <div class="card bg-base-100 border border-base-300/60 shadow-sm">
        <div class="card-body p-6 sm:p-7">
          <div class="flex flex-wrap items-center gap-2 mb-3">
            <span class="badge badge-soft badge-neutral font-medium"><?= e($item->categoriaNome) ?></span>
            <span class="badge badge-<?= $item->classeBadgeStatus() ?> badge-soft font-semibold"><?= e($item->rotuloStatus()) ?></span>
          </div>

          <h1 id="titulo-item" class="text-3xl sm:text-4xl font-extrabold tracking-tight text-base-content"><?= e($item->nome) ?></h1>
          <p class="mt-4 text-base-content/75 leading-relaxed whitespace-pre-line"><?= e($item->descricao) ?></p>

          <div class="divider my-2"></div>

          <dl class="grid gap-4 sm:grid-cols-2">
            <div class="rounded-2xl bg-base-200/60 p-4">
              <dt class="text-sm font-medium text-base-content/60">Categoria</dt>
              <dd class="mt-1 font-semibold text-base-content"><?= e($item->categoriaNome) ?></dd>
            </div>
            <div class="rounded-2xl bg-base-200/60 p-4">
              <dt class="text-sm font-medium text-base-content/60">Local onde foi achado</dt>
              <dd class="mt-1 font-semibold text-base-content"><?= e($item->localEncontrado) ?></dd>
            </div>
            <div class="rounded-2xl bg-base-200/60 p-4">
              <dt class="text-sm font-medium text-base-content/60">Data em que foi encontrado</dt>
              <dd class="mt-1 font-semibold text-base-content"><time datetime="<?= e($item->dataEncontrado) ?>"><?= e(formatarData($item->dataEncontrado)) ?></time></dd>
            </div>
            <div class="rounded-2xl bg-base-200/60 p-4">
              <dt class="text-sm font-medium text-base-content/60">Status</dt>
              <dd class="mt-1 font-semibold <?= $status === 'devolvido' ? 'text-warning' : 'text-success' ?>"><?= e($item->rotuloStatus()) ?></dd>
            </div>
          </dl>

          <div class="card-actions mt-6">
            <a href="<?= e($voltar) ?>" class="btn btn-primary font-semibold">Voltar ao mural</a>
          </div>
        </div>
      </div>

      <div id="como-retirar" class="card bg-base-100 border border-base-300/60 shadow-sm">
        <div class="card-body p-6 sm:p-7">
          <p class="badge badge-soft badge-primary font-semibold w-fit">Como retirar</p>
          <h2 class="mt-4 text-xl font-bold text-base-content">Retirada na secretaria</h2>
          <p class="mt-2 text-base-content/70 leading-relaxed">Procure a secretaria, apresente um documento e informe os dados deste item para conferência.</p>
          <p class="mt-4 rounded-xl bg-base-200/70 p-4 text-sm text-base-content/75" aria-label="Contato da secretaria"><?= e((string) ($configFindIt['contatoSecretaria'] ?? '')) ?></p>
        </div>
      </div>
    </section>
  </div>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php';
