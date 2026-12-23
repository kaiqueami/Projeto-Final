<?php
declare(strict_types=1);

/**
 * Bootstrap do FindIt: inicia a sessão e registra o autoloader das classes POO.
 * Mapeia cada nome de classe para o arquivo classes/<Classe>.php.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

spl_autoload_register(function (string $classe): void {
    $arquivo = __DIR__ . '/../classes/' . $classe . '.php';
    if (is_file($arquivo)) {
        require_once $arquivo;
    }
});
