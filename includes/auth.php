<?php
declare(strict_types=1);

/**
 * Controle de acesso do FindIt.
 * Delega a lógica à classe AuthService (POO). Mantém as funções globais
 * como wrappers para retrocompatibilidade com as páginas existentes.
 */

require_once __DIR__ . '/conexao.php';

$configFindIt = require __DIR__ . '/config.php';
$authService  = new AuthService(new UsuarioRepositorio(Conexao::instancia((array) $configFindIt['db'])));

/** Páginas que podem ser guardadas como destino após o login. */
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

/** Usuário autenticado na sessão atual. */
function estaLogado(): bool
{
    global $authService;
    return $authService->estaLogado();
}

/** Dados do usuário da sessão, ou null quando não há login. */
function usuarioAtual(): ?array
{
    global $authService;
    return $authService->usuarioAtual();
}

/** Consulta situação/perfil do usuário no banco, evitando sessão obsoleta. */
function dadosAtuaisUsuario(int $id): ?array
{
    global $authService;
    return $authService->dadosAtuaisUsuario($id);
}

/** URL interna da página pedida, para retorno após o login. */
function urlInternaAtual(): string
{
    global $authService;
    return $authService->urlInternaAtual();
}

/** Exige sessão ativa; guarda a URL pedida e volta ao login se não houver. */
function exigirLogin(): void
{
    global $authService;
    $authService->exigirLogin();
}

/** Exige perfil de administrador (secretaria). */
function exigirAdmin(): void
{
    global $authService;
    $authService->exigirAdmin();
}
