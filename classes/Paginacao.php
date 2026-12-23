<?php
declare(strict_types=1);

/**
 * Cálculo de paginação: página atual, total de páginas, offset e limites.
 */

final class Paginacao
{
    public function __construct(
        public readonly int $pagina,
        public readonly int $porPagina,
        public readonly int $totalItens,
        public readonly int $totalPaginas,
        public readonly int $offset,
    ) {}

    public static function calcular(int $paginaSolicitada, int $totalItens, int $porPagina = 12): self
    {
        if ($porPagina < 1) {
            $porPagina = 12;
        }

        $totalPaginas = max(1, (int) ceil($totalItens / $porPagina));
        $pagina = $paginaSolicitada < 1 ? 1 : min($paginaSolicitada, $totalPaginas);
        $offset = ($pagina - 1) * $porPagina;

        return new self($pagina, $porPagina, $totalItens, $totalPaginas, $offset);
    }

    public function temPaginas(): bool
    {
        return $this->totalPaginas > 1;
    }

    public function temAnterior(): bool
    {
        return $this->pagina > 1;
    }

    public function temProxima(): bool
    {
        return $this->pagina < $this->totalPaginas;
    }
}
