<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';

exigirLogin();

$partes = parse_url((string) ($_SERVER['REQUEST_URI'] ?? ''));
$consulta = (string) ($partes['query'] ?? '');

redirecionar('index.php' . ($consulta === '' ? '' : '?' . $consulta));
