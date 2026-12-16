<?php
declare(strict_types=1);

/**
 * Controle de acesso do FindIt.
 * Deve ser incluído antes de qualquer saída HTML nas páginas protegidas.
 */

require_once __DIR__ . '/funcoes.php';

/** Páginas que podem ser guardadas como destino após o login. */
const FINDIT_PAGINAS_PROTEGIDAS = [
    'mural.php',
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
    $partes = parse_url((string) ($_SERVER['REQUEST_URI'] ?? ''));
    $caminho = ltrim(str_replace('\\', '/', (string) ($partes['path'] ?? '')), '/');

    if (str_starts_with($caminho, 'FindIt/')) {
        $caminho = substr($caminho, strlen('FindIt/'));
    }

    if (!in_array($caminho, FINDIT_PAGINAS_PROTEGIDAS, true)) {
        return 'mural.php';
    }

    $consulta = (string) ($partes['query'] ?? '');
    if ($consulta !== '' && preg_match('/^[A-Za-z0-9_=&%.?\-]*$/', $consulta)) {
        return $caminho . '?' . $consulta;
    }

    return $caminho;
}

/** Exige sessão ativa; guarda a URL pedida e volta ao login se não houver. */
function exigirLogin(): void
{
    if (estaLogado()) {
        return;
    }

    $_SESSION['url_intencao'] = urlInternaAtual();
    definirFlash('aviso', 'Faça login para continuar.');
    redirecionar('login.php');
}

/** Exige perfil de administrador (secretaria). */
function exigirAdmin(): void
{
    exigirLogin();

    $usuario = usuarioAtual();
    if ($usuario === null || $usuario['perfil'] !== 'admin') {
        definirFlash('erro', 'Acesso restrito à secretaria.');
        redirecionar('mural.php');
    }
}
