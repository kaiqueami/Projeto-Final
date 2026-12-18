<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/conexao.php';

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
if ($id === false || (int) $id < 1) {
    definirFlash('erro', 'Item inválido.');
    redirecionar('admin/itens.php');
}

try {
    $stmt = conexaoFindIt()->prepare(
        'UPDATE itens SET excluido_em = NOW() WHERE id = :id AND excluido_em IS NULL LIMIT 1'
    );
    $stmt->execute([':id' => (int) $id]);

    definirFlash($stmt->rowCount() > 0 ? 'sucesso' : 'aviso', 'Item removido do mural. O registro e a foto foram preservados.');
} catch (PDOException $e) {
    error_log('FindIt: falha ao excluir item logicamente.');
    definirFlash('erro', 'Não foi possível remover o item agora.');
}

redirecionar('admin/itens.php');
