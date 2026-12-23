<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/conexao.php';
require_once __DIR__ . '/includes/funcoes.php';

$configFindIt = require __DIR__ . '/includes/config.php';
$authService  = new AuthService(new UsuarioRepositorio(Conexao::instancia((array) $configFindIt['db'])));

$authService->logout();

definirFlash('sucesso', 'Você saiu da sua conta.');
redirecionar('login.php');
