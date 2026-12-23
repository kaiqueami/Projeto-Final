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

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if ($id === false || $id === null || (int) $id < 1) {
    definirFlash('erro', 'Categoria inválida.');
    redirecionar('admin/categorias.php');
}

try {
    if ($categoriaRepo->temItensVinculados((int) $id)) {
        definirFlash('erro', 'Não é possível excluir esta categoria porque há itens vinculados a ela.');
        redirecionar('admin/categorias.php');
    }

    $removeu = $categoriaRepo->excluirLogico((int) $id);
    definirFlash($removeu ? 'sucesso' : 'aviso', 'Categoria removida (exclusão lógica).');
} catch (\PDOException $e) {
    error_log('FindIt: falha ao excluir categoria.');
    definirFlash('erro', 'Não foi possível remover a categoria agora.');
}

redirecionar('admin/categorias.php');
