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

$idInformado = (string) ($_POST['id'] ?? '0');
$idItem = filter_var($idInformado, FILTER_VALIDATE_INT);
$idItem = ($idItem === false || (int) $idItem < 0) ? 0 : (int) $idItem;
$editando = $idItem > 0;

$nome = trim((string) ($_POST['nome'] ?? ''));
$descricao = trim((string) ($_POST['descricao'] ?? ''));
$localEncontrado = trim((string) ($_POST['local_encontrado'] ?? ''));
$dataEncontrado = trim((string) ($_POST['data_encontrado'] ?? ''));
$categoriaId = filter_input(INPUT_POST, 'categoria_id', FILTER_VALIDATE_INT);
$categoriaId = ($categoriaId === false || (int) $categoriaId < 1) ? 0 : (int) $categoriaId;

$erros = [];

if ($nome === '' || mb_strlen($nome, 'UTF-8') > 120) {
    $erros[] = 'Informe o nome do item (máximo 120 caracteres).';
}
if ($descricao === '') {
    $erros[] = 'A descrição é obrigatória.';
}
if ($localEncontrado === '' || mb_strlen($localEncontrado, 'UTF-8') > 120) {
    $erros[] = 'Informe o local onde o item foi encontrado.';
}

$dataObj = DateTime::createFromFormat('!Y-m-d', $dataEncontrado);
if ($dataObj === false || $dataObj->format('Y-m-d') !== $dataEncontrado) {
    $erros[] = 'Informe uma data válida em que o item foi encontrado.';
}

$fotoAtual = null;
if ($editando) {
    try {
        $buscar = conexaoFindIt()->prepare('SELECT foto FROM itens WHERE id = :id AND excluido_em IS NULL LIMIT 1');
        $buscar->execute([':id' => $idItem]);
        $registro = $buscar->fetch();

        if ($registro === false) {
            definirFlash('erro', 'Item não encontrado.');
            redirecionar('admin/itens.php');
        }

        $fotoAtual = (string) $registro['foto'];
    } catch (PDOException $e) {
        error_log('FindIt: falha ao localizar item para edição.');
        definirFlash('erro', 'Não foi possível editar o item agora.');
        redirecionar('admin/itens.php');
    }
}

if ($categoriaId === 0) {
    $erros[] = 'Escolha uma categoria válida.';
} else {
    try {
        $verificarCategoria = conexaoFindIt()->prepare('SELECT id FROM categorias WHERE id = :id AND excluido_em IS NULL LIMIT 1');
        $verificarCategoria->execute([':id' => $categoriaId]);
        if ($verificarCategoria->fetch() === false) {
            $erros[] = 'A categoria escolhida não existe.';
        }
    } catch (PDOException $e) {
        error_log('FindIt: falha ao validar categoria do item.');
        $erros[] = 'Não foi possível validar a categoria agora.';
    }
}

[$uploadOk, $nomeFoto, $erroUpload] = salvarFotoItem($_FILES['foto'] ?? [], !$editando, $fotoAtual);
if (!$uploadOk) {
    $erros[] = $erroUpload ?? 'Foto inválida.';
}

if ($erros !== []) {
    definirFlash('erro', implode(' ', $erros));
    redirecionar('admin/item-form.php' . ($editando ? '?id=' . $idItem : ''));
}

try {
    if ($editando) {
        $atualizar = conexaoFindIt()->prepare(
            'UPDATE itens
             SET categoria_id = :categoria_id, nome = :nome, descricao = :descricao,
                 local_encontrado = :local_encontrado, data_encontrado = :data_encontrado,
                 foto = :foto
             WHERE id = :id AND excluido_em IS NULL'
        );
        $atualizar->execute([
            ':categoria_id' => $categoriaId,
            ':nome' => $nome,
            ':descricao' => $descricao,
            ':local_encontrado' => $localEncontrado,
            ':data_encontrado' => $dataObj->format('Y-m-d'),
            ':foto' => (string) $nomeFoto,
            ':id' => $idItem,
        ]);

        if ($nomeFoto !== $fotoAtual) {
            removerFotoGerada($fotoAtual);
        }

        definirFlash('sucesso', 'Item atualizado com sucesso.');
    } else {
        $inserir = conexaoFindIt()->prepare(
            'INSERT INTO itens (categoria_id, nome, descricao, local_encontrado, data_encontrado, status, foto)
             VALUES (:categoria_id, :nome, :descricao, :local_encontrado, :data_encontrado, :status, :foto)'
        );
        $inserir->execute([
            ':categoria_id' => $categoriaId,
            ':nome' => $nome,
            ':descricao' => $descricao,
            ':local_encontrado' => $localEncontrado,
            ':data_encontrado' => $dataObj->format('Y-m-d'),
            ':status' => 'disponivel',
            ':foto' => (string) $nomeFoto,
        ]);

        definirFlash('sucesso', 'Item cadastrado com sucesso.');
    }
} catch (PDOException $e) {
    error_log('FindIt: falha ao salvar item.');
    definirFlash('erro', 'Não foi possível salvar o item agora. Tente novamente.');
}

redirecionar('admin/itens.php');
