<?php
declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/funcoes.php';

/**
 * Retorna a instância PDO única da aplicação, criada através da classe Conexao.
 * Mantida como função para retrocompatibilidade com as páginas existentes.
 */
function conexaoFindIt(): PDO
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $config = require __DIR__ . '/config.php';
    $pdo = Conexao::instancia((array) $config['db'])->pdo();

    return $pdo;
}
