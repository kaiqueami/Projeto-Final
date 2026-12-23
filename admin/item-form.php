<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/conexao.php';
require_once __DIR__ . '/../includes/funcoes.php';

$configFindIt = require __DIR__ . '/../includes/config.php';
$authService  = new AuthService(new UsuarioRepositorio(Conexao::instancia((array) $configFindIt['db'])));
$itemRepo     = new ItemRepositorio(Conexao::instancia((array) $configFindIt['db']));
$categoriaRepo = new CategoriaRepositorio(Conexao::instancia((array) $configFindIt['db']));

exigirAdmin();

$idInformado = (string) ($_GET['id'] ?? '0');
$id = filter_var($idInformado, FILTER_VALIDATE_INT);
$id = ($id === false || (int) $id < 0) ? 0 : (int) $id;
$editando = $id > 0;

$item = null;
$categorias = [];
try {
    $categorias = $categoriaRepo->listarAtivas();

    if ($editando) {
        $item = $itemRepo->buscarPorIdAdmin($id);
        if ($item === null) {
            definirFlash('erro', 'Item não encontrado.');
            redirecionar('admin/itens.php');
        }
    }
} catch (\PDOException $e) {
    error_log('FindIt: falha ao carregar formulário de item.');
    erroAmigavel('Não foi possível carregar o formulário agora. Tente novamente em instantes.');
}

$valorNome      = (string) ($item->nome ?? '');
$valorCategoria = (int) ($item->categoriaId ?? 0);
$valorDescricao = (string) ($item->descricao ?? '');
$valorLocal     = (string) ($item->localEncontrado ?? '');
$valorData      = (string) ($item->dataEncontrado ?? '');
$fotoAtual      = $item !== null ? (string) $item->foto : '';

$tokenCsrf = gerarCsrf();
$tituloPagina = ($editando ? 'Editar item' : 'Novo item') . ' - FindIt';
$descricaoPagina = 'Formulário para cadastrar ou editar objetos achados.';
$paginaAtiva = 'admin-itens';
$prefixo = '../';
require __DIR__ . '/../includes/header.php';
?>

<div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
  <div>
    <p class="text-sm font-semibold text-primary uppercase tracking-wider">Administração</p>
    <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-base-content"><?= $editando ? 'Editar item' : 'Novo item' ?></h1>
    <p class="mt-3 text-base-content/70">Preencha os dados do objeto encontrado. A foto é obrigatória no cadastro.</p>
  </div>
  <a href="itens.php" class="btn btn-ghost btn-sm font-semibold">Voltar à lista</a>
</div>

<section class="mt-8 max-w-3xl">
  <form action="item-salvar.php" method="post" enctype="multipart/form-data" class="card bg-base-100 border border-base-300/60 shadow-sm" novalidate data-form="item">
    <input type="hidden" name="csrf_token" value="<?= e($tokenCsrf) ?>">
    <input type="hidden" name="id" value="<?= $editando ? $id : 0 ?>">

    <div class="card-body p-6 sm:p-8 space-y-5">
      <div class="grid gap-5 sm:grid-cols-2">
        <div class="sm:col-span-2">
          <label class="label-text font-medium mb-1.5 block" for="nome">Nome do item <span class="text-error">*</span></label>
          <input id="nome" name="nome" type="text" class="input input-bordered w-full" maxlength="120" required value="<?= e($valorNome) ?>" placeholder="Ex.: Mochila preta com caderno">
        </div>

        <div>
          <label class="label-text font-medium mb-1.5 block" for="categoria_id">Categoria <span class="text-error">*</span></label>
          <select id="categoria_id" name="categoria_id" class="select select-bordered w-full" required>
            <option value="">Selecione</option>
            <?php foreach ($categorias as $categoria): ?>
              <option value="<?= (int) $categoria->id ?>" <?= $valorCategoria === (int) $categoria->id ? 'selected' : '' ?>><?= e($categoria->nome) ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div>
          <label class="label-text font-medium mb-1.5 block" for="data_encontrado">Data em que foi encontrado <span class="text-error">*</span></label>
          <input id="data_encontrado" name="data_encontrado" type="date" class="input input-bordered w-full" required value="<?= e($valorData) ?>">
        </div>

        <div class="sm:col-span-2">
          <label class="label-text font-medium mb-1.5 block" for="local_encontrado">Local onde foi encontrado <span class="text-error">*</span></label>
          <input id="local_encontrado" name="local_encontrado" type="text" class="input input-bordered w-full" maxlength="120" required value="<?= e($valorLocal) ?>" placeholder="Ex.: Biblioteca, 2º andar">
        </div>

        <div class="sm:col-span-2">
          <label class="label-text font-medium mb-1.5 block" for="descricao">Descrição completa <span class="text-error">*</span></label>
          <textarea id="descricao" name="descricao" class="textarea textarea-bordered w-full min-h-[140px]" required placeholder="Descreva o item, cor, marcas e detalhes úteis para identificação"><?= e($valorDescricao) ?></textarea>
        </div>

        <div class="sm:col-span-2">
          <label class="label-text font-medium mb-1.5 block" for="foto">Foto <?= $editando ? '(deixe em branco para manter a atual)' : '<span class="text-error">*</span>' ?></label>
          <input id="foto" name="foto" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" class="file-input file-input-bordered w-full" <?= $editando ? '' : 'required' ?> data-preview="foto-preview">
          <p class="mt-2 text-sm text-base-content/60">JPG, PNG ou WEBP de até 2 MB.</p>

          <?php if ($fotoAtual !== ''): ?>
            <div class="mt-3 flex items-center gap-3">
              <img id="foto-preview" src="<?= e('../' . caminhoFoto($fotoAtual)) ?>" alt="Foto atual do item" class="h-20 w-20 rounded-lg object-cover border border-base-300">
              <span class="text-sm text-base-content/65">Foto atual</span>
            </div>
          <?php else: ?>
            <img id="foto-preview" src="" alt="Prévia da nova foto" class="mt-3 h-20 w-20 rounded-lg object-cover border border-base-300 hidden">
          <?php endif; ?>
        </div>
      </div>

      <div class="flex flex-col sm:flex-row gap-3 sm:justify-end">
        <a href="itens.php" class="btn btn-ghost font-semibold">Cancelar</a>
        <button type="submit" class="btn btn-primary font-semibold"><?= $editando ? 'Salvar alterações' : 'Cadastrar item' ?></button>
      </div>
    </div>
  </form>
</section>

<?php require __DIR__ . '/../includes/footer.php';
