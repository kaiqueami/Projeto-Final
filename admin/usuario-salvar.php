<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/conexao.php';

exigirAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    definirFlash('erro', 'Ação inválida.');
    redirecionar('admin/usuarios.php');
}

if (!validarCsrf($_POST['csrf_token'] ?? null)) {
    definirFlash('erro', 'Sessão expirada. Tente novamente.');
    redirecionar('admin/usuarios.php');
}

$config = require __DIR__ . '/../includes/config.php';

$idInformado = (string) ($_POST['id'] ?? '0');
$id = filter_var($idInformado, FILTER_VALIDATE_INT);
$id = ($id === false || (int) $id < 0) ? 0 : (int) $id;
$editando = $id > 0;

$nome = trim((string) ($_POST['nome'] ?? ''));
$prontuario = normalizarProntuario((string) ($_POST['prontuario'] ?? ''));
$email = normalizarEmail((string) ($_POST['email'] ?? ''));
$perfil = (string) ($_POST['perfil'] ?? 'comum');
$ativo = (string) ($_POST['ativo'] ?? '1') === '1' ? 1 : 0;
$senha = (string) ($_POST['senha'] ?? '');
$confirmar = (string) ($_POST['confirmar_senha'] ?? '');

$erros = [];

if ($nome === '' || mb_strlen($nome, 'UTF-8') > 100) {
    $erros[] = 'Informe o nome (máximo 100 caracteres).';
}

if ($prontuario !== '' && !prontuarioValido($prontuario)) {
    $erros[] = 'Prontuário inválido. Use o formato GU + 7 números (ex.: GU3077578).';
}

$dominio = (string) ($config['dominioInstitucional'] ?? $config['dominio_institucional'] ?? 'ifsp.edu.br');
$emailAdmin = normalizarEmail((string) ($config['emailAdmin'] ?? $config['email_secretaria'] ?? ''));

if ($email === '' || !emailInstitucionalValido($email, $dominio)) {
    $erros[] = 'Informe um e-mail institucional válido.';
}

if (!in_array($perfil, ['comum', 'admin'], true)) {
    $erros[] = 'Perfil inválido.';
}

if (!$editando && strlen($senha) < 8) {
    $erros[] = 'A senha deve ter no mínimo 8 caracteres.';
}
if ($senha !== '' && strlen($senha) < 8) {
    $erros[] = 'A senha deve ter no mínimo 8 caracteres.';
}
if ($senha !== '' && $senha !== $confirmar) {
    $erros[] = 'A confirmação de senha não confere.';
}
if (!$editando && $senha !== $confirmar) {
    $erros[] = 'A confirmação de senha não confere.';
}

if ($erros !== []) {
    definirFlash('erro', implode(' ', $erros));
    redirecionar('admin/usuario-form.php' . ($editando ? '?id=' . $id : ''));
}

try {
    $pdo = conexaoFindIt();

    $usuarioAtualSessao = usuarioAtual();
    $idSessao = $usuarioAtualSessao !== null ? (int) $usuarioAtualSessao['id'] : 0;

    if ($editando) {
        $buscar = $pdo->prepare('SELECT id, perfil FROM usuarios WHERE id = :id AND excluido_em IS NULL LIMIT 1');
        $buscar->execute([':id' => $id]);
        $existente = $buscar->fetch();
        if ($existente === false) {
            definirFlash('erro', 'Usuário não encontrado.');
            redirecionar('admin/usuarios.php');
        }

        // Evita que o admin se remova do acesso acidentalmente.
        if ($id === $idSessao && $perfil !== 'admin') {
            definirFlash('erro', 'Você não pode remover o próprio perfil de administrador.');
            redirecionar('admin/usuario-form.php?id=' . $id);
        }
        if ($id === $idSessao && $ativo !== 1) {
            definirFlash('erro', 'Você não pode desativar o próprio usuário.');
            redirecionar('admin/usuario-form.php?id=' . $id);
        }
    }

    // Unicidade de e-mail (considera todos os registros por causa da UNIQUE no banco).
    $dupEmail = $pdo->prepare('SELECT id FROM usuarios WHERE email = :email AND id <> :id LIMIT 1');
    $dupEmail->execute([':email' => $email, ':id' => $id]);
    if ($dupEmail->fetch() !== false) {
        definirFlash('erro', 'Já existe um usuário com este e-mail.');
        redirecionar('admin/usuario-form.php' . ($editando ? '?id=' . $id : ''));
    }

    if ($prontuario !== '') {
        $dupPront = $pdo->prepare('SELECT id FROM usuarios WHERE prontuario = :prontuario AND id <> :id LIMIT 1');
        $dupPront->execute([':prontuario' => $prontuario, ':id' => $id]);
        if ($dupPront->fetch() !== false) {
            definirFlash('erro', 'Já existe um usuário com este prontuário.');
            redirecionar('admin/usuario-form.php' . ($editando ? '?id=' . $id : ''));
        }
    }

    if ($editando) {
        if ($senha !== '') {
            $stmt = $pdo->prepare(
                'UPDATE usuarios
                 SET nome = :nome, prontuario = :prontuario, email = :email, senha_hash = :senha_hash,
                     perfil = :perfil, ativo = :ativo
                 WHERE id = :id AND excluido_em IS NULL
                 LIMIT 1'
            );
            $stmt->execute([
                ':nome' => $nome,
                ':prontuario' => ($prontuario !== '' ? $prontuario : null),
                ':email' => $email,
                ':senha_hash' => password_hash($senha, PASSWORD_DEFAULT),
                ':perfil' => $perfil,
                ':ativo' => $ativo,
                ':id' => $id,
            ]);
        } else {
            $stmt = $pdo->prepare(
                'UPDATE usuarios
                 SET nome = :nome, prontuario = :prontuario, email = :email,
                     perfil = :perfil, ativo = :ativo
                 WHERE id = :id AND excluido_em IS NULL
                 LIMIT 1'
            );
            $stmt->execute([
                ':nome' => $nome,
                ':prontuario' => ($prontuario !== '' ? $prontuario : null),
                ':email' => $email,
                ':perfil' => $perfil,
                ':ativo' => $ativo,
                ':id' => $id,
            ]);
        }

        definirFlash('sucesso', 'Usuário atualizado com sucesso.');
    } else {
        $stmt = $pdo->prepare(
            'INSERT INTO usuarios (nome, prontuario, email, senha_hash, perfil, ativo)
             VALUES (:nome, :prontuario, :email, :senha_hash, :perfil, :ativo)'
        );
        $stmt->execute([
            ':nome' => $nome,
            ':prontuario' => ($prontuario !== '' ? $prontuario : null),
            ':email' => $email,
            ':senha_hash' => password_hash($senha, PASSWORD_DEFAULT),
            ':perfil' => $perfil,
            ':ativo' => $ativo,
        ]);

        definirFlash('sucesso', 'Usuário cadastrado com sucesso.');
    }
} catch (PDOException $e) {
    error_log('FindIt: falha ao salvar usuário.');
    definirFlash('erro', 'Não foi possível salvar o usuário agora. Tente novamente.');
}

redirecionar('admin/usuarios.php');
