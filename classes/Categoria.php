<?php
declare(strict_types=1);

/**
 * Entidade Categoria: representa uma categoria de item.
 */

final class Categoria
{
    public function __construct(
        public readonly ?int $id = null,
        public readonly string $nome = '',
        public readonly string $slug = '',
        public readonly ?string $excluidoEm = null,
        public readonly ?string $criadoEm = null,
        public readonly int $totalItens = 0,
    ) {}

    public function estaExcluida(): bool
    {
        return $this->excluidoEm !== null;
    }
}
