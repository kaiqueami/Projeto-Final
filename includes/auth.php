<?php
declare(strict_types=1);

/**
 * Controle de acesso do FindIt.
 * Deve ser incluído antes de qualquer saída HTML nas páginas protegidas.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/** Páginas internas conhecidas: usadas como destino de redirecionamento. */
const FINDIT_PAGINAS_INTERNAS = [
    'index.php',
    'mural.php',
    'login.php',
    'cadastro.php',
    'logout.php',
    'item.php',
    'admin/itens.php',
    'admin/item-form.php',
    'admin/usuarios.php',
];

/** Usuário autenticado na sessão atual. */
function estaLogado(): bool
{
    return isset($_SESSION['usuario_id']) && (int) $_SESSION['usuario_id'] > 0;
}

/** Dados do usuário da sessão, ou null quando não há login. */
function usuarioAtual(): ?array
{
    if (!estaLogado()) {
        return null;
    }

    return [
        'id'     => (int) $_SESSION['usuario_id'],
        'nome'   => (string) ($_SESSION['usuario_nome'] ?? ''),
        'email'  => (string) ($_SESSION['usuario_email'] ?? ''),
        'perfil' => (string) ($_SESSION['usuario_perfil'] ?? 'comum'),
    ];
}

/** URL interna da página pedida, para retorno após o login. */
function urlInternaAtual(): string
{
    $caminho = str_replace('\\', '/', (string) ($_SERVER['PHP_SELF'] ?? ''));
    $caminho = ltrim(preg_replace('/\/{2,}/', '/', $caminho) ?? '', '/');

    if (!in_array($caminho, FINDIT_PAGINAS_INTERNAS, true)) {
        return 'mural.php';
    }

    $consulta = (string) ($_SERVER['QUERY_STRING'] ?? '');
    if ($consulta !== '' && preg_match('/^[A-Za-z0-9_=&%.?\-]*$/', $consulta)) {
        return $caminho . '?' . $consulta;
    }

    return $caminho;
}

/** Mensagem única exibida na próxima página. */
function definirFlash(string $tipo, string $mensagem): void
{
    $_SESSION['flash'] = [
        'tipo'     => $tipo,
        'mensagem' => $mensagem,
    ];
}

/** Redireciona somente para uma página interna conhecida. */
function redirecionarInterno(string $destino): void
{
    $caminho = strtok($destino, '?');

    if (!is_string($caminho) || !in_array($caminho, FINDIT_PAGINAS_INTERNAS, true)) {
        $destino = 'login.php';
    }

    header('Location: ' . $destino);
    exit;
}

/** Exige sessão ativa; guarda a URL pedida e volta ao login se não houver. */
function exigirLogin(): void
{
    if (estaLogado()) {
        return;
    }

    $_SESSION['url_intencao'] = urlInternaAtual();
    definirFlash('aviso', 'Faça login para continuar.');
    redirecionarInterno('login.php');
}

/** Exige perfil de administrador (secretaria). */
function exigirAdmin(): void
{
    exigirLogin();

    $usuario = usuarioAtual();
    if ($usuario === null || $usuario['perfil'] !== 'admin') {
        definirFlash('erro', 'Acesso restrito à secretaria.');
        redirecionarInterno('mural.php');
    }
}
