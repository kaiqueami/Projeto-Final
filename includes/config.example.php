<?php
declare(strict_types=1);

/**
 * Modelo de configuração - copiar para config.php e preencher com dados locais.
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

    // D1: domínio institucional aceito no cadastro (sufixo válido).
    'dominioInstitucional' => 'ifsp.edu.br',

    // D8: conta administrativa (seed local/demo).
    'emailAdmin' => 'secretaria@ifsp.edu.br',

    // D4: contato fixo exibido no detalhe do item.
    'contatoSecretaria' => 'Secretaria — Bloco G, CAE, sala 38 · (11) 8888-8888 · secretaria@ifsp.edu.br · Seg à Sex, 7h–18h',
];
