<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/conexao.php';
require_once __DIR__ . '/../includes/funcoes.php';

$configFindIt   = require __DIR__ . '/../includes/config.php';
$authService    = new AuthService(new UsuarioRepositorio(Conexao::instancia((array) $configFindIt['db'])));
$categoriaRepo  = new CategoriaRepositorio(Conexao::instancia((array) $configFindIt['db']));

exigirAdmin();

$idInformado = (string) ($_GET['id'] ?? '0');
$id = filter_var($idInformado, FILTER_VALIDATE_INT);
$id = ($id === false || (int) $id < 0) ? 0 : (int) $id;
$editando = $id > 0;

$categoria = null;
if ($editando) {
    try {
        $categoria = $categoriaRepo->buscarPorId($id);
        if ($categoria === null) {
            definirFlash('erro', 'Categoria não encontrada.');
            redirecionar('admin/categorias.php');
        }
    } catch (\PDOException $e) {
        error_log('FindIt: falha ao carregar formulário de categoria.');
        erroAmigavel('Não foi possível carregar o formulário agora. Tente novamente em instantes.');
    }
}

$valorNome = (string) ($categoria->nome ?? '');
$valorSlug = (string) ($categoria->slug ?? '');

$tokenCsrf = gerarCsrf();
$tituloPagina = ($editando ? 'Editar categoria' : 'Nova categoria') . ' - FindIt';
$descricaoPagina = 'Formulário de cadastro/edição de categoria.';
$paginaAtiva = 'admin-categorias';
$prefixo = '../';
require __DIR__ . '/../includes/header.php';
?>

<div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
  <div>
    <p class="text-sm font-semibold text-primary uppercase tracking-wider">Administração</p>
    <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-base-content"><?= $editando ? 'Editar categoria' : 'Nova categoria' ?></h1>
    <p class="mt-3 text-base-content/70">Informe o nome da categoria. O slug é gerado automaticamente se ficar em branco.</p>
  </div>
  <a href="categorias.php" class="btn btn-ghost btn-sm font-semibold">Voltar à lista</a>
</div>

<section class="mt-8 max-w-2xl">
  <form action="categoria-salvar.php" method="post" class="card bg-base-100 border border-base-300/60 shadow-sm" novalidate data-form="categoria">
    <input type="hidden" name="csrf_token" value="<?= e($tokenCsrf) ?>">
    <input type="hidden" name="id" value="<?= $editando ? $id : 0 ?>">

    <div class="card-body p-6 sm:p-8 space-y-5">
      <div>
        <label class="label-text font-medium mb-1.5 block" for="nome">Nome <span class="text-error">*</span></label>
        <input id="nome" name="nome" type="text" class="input input-bordered w-full" maxlength="50" required value="<?= e($valorNome) ?>" placeholder="Ex.: Eletrônico">
      </div>

      <div>
        <label class="label-text font-medium mb-1.5 block" for="slug">Slug</label>
        <input id="slug" name="slug" type="text" class="input input-bordered w-full" maxlength="50" value="<?= e($valorSlug) ?>" placeholder="Ex.: eletronico">
        <p class="mt-2 text-sm text-base-content/60">Opcional. Se vazio, será gerado a partir do nome.</p>
      </div>

      <div class="flex flex-col sm:flex-row gap-3 sm:justify-end">
        <a href="categorias.php" class="btn btn-ghost font-semibold">Cancelar</a>
        <button type="submit" class="btn btn-primary font-semibold"><?= $editando ? 'Salvar alterações' : 'Cadastrar categoria' ?></button>
      </div>
    </div>
  </form>
</section>

<?php require __DIR__ . '/../includes/footer.php';
