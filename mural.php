<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/conexao.php';

$configFindIt = require __DIR__ . '/includes/config.php';
$authService  = new AuthService(new UsuarioRepositorio(Conexao::instancia((array) $configFindIt['db'])));

$authService->exigirLogin();

$partes = parse_url((string) ($_SERVER['REQUEST_URI'] ?? ''));
$consulta = (string) ($partes['query'] ?? '');

redirecionar('index.php' . ($consulta === '' ? '' : '?' . $consulta));
