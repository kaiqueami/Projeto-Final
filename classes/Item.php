<?php
declare(strict_types=1);

/**
 * Entidade Item: representa um objeto achado cadastrado no mural.
 */

final class Item
{
    public function __construct(
        public readonly ?int $id = null,
        public readonly int $categoriaId = 0,
        public readonly string $nome = '',
        public readonly string $descricao = '',
        public readonly string $localEncontrado = '',
        public readonly string $dataEncontrado = '',
        public readonly string $status = 'disponivel',
        public readonly string $foto = '',
        public readonly ?string $excluidoEm = null,
        public readonly string $categoriaNome = '',
        public readonly string $categoriaSlug = '',
        public readonly ?string $criadoEm = null,
        public readonly ?string $atualizadoEm = null,
    ) {}

    public function estaDisponivel(): bool
    {
        return $this->status === 'disponivel' && $this->excluidoEm === null;
    }

    public function estaDevolvido(): bool
    {
        return $this->status === 'devolvido';
    }

    public function estaExcluido(): bool
    {
        return $this->excluidoEm !== null;
    }

    public function rotuloStatus(): string
    {
        return $this->status === 'devolvido' ? 'Devolvido' : 'Disponível';
    }

    public function classeBadgeStatus(): string
    {
        return $this->status === 'devolvido' ? 'warning' : 'success';
    }
}
