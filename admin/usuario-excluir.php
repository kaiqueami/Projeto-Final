<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/conexao.php';
require_once __DIR__ . '/../includes/funcoes.php';

$configFindIt = require __DIR__ . '/../includes/config.php';
$authService  = new AuthService(new UsuarioRepositorio(Conexao::instancia((array) $configFindIt['db'])));
$usuarioRepo  = new UsuarioRepositorio(Conexao::instancia((array) $configFindIt['db']));

exigirAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    definirFlash('erro', 'Ação inválida.');
    redirecionar('admin/usuarios.php');
}

if (!validarCsrf($_POST['csrf_token'] ?? null)) {
    definirFlash('erro', 'Sessão expirada. Tente novamente.');
    redirecionar('admin/usuarios.php');
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if ($id === false || $id === null || (int) $id < 1) {
    definirFlash('erro', 'Usuário inválido.');
    redirecionar('admin/usuarios.php');
}

$usuarioLogado = $authService->usuarioAtual();
if ($usuarioLogado !== null && (int) $usuarioLogado['id'] === (int) $id) {
    definirFlash('erro', 'Você não pode excluir o próprio usuário logado.');
    redirecionar('admin/usuarios.php');
}

try {
    $removeu = $usuarioRepo->excluirLogico((int) $id);
    definirFlash($removeu ? 'sucesso' : 'aviso', 'Usuário removido (exclusão lógica).');
} catch (\PDOException $e) {
    error_log('FindIt: falha ao excluir usuário.');
    definirFlash('erro', 'Não foi possível remover o usuário agora.');
}

redirecionar('admin/usuarios.php');
