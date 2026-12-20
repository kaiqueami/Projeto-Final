<?php
declare(strict_types=1);

/**
 * Controle de acesso do FindIt.
 * Deve ser incluÃ­do antes de qualquer saÃ­da HTML nas pÃ¡ginas protegidas.
 */

require_once __DIR__ . '/conexao.php';

/** PÃ¡ginas que podem ser guardadas como destino apÃ³s o login. */
const FINDIT_PAGINAS_PROTEGIDAS = [
    'index.php',
    'item.php',
    'mural.php',
    'admin/itens.php',
    'admin/item-form.php',
    'admin/item-detalhe.php',
    'admin/usuarios.php',
    'admin/usuario-form.php',
    'admin/usuario-detalhe.php',
    'admin/categorias.php',
    'admin/categoria-form.php',
    'admin/categoria-detalhe.php',
];

/** UsuÃ¡rio autenticado na sessÃ£o atual. */
function estaLogado(): bool
{
    return isset($_SESSION['usuario_id']) && (int) $_SESSION['usuario_id'] > 0;
}

/** Dados do usuÃ¡rio da sessÃ£o, ou null quando nÃ£o hÃ¡ login. */
function usuarioAtual(): ?array
{
    if (!estaLogado()) {
        return null;
    }

    return [
        'id'         => (int) $_SESSION['usuario_id'],
        'nome'       => (string) ($_SESSION['usuario_nome'] ?? ''),
        'email'      => (string) ($_SESSION['usuario_email'] ?? ''),
        'perfil'     => (string) ($_SESSION['usuario_perfil'] ?? 'comum'),
        'prontuario' => isset($_SESSION['usuario_prontuario']) ? (string) $_SESSION['usuario_prontuario'] : null,
    ];
}

/** Consulta situaÃ§Ã£o/perfil do usuÃ¡rio no banco, evitando sessÃ£o obsoleta. */
function dadosAtuaisUsuario(int $id): ?array
{
    try {
        $stmt = conexaoFindIt()->prepare('SELECT perfil, ativo, excluido_em FROM usuarios WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $id]);
        $usuario = $stmt->fetch();

        if ($usuario === false) {
            return null;
        }

        return [
            'perfil' => (string) $usuario['perfil'],
            'ativo'  => (int) $usuario['ativo'] === 1,
            'excluido' => $usuario['excluido_em'] !== null,
        ];
    } catch (PDOException $e) {
        error_log('FindIt: falha ao validar sessÃ£o do usuÃ¡rio.');
        return null;
    }
}

/** URL interna da pÃ¡gina pedida, para retorno apÃ³s o login. */
function urlInternaAtual(): string
{
    $partes = parse_url((string) ($_SERVER['REQUEST_URI'] ?? ''));
    $caminho = ltrim(str_replace('\\', '/', (string) ($partes['path'] ?? '')), '/');

    if (str_starts_with($caminho, 'FindIt/')) {
        $caminho = substr($caminho, strlen('FindIt/'));
    }

    if ($caminho === '' || $caminho === 'index.php') {
        $caminho = 'index.php';
    }

    if (!in_array($caminho, FINDIT_PAGINAS_PROTEGIDAS, true)) {
        return 'index.php';
    }

    $consulta = (string) ($partes['query'] ?? '');
    if ($consulta !== '' && preg_match('/^[A-Za-z0-9_=&%.?\-]*$/', $consulta)) {
        return $caminho . '?' . $consulta;
    }

    return $caminho;
}

/** Exige sessÃ£o ativa; guarda a URL pedida e volta ao login se nÃ£o houver. */
function exigirLogin(): void
{
    if (estaLogado()) {
        $dados = dadosAtuaisUsuario((int) $_SESSION['usuario_id']);

        if ($dados !== null && $dados['ativo'] && !$dados['excluido']) {
            return;
        }

        $_SESSION = [];
    }

    $_SESSION['url_intencao'] = urlInternaAtual();
    definirFlash('aviso', 'FaÃ§a login para continuar.');
    redirecionar('login.php');
}

/** Exige perfil de administrador (secretaria). */
function exigirAdmin(): void
{
    exigirLogin();

    $usuario = usuarioAtual();
    $dados = $usuario === null ? null : dadosAtuaisUsuario($usuario['id']);

    if ($usuario === null || $dados === null || $dados['perfil'] !== 'admin' || !$dados['ativo'] || $dados['excluido']) {
        definirFlash('erro', 'Acesso restrito Ã  secretaria.');
        redirecionar('index.php');
    }
}
