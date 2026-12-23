<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/conexao.php';
require_once __DIR__ . '/../includes/funcoes.php';

$configFindIt = require __DIR__ . '/../includes/config.php';
$authService  = new AuthService(new UsuarioRepositorio(Conexao::instancia((array) $configFindIt['db'])));
$itemRepo     = new ItemRepositorio(Conexao::instancia((array) $configFindIt['db']));

exigirAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    definirFlash('erro', 'Ação inválida.');
    redirecionar('admin/itens.php');
}

if (!validarCsrf($_POST['csrf_token'] ?? null)) {
    definirFlash('erro', 'Sessão expirada. Tente novamente.');
    redirecionar('admin/itens.php');
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if ($id === false || $id === null || (int) $id < 1) {
    definirFlash('erro', 'Item inválido.');
    redirecionar('admin/itens.php');
}

try {
    $removeu = $itemRepo->excluirLogico((int) $id);
    definirFlash($removeu ? 'sucesso' : 'aviso', 'Item removido (exclusão lógica).');
} catch (\PDOException $e) {
    error_log('FindIt: falha ao excluir item.');
    definirFlash('erro', 'Não foi possível remover o item agora.');
}

redirecionar('admin/itens.php');
