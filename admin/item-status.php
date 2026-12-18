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
$status = (string) ($_POST['status'] ?? '');

if ($id === false || (int) $id < 1 || !in_array($status, ['disponivel', 'devolvido'], true)) {
    definirFlash('erro', 'Dados inválidos para alterar o status.');
    redirecionar('admin/itens.php');
}

try {
    $stmt = conexaoFindIt()->prepare(
        'UPDATE itens SET status = :status WHERE id = :id AND excluido_em IS NULL LIMIT 1'
    );
    $stmt->execute([
        ':status' => $status,
        ':id' => (int) $id,
    ]);

    definirFlash($stmt->rowCount() > 0 ? 'sucesso' : 'aviso', 'Status atualizado.');
} catch (PDOException $e) {
    error_log('FindIt: falha ao alterar status do item.');
    definirFlash('erro', 'Não foi possível alterar o status agora.');
}

redirecionar('admin/itens.php');
