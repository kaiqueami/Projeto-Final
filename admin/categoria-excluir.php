<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/conexao.php';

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
    $pdo = conexaoFindIt();

    $vinculos = $pdo->prepare('SELECT COUNT(*) FROM itens WHERE categoria_id = :id AND excluido_em IS NULL');
    $vinculos->execute([':id' => (int) $id]);
    $totalVinculos = (int) $vinculos->fetchColumn();

    if ($totalVinculos > 0) {
        definirFlash('erro', 'Não é possível excluir esta categoria porque há itens vinculados a ela.');
        redirecionar('admin/categorias.php');
    }

    $stmt = $pdo->prepare('UPDATE categorias SET excluido_em = NOW() WHERE id = :id AND excluido_em IS NULL LIMIT 1');
    $stmt->execute([':id' => (int) $id]);

    definirFlash($stmt->rowCount() > 0 ? 'sucesso' : 'aviso', 'Categoria removida (exclusão lógica).');
} catch (PDOException $e) {
    error_log('FindIt: falha ao excluir categoria.');
    definirFlash('erro', 'Não foi possível remover a categoria agora.');
}

redirecionar('admin/categorias.php');
