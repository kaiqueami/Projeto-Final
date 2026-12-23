<?php
declare(strict_types=1);

/**
 * Repositório de categorias: todas as consultas SQL da tabela `categorias`.
 */

final class CategoriaRepositorio
{
    private Conexao $conexao;

    public function __construct(Conexao $conexao)
    {
        $this->conexao = $conexao;
    }

    public function listarAtivas(): array
    {
        $stmt = $this->conexao->pdo()->query(
            'SELECT id, nome, slug, excluido_em, criado_em
             FROM categorias
             WHERE excluido_em IS NULL
             ORDER BY nome ASC'
        );

        $categorias = [];
        foreach ($stmt->fetchAll() as $linha) {
            $categorias[] = $this->montarCategoria($linha);
        }

        return $categorias;
    }

    public function listarComContagem(): array
    {
        $stmt = $this->conexao->pdo()->query(
            'SELECT c.id, c.nome, c.slug, c.criado_em,
                    COUNT(i.id) AS total_itens
             FROM categorias c
             LEFT JOIN itens i ON i.categoria_id = c.id AND i.excluido_em IS NULL
             WHERE c.excluido_em IS NULL
             GROUP BY c.id, c.nome, c.slug, c.criado_em
             ORDER BY c.nome ASC'
        );

        $categorias = [];
        foreach ($stmt->fetchAll() as $linha) {
            $categoria = $this->montarCategoria($linha);
            $categorias[] = new Categoria(
                id:            $categoria->id,
                nome:          $categoria->nome,
                slug:          $categoria->slug,
                excluidoEm:    $categoria->excluidoEm,
                criadoEm:      $categoria->criadoEm,
                totalItens:    (int) ($linha['total_itens'] ?? 0),
            );
        }

        return $categorias;
    }

    public function buscarPorId(int $id): ?Categoria
    {
        $stmt = $this->conexao->pdo()->prepare(
            'SELECT id, nome, slug, excluido_em, criado_em
             FROM categorias
             WHERE id = :id
             LIMIT 1'
        );
        $stmt->execute([':id' => $id]);
        $linha = $stmt->fetch();

        if ($linha === false) {
            return null;
        }

        return $this->montarCategoria($linha);
    }

    public function slugExiste(string $slug, ?int $ignorarId = null): bool
    {
        $sql = 'SELECT id FROM categorias WHERE slug = :slug';
        $parametros = [':slug' => $slug];

        if ($ignorarId !== null) {
            $sql .= ' AND id <> :id';
            $parametros[':id'] = $ignorarId;
        }
        $sql .= ' LIMIT 1';

        $stmt = $this->conexao->pdo()->prepare($sql);
        $stmt->execute($parametros);

        return $stmt->fetch() !== false;
    }

    public function temItensVinculados(int $categoriaId): bool
    {
        $stmt = $this->conexao->pdo()->prepare(
            'SELECT COUNT(*) FROM itens WHERE categoria_id = :id AND excluido_em IS NULL LIMIT 1'
        );
        $stmt->execute([':id' => $categoriaId]);

        return $stmt->fetchColumn() > 0;
    }

    public function contarItensNaoExcluidos(int $categoriaId): int
    {
        $stmt = $this->conexao->pdo()->prepare(
            'SELECT COUNT(*) FROM itens WHERE categoria_id = :id AND excluido_em IS NULL'
        );
        $stmt->execute([':id' => $categoriaId]);

        return (int) $stmt->fetchColumn();
    }

    public function buscarPorSlug(string $slug): ?Categoria
    {
        $stmt = $this->conexao->pdo()->prepare(
            'SELECT id, nome, slug, excluido_em, criado_em
             FROM categorias
             WHERE slug = :slug AND excluido_em IS NULL
             LIMIT 1'
        );
        $stmt->execute([':slug' => $slug]);
        $linha = $stmt->fetch();

        if ($linha === false) {
            return null;
        }

        return $this->montarCategoria($linha);
    }

    public function inserir(Categoria $categoria): int
    {
        $stmt = $this->conexao->pdo()->prepare(
            'INSERT INTO categorias (nome, slug)
             VALUES (:nome, :slug)'
        );
        $stmt->execute([
            ':nome' => $categoria->nome,
            ':slug' => $categoria->slug,
        ]);

        return (int) $this->conexao->pdo()->lastInsertId();
    }

    public function atualizar(Categoria $categoria): bool
    {
        $stmt = $this->conexao->pdo()->prepare(
            'UPDATE categorias
             SET nome = :nome, slug = :slug
             WHERE id = :id AND excluido_em IS NULL
             LIMIT 1'
        );
        $stmt->execute([
            ':nome' => $categoria->nome,
            ':slug' => $categoria->slug,
            ':id'   => $categoria->id,
        ]);

        return $stmt->rowCount() > 0;
    }

    public function excluirLogico(int $id): bool
    {
        $stmt = $this->conexao->pdo()->prepare(
            'UPDATE categorias SET excluido_em = NOW() WHERE id = :id AND excluido_em IS NULL LIMIT 1'
        );
        $stmt->execute([':id' => $id]);

        return $stmt->rowCount() > 0;
    }

    private function montarCategoria(array $linha): Categoria
    {
        return new Categoria(
            id:         (int) ($linha['id'] ?? 0),
            nome:       (string) ($linha['nome'] ?? ''),
            slug:       (string) ($linha['slug'] ?? ''),
            excluidoEm: ($linha['excluido_em'] ?? null) !== null ? (string) $linha['excluido_em'] : null,
            criadoEm:   ($linha['criado_em'] ?? null) !== null ? (string) $linha['criado_em'] : null,
        );
    }
}
