<?php
declare(strict_types=1);

/**
 * Conexão PDO única da aplicação (padrão Singleton).
 * Todas as consultas usam prepared statements via PDO.
 */

final class Conexao
{
    private static ?self $instancia = null;
    private PDO $pdo;

    private function __construct(array $config)
    {
        $dsn = sprintf(
            'mysql:host=%s;dbname=%s;charset=%s',
            (string) ($config['host'] ?? '127.0.0.1'),
            (string) ($config['nome'] ?? 'FindIt'),
            (string) ($config['charset'] ?? 'utf8mb4')
        );

        $this->pdo = new PDO(
            $dsn,
            (string) ($config['usuario'] ?? 'root'),
            (string) ($config['senha'] ?? ''),
            [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]
        );
    }

    public static function instancia(array $config): self
    {
        if (self::$instancia === null) {
            self::$instancia = new self($config);
        }
        return self::$instancia;
    }

    public function pdo(): PDO
    {
        return $this->pdo;
    }

    public function __clone(): void
    {
        throw new \Exception('Clonagem não permitida.');
    }

    public function __wakeup(): void
    {
        throw new \Exception('Desserialização não permitida.');
    }
}
