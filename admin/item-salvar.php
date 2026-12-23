<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/conexao.php';
require_once __DIR__ . '/../includes/funcoes.php';

$configFindIt = require __DIR__ . '/../includes/config.php';
$authService  = new AuthService(new UsuarioRepositorio(Conexao::instancia((array) $configFindIt['db'])));
$itemRepo     = new ItemRepositorio(Conexao::instancia((array) $configFindIt['db']));
$fotoService  = new FotoService();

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
        $fotoAtual = $itemRepo->buscarFotoAtual($idItem);
        if ($fotoAtual === null) {
            definirFlash('erro', 'Item não encontrado.');
            redirecionar('admin/itens.php');
        }
    } catch (\PDOException $e) {
        error_log('FindIt: falha ao localizar item para edição.');
        definirFlash('erro', 'Não foi possível editar o item agora.');
        redirecionar('admin/itens.php');
    }
}

if ($categoriaId === 0) {
    $erros[] = 'Escolha uma categoria válida.';
} else {
    try {
        if (!$itemRepo->categoriaExiste($categoriaId)) {
            $erros[] = 'A categoria escolhida não existe.';
        }
    } catch (\PDOException $e) {
        error_log('FindIt: falha ao validar categoria do item.');
        $erros[] = 'Não foi possível validar a categoria agora.';
    }
}

[$uploadOk, $nomeFoto, $erroUpload] = $fotoService->salvar($_FILES['foto'] ?? [], !$editando, $fotoAtual);
if (!$uploadOk) {
    $erros[] = $erroUpload ?? 'Foto inválida.';
}

if ($erros !== []) {
    definirFlash('erro', implode(' ', $erros));
    redirecionar('admin/item-form.php' . ($editando ? '?id=' . $idItem : ''));
}

try {
    if ($editando) {
        $item = new Item(
            id:             $idItem,
            categoriaId:    $categoriaId,
            nome:           $nome,
            descricao:      $descricao,
            localEncontrado: $localEncontrado,
            dataEncontrado: $dataObj->format('Y-m-d'),
            status:         'disponivel',
            foto:           (string) $nomeFoto,
        );
        $itemRepo->atualizar($item);

        if ($nomeFoto !== $fotoAtual) {
            $fotoService->removerGerada($fotoAtual);
        }

        definirFlash('sucesso', 'Item atualizado com sucesso.');
    } else {
        $item = new Item(
            categoriaId:    $categoriaId,
            nome:           $nome,
            descricao:      $descricao,
            localEncontrado: $localEncontrado,
            dataEncontrado: $dataObj->format('Y-m-d'),
            status:         'disponivel',
            foto:           (string) $nomeFoto,
        );
        $itemRepo->inserir($item);

        definirFlash('sucesso', 'Item cadastrado com sucesso.');
    }
} catch (\PDOException $e) {
    error_log('FindIt: falha ao salvar item.');
    definirFlash('erro', 'Não foi possível salvar o item agora. Tente novamente.');
}

redirecionar('admin/itens.php');
