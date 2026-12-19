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

    // Domínio institucional aceito no cadastro (sem @). Ex.: 'ifsp.edu.br'
    'dominio_institucional' => 'ifsp.edu.br',

    // E-mail da secretaria (destino do contato sobre retirada).
    'email_secretaria' => 'secretaria@ifsp.edu.br',

    // Nome exibido no cabeçalho/rodapé.
    'nome_sistema' => 'FindIt',
];
