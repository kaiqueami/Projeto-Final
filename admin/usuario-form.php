<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/conexao.php';
require_once __DIR__ . '/../includes/funcoes.php';

$configFindIt = require __DIR__ . '/../includes/config.php';
$authService  = new AuthService(new UsuarioRepositorio(Conexao::instancia((array) $configFindIt['db'])));
$usuarioRepo  = new UsuarioRepositorio(Conexao::instancia((array) $configFindIt['db']));

exigirAdmin();

$idInformado = (string) ($_GET['id'] ?? '0');
$id = filter_var($idInformado, FILTER_VALIDATE_INT);
$id = ($id === false || (int) $id < 0) ? 0 : (int) $id;
$editando = $id > 0;

$usuario = null;
if ($editando) {
    try {
        $usuario = $usuarioRepo->buscarPorId($id);
        if ($usuario === null) {
            definirFlash('erro', 'Usuário não encontrado.');
            redirecionar('admin/usuarios.php');
        }
    } catch (\PDOException $e) {
        error_log('FindIt: falha ao carregar formulário de usuário.');
        erroAmigavel('Não foi possível carregar o formulário agora. Tente novamente em instantes.');
    }
}

$valorNome     = (string) ($usuario->nome ?? '');
$valorProntuario = (string) ($usuario->prontuario ?? '');
$valorEmail    = (string) ($usuario->email ?? '');
$valorPerfil   = (string) ($usuario->perfil ?? 'comum');
$valorAtivo    = $usuario === null ? 1 : (int) ($usuario->ativo ? 1 : 0);

$tokenCsrf = gerarCsrf();
$tituloPagina = ($editando ? 'Editar usuário' : 'Novo usuário') . ' - FindIt';
$descricaoPagina = 'Formulário de cadastro/edição de usuário.';
$paginaAtiva = 'admin-usuarios';
$prefixo = '../';
require __DIR__ . '/../includes/header.php';
?>

<div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
  <div>
    <p class="text-sm font-semibold text-primary uppercase tracking-wider">Administração</p>
    <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-base-content"><?= $editando ? 'Editar usuário' : 'Novo usuário' ?></h1>
    <p class="mt-3 text-base-content/70">Preencha os dados do usuário. A senha <?= $editando ? 'só deve ser informada se quiser alterá-la' : 'é obrigatória no cadastro' ?>.</p>
  </div>
  <a href="usuarios.php" class="btn btn-ghost btn-sm font-semibold">Voltar à lista</a>
</div>

<section class="mt-8 max-w-3xl">
  <form action="usuario-salvar.php" method="post" class="card bg-base-100 border border-base-300/60 shadow-sm" novalidate data-form="usuario-admin">
    <input type="hidden" name="csrf_token" value="<?= e($tokenCsrf) ?>">
    <input type="hidden" name="id" value="<?= $editando ? $id : 0 ?>">

    <div class="card-body p-6 sm:p-8 space-y-5">
      <div class="grid gap-5 sm:grid-cols-2">
        <div class="sm:col-span-2">
          <label class="label-text font-medium mb-1.5 block" for="nome">Nome completo <span class="text-error">*</span></label>
          <input id="nome" name="nome" type="text" class="input input-bordered w-full" maxlength="100" required value="<?= e($valorNome) ?>" placeholder="Nome do usuário">
        </div>

        <div>
          <label class="label-text font-medium mb-1.5 block" for="prontuario">Prontuário</label>
          <input id="prontuario" name="prontuario" type="text" class="input input-bordered w-full" maxlength="9" value="<?= e($valorProntuario) ?>" placeholder="GU0000000">
          <p class="mt-2 text-sm text-base-content/60">Formato: GU + 7 números. Opcional.</p>
        </div>

        <div>
          <label class="label-text font-medium mb-1.5 block" for="email">E-mail institucional <span class="text-error">*</span></label>
          <input id="email" name="email" type="email" class="input input-bordered w-full" maxlength="150" required value="<?= e($valorEmail) ?>" placeholder="nome@ifsp.edu.br">
        </div>

        <div>
          <label class="label-text font-medium mb-1.5 block" for="perfil">Perfil <span class="text-error">*</span></label>
          <select id="perfil" name="perfil" class="select select-bordered w-full" required>
            <option value="comum" <?= $valorPerfil === 'comum' ? 'selected' : '' ?>>Comum</option>
            <option value="admin" <?= $valorPerfil === 'admin' ? 'selected' : '' ?>>Admin (secretaria)</option>
          </select>
        </div>

        <div>
          <label class="label-text font-medium mb-1.5 block" for="ativo">Status <span class="text-error">*</span></label>
          <select id="ativo" name="ativo" class="select select-bordered w-full" required>
            <option value="1" <?= $valorAtivo === 1 ? 'selected' : '' ?>>Ativo</option>
            <option value="0" <?= $valorAtivo === 0 ? 'selected' : '' ?>>Inativo</option>
          </select>
        </div>

        <div class="sm:col-span-2">
          <label class="label-text font-medium mb-1.5 block" for="senha">Senha <?= $editando ? '(deixe em branco para manter)' : '<span class="text-error">*</span>' ?></label>
          <input id="senha" name="senha" type="password" class="input input-bordered w-full" minlength="8" <?= $editando ? '' : 'required' ?> placeholder="<?= $editando ? 'Nova senha (opcional)' : 'Mínimo 8 caracteres' ?>">
        </div>

        <div class="sm:col-span-2">
          <label class="label-text font-medium mb-1.5 block" for="confirmar_senha">Confirmar senha <?= $editando ? '' : '<span class="text-error">*</span>' ?></label>
          <input id="confirmar_senha" name="confirmar_senha" type="password" class="input input-bordered w-full" minlength="8" <?= $editando ? '' : 'required' ?> placeholder="Repita a senha">
        </div>
      </div>

      <div class="flex flex-col sm:flex-row gap-3 sm:justify-end">
        <a href="usuarios.php" class="btn btn-ghost font-semibold">Cancelar</a>
        <button type="submit" class="btn btn-primary font-semibold"><?= $editando ? 'Salvar alterações' : 'Cadastrar usuário' ?></button>
      </div>
    </div>
  </form>
</section>

<?php require __DIR__ . '/../includes/footer.php';
