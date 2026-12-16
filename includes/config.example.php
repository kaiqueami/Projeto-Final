<?php
declare(strict_types=1);

/**
 * Modelo de configuração — copiar para config.php e preencher com dados locais.
 * Este arquivo é versionado e NÃO contém credenciais reais.
 */

return [
    'db' => [
        'host'    => '127.0.0.1',
        'nome'    => 'FindIt',
        'usuario' => 'root',
        'senha'   => '',
        'charset' => 'utf8mb4',
    ],

    'dominioInstitucional' => 'ifsp.edu.br',
    'emailAdmin'           => 'admin@findit.com.br',
    'contatoSecretaria'    => 'Secretaria — Bloco G, CAE, sala 38 · (11) 8888-8888 · secretaria@ifsp.edu.br · Seg à Sex, 7h–18h',
];
