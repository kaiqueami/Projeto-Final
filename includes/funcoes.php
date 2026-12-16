<?php
declare(strict_types=1);

/** Funções compartilhadas: sessão, escape, flash, CSRF e redirecionamento. */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/** Destinos internos permitidos em redirecionamentos. */
const FINDIT_DESTINOS = [
    'index.php',
    'login.php',
    'cadastro.php',
    'logout.php',
    'mural.php',
    'item.php',
    'admin/itens.php',
    'admin/item-form.php',
    'admin/item-salvar.php',
    'admin/item-excluir.php',
    'admin/item-status.php',
    'admin/usuarios.php',
];

/** Escape de toda saída dinâmica em HTML. */
function e(mixed $valor): string
{
    return htmlspecialchars((string) $valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Página de erro sem detalhes técnicos para o usuário. */
function erroAmigavel(string $mensagem, int $codigo = 500): void
{
    http_response_code($codigo);
    header('Content-Type: text/html; charset=utf-8');
    echo '<!DOCTYPE html><html lang="pt-BR"><head><meta charset="UTF-8">'
        . '<meta name="viewport" content="width=device-width, initial-scale=1">'
        . '<title>Erro — FindIt</title>'
        . '<link rel="stylesheet" href="assets/css/estilo.css"></head>'
        . '<body><main>'
        . '<h1>Não foi possível concluir</h1><p>' . e($mensagem) . '</p>'
        . '<p><a href="login.php">Voltar ao login</a></p></main></body></html>';
    exit;
}

/** Caminho da aplicação dentro do documento raiz (ex.: /FindIt). */
function baseUrl(): string
{
    $raiz = realpath(dirname(__DIR__));
    $documentoRaiz = realpath((string) ($_SERVER['DOCUMENT_ROOT'] ?? ''));

    if ($raiz === false || $documentoRaiz === false) {
        return '';
    }

    $raiz = str_replace('\\', '/', $raiz);
    $documentoRaiz = str_replace('\\', '/', $documentoRaiz);

    if (!str_starts_with($raiz, $documentoRaiz)) {
        return '';
    }

    return rtrim(substr($raiz, strlen($documentoRaiz)), '/');
}

/** Redireciona somente para uma página interna conhecida. */
function redirecionar(string $destino): void
{
    $partes = parse_url($destino);

    if (is_array($partes) && (isset($partes['scheme']) || isset($partes['host']))) {
        $destino = 'login.php';
    } elseif (is_array($partes) && isset($partes['path'])) {
        $caminho = ltrim(str_replace('\\', '/', (string) $partes['path']), '/');
        if (!in_array($caminho, FINDIT_DESTINOS, true)) {
            $destino = 'login.php';
        }
    } else {
        $destino = 'login.php';
    }

    header('Location: ' . baseUrl() . '/' . ltrim($destino, '/'));
    exit;
}

/** Guarda uma mensagem para a próxima página. */
function definirFlash(string $tipo, string $mensagem): void
{
    $_SESSION['flash'] = [
        'tipo'     => $tipo,
        'mensagem' => $mensagem,
    ];
}

/** Lê e remove a mensagem da sessão. */
function obterFlash(): ?array
{
    if (empty($_SESSION['flash']) || !is_array($_SESSION['flash'])) {
        return null;
    }

    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);

    return $flash;
}

/** HTML do flash, pronto para ser inserido no topo do main. */
function exibirFlash(): string
{
    $flash = obterFlash();
    if ($flash === null) {
        return '';
    }

    $classes = [
        'sucesso' => 'alert-success',
        'erro'    => 'alert-error',
        'aviso'   => 'alert-warning',
        'info'    => 'alert-info',
    ];

    $tipo = (string) ($flash['tipo'] ?? 'info');
    $classe = $classes[$tipo] ?? 'alert-info';
    $papel = $tipo === 'erro' ? 'alert' : 'status';

    return '<div class="alert alert-soft ' . $classe . ' mb-4" role="' . $papel . '">'
        . e($flash['mensagem'] ?? '') . '</div>';
}

/** Token CSRF da sessão atual. */
function gerarCsrf(): string
{
    if (empty($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

/** Valida o token enviado por POST. */
function validarCsrf(?string $token): bool
{
    return is_string($token)
        && isset($_SESSION['csrf_token'])
        && is_string($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $token);
}

/** Domínio institucional D1: exato ou subdomínio de ifsp.edu.br. */
function emailInstitucionalValido(string $email, string $dominio): bool
{
    $email = strtolower(trim($email));
    $dominio = strtolower(trim($dominio));

    if ($dominio === '' || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        return false;
    }

    $posicao = strrpos($email, '@');
    if ($posicao === false) {
        return false;
    }

    $dominioEmail = substr($email, $posicao + 1);

    return $dominioEmail === $dominio || str_ends_with($dominioEmail, '.' . $dominio);
}
