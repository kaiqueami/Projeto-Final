<?php
declare(strict_types=1);

/**
 * Entidade Usuario: representa um usuário cadastrado no sistema.
 */

final class Usuario
{
    public function __construct(
        public readonly ?int $id = null,
        public readonly string $nome = '',
        public readonly ?string $prontuario = null,
        public readonly string $email = '',
        public readonly string $senhaHash = '',
        public readonly string $perfil = 'comum',
        public readonly bool $ativo = true,
        public readonly ?string $excluidoEm = null,
        public readonly ?string $criadoEm = null,
        public readonly ?string $atualizadoEm = null,
    ) {}

    public function estaAtivo(): bool
    {
        return $this->ativo && $this->excluidoEm === null;
    }

    public function ehAdmin(): bool
    {
        return $this->perfil === 'admin';
    }
}
