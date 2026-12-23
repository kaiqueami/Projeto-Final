<?php
declare(strict_types=1);

/**
 * Configuração da aplicação (wrapper tipado sobre o array de config.php).
 */

final class Config
{
    private array $dados;

    public function __construct(array $dados)
    {
        $this->dados = $dados;
    }

    public static function carregar(string $caminho): self
    {
        return new self(require $caminho);
    }

    public function get(string $chave, mixed $padrao = null): mixed
    {
        return $this->dados[$chave] ?? $padrao;
    }

    public function db(): array
    {
        return (array) ($this->dados['db'] ?? []);
    }

    public function dominioInstitucional(): string
    {
        return (string) ($this->dados['dominioInstitucional'] ?? $this->dados['dominio_institucional'] ?? 'ifsp.edu.br');
    }

    public function emailAdmin(): string
    {
        return (string) ($this->dados['emailAdmin'] ?? $this->dados['email_secretaria'] ?? '');
    }

    public function contatoSecretaria(): string
    {
        return (string) ($this->dados['contatoSecretaria'] ?? '');
    }

    public function nomeSistema(): string
    {
        return (string) ($this->dados['nome_sistema'] ?? 'FindIt');
    }
}
