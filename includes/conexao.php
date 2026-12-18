<?php
declare(strict_types=1);

require_once __DIR__ . '/funcoes.php';

/** Conexão PDO única da aplicação (prepared statements em todo o projeto). */
function conexaoFindIt(): PDO
{
    static $pdo = null;
    static $configFindIt = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    if ($configFindIt === null) {
        $configFindIt = require __DIR__ . '/config.php';
    }

    $dsn = sprintf(
        'mysql:host=%s;dbname=%s;charset=%s',
        (string) ($configFindIt['db']['host'] ?? '127.0.0.1'),
        (string) ($configFindIt['db']['nome'] ?? 'FindIt'),
        (string) ($configFindIt['db']['charset'] ?? 'utf8mb4')
    );

    try {
        $pdo = new PDO($dsn, (string) ($configFindIt['db']['usuario'] ?? 'root'), (string) ($configFindIt['db']['senha'] ?? ''), [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
    } catch (PDOException $e) {
        error_log('FindIt: falha ao conectar ao banco de dados.');
        erroAmigavel('Não foi possível carregar o FindIt agora. Tente novamente em instantes.');
    }

    return $pdo;
}

$pdo = conexaoFindIt();
