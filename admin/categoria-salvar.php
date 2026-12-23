<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/conexao.php';
require_once __DIR__ . '/../includes/funcoes.php';

$configFindIt   = require __DIR__ . '/../includes/config.php';
$authService    = new AuthService(new UsuarioRepositorio(Conexao::instancia((array) $configFindIt['db'])));
$categoriaRepo  = new CategoriaRepositorio(Conexao::instancia((array) $configFindIt['db']));

exigirAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    definirFlash('erro', 'Ação inválida.');
    redirecionar('admin/categorias.php');
}

if (!validarCsrf($_POST['csrf_token'] ?? null)) {
    definirFlash('erro', 'Sessão expirada. Tente novamente.');
    redirecionar('admin/categorias.php');
}

$idInformado = (string) ($_POST['id'] ?? '0');
$id = filter_var($idInformado, FILTER_VALIDATE_INT);
$id = ($id === false || (int) $id < 0) ? 0 : (int) $id;
$editando = $id > 0;

$nome = trim((string) ($_POST['nome'] ?? ''));
$slug = trim((string) ($_POST['slug'] ?? ''));
if ($slug === '') {
    $slug = gerarSlug($nome);
} else {
    $slug = gerarSlug($slug);
}

$erros = [];
if ($nome === '' || mb_strlen($nome, 'UTF-8') > 50) {
    $erros[] = 'Informe o nome da categoria (máximo 50 caracteres).';
}
if ($slug === '' || mb_strlen($slug, 'UTF-8') > 50) {
    $erros[] = 'Slug inválido.';
}

if ($erros !== []) {
    definirFlash('erro', implode(' ', $erros));
    redirecionar('admin/categoria-form.php' . ($editando ? '?id=' . $id : ''));
}

try {
    // Verifica unicidade do slug (exclui o próprio registro ao editar).
    if ($categoriaRepo->slugExiste($slug, $editando ? $id : null)) {
        definirFlash('erro', 'Já existe uma categoria com esse slug.');
        redirecionar('admin/categoria-form.php' . ($editando ? '?id=' . $id : ''));
    }

    if ($editando) {
        $categoriaRepo->atualizar(new Categoria(
            id:   $id,
            nome: $nome,
            slug: $slug,
        ));
        definirFlash('sucesso', 'Categoria atualizada com sucesso.');
    } else {
        $categoriaRepo->inserir(new Categoria(
            nome: $nome,
            slug: $slug,
        ));
        definirFlash('sucesso', 'Categoria cadastrada com sucesso.');
    }
} catch (\PDOException $e) {
    error_log('FindIt: falha ao salvar categoria.');
    definirFlash('erro', 'Não foi possível salvar a categoria agora. Tente novamente.');
}

redirecionar('admin/categorias.php');
