<?php
declare(strict_types=1);

require_once __DIR__ . '/funcoes.php';

$configFindIt = require __DIR__ . '/config.php';

try {
    $dsn = sprintf(
        'mysql:host=%s;dbname=%s;charset=%s',
        $configFindIt['db']['host'],
        $configFindIt['db']['nome'],
        $configFindIt['db']['charset']
    );

    $pdo = new PDO($dsn, $configFindIt['db']['usuario'], $configFindIt['db']['senha'], [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
} catch (PDOException $e) {
    error_log('FindIt: falha ao conectar ao banco de dados.');
    erroAmigavel('Não foi possível carregar o FindIt agora. Tente novamente em instantes.');
}
