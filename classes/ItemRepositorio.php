<?php
declare(strict_types=1);

/**
 * Repositório de itens: todas as consultas SQL da tabela `itens` (com JOIN em categorias).
 */

final class ItemRepositorio
{
    private Conexao $conexao;

    public function __construct(Conexao $conexao)
    {
        $this->conexao = $conexao;
    }

    /**
     * Lista itens não excluídos com paginação e filtro opcional por slug de categoria.
     * Retorna ['itens' => Item[], 'total' => int].
     */
    public function listarPaginado(int $pagina, int $porPagina, string $slugCategoria = ''): array
    {
        $condicoes = ['i.excluido_em IS NULL'];
        $parametros = [];

        if ($slugCategoria !== '') {
            $condicoes[] = 'c.slug = :slug';
            $parametros[':slug'] = $slugCategoria;
        }

        $onde = implode(' AND ', $condicoes);

        $contar = $this->conexao->pdo()->prepare(
            'SELECT COUNT(*) AS total
             FROM itens i
             INNER JOIN categorias c ON c.id = i.categoria_id
             WHERE ' . $onde
        );
        $contar->execute($parametros);
        $totalItens = (int) $contar->fetchColumn();

        $totalPaginas = max(1, (int) ceil($totalItens / $porPagina));
        if ($pagina > $totalPaginas) {
            $pagina = $totalPagina = $totalPaginas;
        }
        if ($pagina < 1) {
            $pagina = 1;
        }
        $offset = ($pagina - 1) * $porPagina;

        $listar = $this->conexao->pdo()->prepare(
            'SELECT i.id, i.categoria_id, i.nome, i.descricao, i.local_encontrado, i.data_encontrado,
                    i.status, i.foto, i.criado_em, i.atualizado_em, i.excluido_em,
                    c.nome AS categoria_nome, c.slug AS categoria_slug
             FROM itens i
             INNER JOIN categorias c ON c.id = i.categoria_id
             WHERE ' . $onde . '
             ORDER BY i.criado_em DESC, i.id DESC
             LIMIT :limite OFFSET :offset'
        );

        foreach ($parametros as $chave => $valor) {
            $listar->bindValue($chave, $valor, PDO::PARAM_STR);
        }
        $listar->bindValue(':limite', $porPagina, PDO::PARAM_INT);
        $listar->bindValue(':offset', $offset, PDO::PARAM_INT);
        $listar->execute();

        $itens = [];
        foreach ($listar->fetchAll() as $linha) {
            $itens[] = $this->montarItem($linha);
        }

        return ['itens' => $itens, 'total' => $totalItens, 'pagina' => $pagina, 'totalPaginas' => $totalPaginas];
    }

    public function buscarPorId(int $id): ?Item
    {
        $stmt = $this->conexao->pdo()->prepare(
            'SELECT i.id, i.categoria_id, i.nome, i.descricao, i.local_encontrado, i.data_encontrado,
                    i.status, i.foto, i.criado_em, i.atualizado_em, i.excluido_em,
                    c.nome AS categoria_nome, c.slug AS categoria_slug
             FROM itens i
             INNER JOIN categorias c ON c.id = i.categoria_id
             WHERE i.id = :id AND i.excluido_em IS NULL
             LIMIT 1'
        );
        $stmt->execute([':id' => $id]);
        $linha = $stmt->fetch();

        if ($linha === false) {
            return null;
        }

        return $this->montarItem($linha);
    }

    public function buscarPorIdAdmin(int $id): ?Item
    {
        $stmt = $this->conexao->pdo()->prepare(
            'SELECT i.id, i.categoria_id, i.nome, i.descricao, i.local_encontrado, i.data_encontrado,
                    i.status, i.foto, i.criado_em, i.atualizado_em, i.excluido_em,
                    c.nome AS categoria_nome
             FROM itens i
             INNER JOIN categorias c ON c.id = i.categoria_id
             WHERE i.id = :id
             LIMIT 1'
        );
        $stmt->execute([':id' => $id]);
        $linha = $stmt->fetch();

        if ($linha === false) {
            return null;
        }

        return $this->montarItem($linha);
    }

    public function listarAdmin(): array
    {
        $stmt = $this->conexao->pdo()->query(
            'SELECT i.id, i.nome, i.status, i.local_encontrado, i.data_encontrado,
                    i.criado_em, c.nome AS categoria_nome, i.foto
             FROM itens i
             INNER JOIN categorias c ON c.id = i.categoria_id
             WHERE i.excluido_em IS NULL
             ORDER BY i.criado_em DESC, i.id DESC'
        );

        $itens = [];
        foreach ($stmt->fetchAll() as $linha) {
            $itens[] = $this->montarItemSimplificado($linha);
        }

        return $itens;
    }

    public function inserir(Item $item): int
    {
        $stmt = $this->conexao->pdo()->prepare(
            'INSERT INTO itens (categoria_id, nome, descricao, local_encontrado, data_encontrado, status, foto)
             VALUES (:categoria_id, :nome, :descricao, :local_encontrado, :data_encontrado, :status, :foto)'
        );
        $stmt->execute([
            ':categoria_id'   => $item->categoriaId,
            ':nome'           => $item->nome,
            ':descricao'      => $item->descricao,
            ':local_encontrado' => $item->localEncontrado,
            ':data_encontrado' => $item->dataEncontrado,
            ':status'         => $item->status,
            ':foto'           => $item->foto,
        ]);

        return (int) $this->conexao->pdo()->lastInsertId();
    }

    public function atualizar(Item $item): bool
    {
        $stmt = $this->conexao->pdo()->prepare(
            'UPDATE itens
             SET categoria_id = :categoria_id, nome = :nome, descricao = :descricao,
                 local_encontrado = :local_encontrado, data_encontrado = :data_encontrado,
                 foto = :foto
             WHERE id = :id AND excluido_em IS NULL'
        );
        $stmt->execute([
            ':categoria_id'   => $item->categoriaId,
            ':nome'           => $item->nome,
            ':descricao'      => $item->descricao,
            ':local_encontrado' => $item->localEncontrado,
            ':data_encontrado' => $item->dataEncontrado,
            ':foto'           => $item->foto,
            ':id'             => $item->id,
        ]);

        return $stmt->rowCount() > 0;
    }

    public function excluirLogico(int $id): bool
    {
        $stmt = $this->conexao->pdo()->prepare(
            'UPDATE itens SET excluido_em = NOW() WHERE id = :id AND excluido_em IS NULL LIMIT 1'
        );
        $stmt->execute([':id' => $id]);

        return $stmt->rowCount() > 0;
    }

    public function atualizarStatus(int $id, string $status): bool
    {
        $stmt = $this->conexao->pdo()->prepare(
            'UPDATE itens SET status = :status WHERE id = :id AND excluido_em IS NULL LIMIT 1'
        );
        $stmt->execute([
            ':status' => $status,
            ':id'     => $id,
        ]);

        return $stmt->rowCount() > 0;
    }

    public function buscarFotoAtual(int $id): ?string
    {
        $stmt = $this->conexao->pdo()->prepare(
            'SELECT foto FROM itens WHERE id = :id AND excluido_em IS NULL LIMIT 1'
        );
        $stmt->execute([':id' => $id]);
        $registro = $stmt->fetch();

        if ($registro === false) {
            return null;
        }

        return (string) $registro['foto'];
    }

    public function categoriaExiste(int $categoriaId): bool
    {
        $stmt = $this->conexao->pdo()->prepare(
            'SELECT id FROM categorias WHERE id = :id AND excluido_em IS NULL LIMIT 1'
        );
        $stmt->execute([':id' => $categoriaId]);

        return $stmt->fetch() !== false;
    }

    private function montarItem(array $linha): Item
    {
        return new Item(
            id:             (int) ($linha['id'] ?? 0),
            categoriaId:    (int) ($linha['categoria_id'] ?? 0),
            nome:           (string) ($linha['nome'] ?? ''),
            descricao:      (string) ($linha['descricao'] ?? ''),
            localEncontrado: (string) ($linha['local_encontrado'] ?? ''),
            dataEncontrado: (string) ($linha['data_encontrado'] ?? ''),
            status:         (string) ($linha['status'] ?? 'disponivel'),
            foto:           (string) ($linha['foto'] ?? ''),
            excluidoEm:     ($linha['excluido_em'] ?? null) !== null ? (string) $linha['excluido_em'] : null,
            categoriaNome:  (string) ($linha['categoria_nome'] ?? ''),
            categoriaSlug:  (string) ($linha['categoria_slug'] ?? ''),
            criadoEm:       ($linha['criado_em'] ?? null) !== null ? (string) $linha['criado_em'] : null,
            atualizadoEm:   ($linha['atualizado_em'] ?? null) !== null ? (string) $linha['atualizado_em'] : null,
        );
    }

    private function montarItemSimplificado(array $linha): Item
    {
        return new Item(
            id:             (int) ($linha['id'] ?? 0),
            nome:           (string) ($linha['nome'] ?? ''),
            status:         (string) ($linha['status'] ?? 'disponivel'),
            localEncontrado: (string) ($linha['local_encontrado'] ?? ''),
            dataEncontrado: (string) ($linha['data_encontrado'] ?? ''),
            criadoEm:       (string) ($linha['criado_em'] ?? ''),
            foto:           (string) ($linha['foto'] ?? ''),
            categoriaNome:  (string) ($linha['categoria_nome'] ?? ''),
        );
    }
}
