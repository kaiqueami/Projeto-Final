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
    $pdo = conexaoFindIt();

    // Verifica unicidade incluindo registros excluídos logicamente (UNIQUE no banco).
    $verificar = $pdo->prepare(
        'SELECT id, excluido_em FROM categorias WHERE slug = :slug AND id <> :id LIMIT 1'
    );
    $verificar->execute([':slug' => $slug, ':id' => $id]);
    $conflito = $verificar->fetch();
    if ($conflito !== false) {
        $msg = $conflito['excluido_em'] !== null
            ? 'Já existe uma categoria (excluída logicamente) com esse slug. Escolha outro nome/slug.'
            : 'Já existe uma categoria com esse slug.';
        definirFlash('erro', $msg);
        redirecionar('admin/categoria-form.php' . ($editando ? '?id=' . $id : ''));
    }

    if ($editando) {
        $stmt = $pdo->prepare('UPDATE categorias SET nome = :nome, slug = :slug WHERE id = :id AND excluido_em IS NULL LIMIT 1');
        $stmt->execute([':nome' => $nome, ':slug' => $slug, ':id' => $id]);
        definirFlash('sucesso', 'Categoria atualizada com sucesso.');
    } else {
        $stmt = $pdo->prepare('INSERT INTO categorias (nome, slug) VALUES (:nome, :slug)');
        $stmt->execute([':nome' => $nome, ':slug' => $slug]);
        definirFlash('sucesso', 'Categoria cadastrada com sucesso.');
    }
} catch (PDOException $e) {
    error_log('FindIt: falha ao salvar categoria.');
    definirFlash('erro', 'Não foi possível salvar a categoria agora. Tente novamente.');
}

redirecionar('admin/categorias.php');
