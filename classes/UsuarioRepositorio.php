<?php
declare(strict_types=1);

/**
 * Repositório de usuários: todas as consultas SQL da tabela `usuarios`.
 */

final class UsuarioRepositorio
{
    private Conexao $conexao;

    public function __construct(Conexao $conexao)
    {
        $this->conexao = $conexao;
    }

    public function buscarPorEmail(string $email): ?Usuario
    {
        $stmt = $this->conexao->pdo()->prepare(
            'SELECT id, nome, prontuario, email, senha_hash, perfil, ativo, excluido_em, criado_em, atualizado_em
             FROM usuarios
             WHERE email = :email
             LIMIT 1'
        );
        $stmt->execute([':email' => $email]);
        $linha = $stmt->fetch();

        if ($linha === false) {
            return null;
        }

        return $this->montarUsuario($linha);
    }

    public function buscarPorId(int $id): ?Usuario
    {
        $stmt = $this->conexao->pdo()->prepare(
            'SELECT id, nome, prontuario, email, senha_hash, perfil, ativo, excluido_em, criado_em, atualizado_em
             FROM usuarios
             WHERE id = :id
             LIMIT 1'
        );
        $stmt->execute([':id' => $id]);
        $linha = $stmt->fetch();

        if ($linha === false) {
            return null;
        }

        return $this->montarUsuario($linha);
    }

    public function existeEmail(string $email, ?int $ignorarId = null): bool
    {
        $sql = 'SELECT id FROM usuarios WHERE email = :email';
        $parametros = [':email' => $email];

        if ($ignorarId !== null) {
            $sql .= ' AND id <> :id';
            $parametros[':id'] = $ignorarId;
        }
        $sql .= ' LIMIT 1';

        $stmt = $this->conexao->pdo()->prepare($sql);
        $stmt->execute($parametros);

        return $stmt->fetch() !== false;
    }

    public function existeProntuario(string $prontuario, ?int $ignorarId = null): bool
    {
        $sql = 'SELECT id FROM usuarios WHERE prontuario = :prontuario';
        $parametros = [':prontuario' => $prontuario];

        if ($ignorarId !== null) {
            $sql .= ' AND id <> :id';
            $parametros[':id'] = $ignorarId;
        }
        $sql .= ' LIMIT 1';

        $stmt = $this->conexao->pdo()->prepare($sql);
        $stmt->execute($parametros);

        return $stmt->fetch() !== false;
    }

    public function inserir(Usuario $usuario, string $senhaHash): int
    {
        $stmt = $this->conexao->pdo()->prepare(
            'INSERT INTO usuarios (nome, prontuario, email, senha_hash, perfil, ativo)
             VALUES (:nome, :prontuario, :email, :senha_hash, :perfil, :ativo)'
        );
        $stmt->execute([
            ':nome'     => $usuario->nome,
            ':prontuario' => $usuario->prontuario !== '' ? $usuario->prontuario : null,
            ':email'    => $usuario->email,
            ':senha_hash' => $senhaHash,
            ':perfil'   => $usuario->perfil,
            ':ativo'    => $usuario->ativo ? 1 : 0,
        ]);

        return (int) $this->conexao->pdo()->lastInsertId();
    }

    public function atualizar(Usuario $usuario, ?string $senhaHash = null): bool
    {
        if ($senhaHash !== null) {
            $stmt = $this->conexao->pdo()->prepare(
                'UPDATE usuarios
                 SET nome = :nome, prontuario = :prontuario, email = :email, senha_hash = :senha_hash,
                     perfil = :perfil, ativo = :ativo
                 WHERE id = :id AND excluido_em IS NULL
                 LIMIT 1'
            );
            $stmt->execute([
                ':nome'     => $usuario->nome,
                ':prontuario' => $usuario->prontuario !== '' ? $usuario->prontuario : null,
                ':email'    => $usuario->email,
                ':senha_hash' => $senhaHash,
                ':perfil'   => $usuario->perfil,
                ':ativo'    => $usuario->ativo ? 1 : 0,
                ':id'       => $usuario->id,
            ]);
        } else {
            $stmt = $this->conexao->pdo()->prepare(
                'UPDATE usuarios
                 SET nome = :nome, prontuario = :prontuario, email = :email,
                     perfil = :perfil, ativo = :ativo
                 WHERE id = :id AND excluido_em IS NULL
                 LIMIT 1'
            );
            $stmt->execute([
                ':nome'     => $usuario->nome,
                ':prontuario' => $usuario->prontuario !== '' ? $usuario->prontuario : null,
                ':email'    => $usuario->email,
                ':perfil'   => $usuario->perfil,
                ':ativo'    => $usuario->ativo ? 1 : 0,
                ':id'       => $usuario->id,
            ]);
        }

        return $stmt->rowCount() > 0;
    }

    public function excluirLogico(int $id): bool
    {
        $stmt = $this->conexao->pdo()->prepare(
            'UPDATE usuarios SET excluido_em = NOW(), ativo = 0 WHERE id = :id AND excluido_em IS NULL LIMIT 1'
        );
        $stmt->execute([':id' => $id]);

        return $stmt->rowCount() > 0;
    }

    public function listarComuns(): array
    {
        $stmt = $this->conexao->pdo()->query(
            'SELECT id, nome, prontuario, email, perfil, ativo, excluido_em, criado_em, atualizado_em
             FROM usuarios
             WHERE excluido_em IS NULL
             ORDER BY nome ASC, id ASC'
        );

        $usuarios = [];
        foreach ($stmt->fetchAll() as $linha) {
            $usuarios[] = $this->montarUsuario($linha);
        }

        return $usuarios;
    }

    public function situacao(int $id): ?array
    {
        $stmt = $this->conexao->pdo()->prepare(
            'SELECT perfil, ativo, excluido_em FROM usuarios WHERE id = :id LIMIT 1'
        );
        $stmt->execute([':id' => $id]);
        $usuario = $stmt->fetch();

        if ($usuario === false) {
            return null;
        }

        return [
            'perfil'  => (string) $usuario['perfil'],
            'ativo'   => (int) $usuario['ativo'] === 1,
            'excluido' => $usuario['excluido_em'] !== null,
        ];
    }

    private function montarUsuario(array $linha): Usuario
    {
        return new Usuario(
            id:           (int) ($linha['id'] ?? 0),
            nome:         (string) ($linha['nome'] ?? ''),
            prontuario:   ($linha['prontuario'] ?? null) !== null ? (string) $linha['prontuario'] : null,
            email:        (string) ($linha['email'] ?? ''),
            senhaHash:    (string) ($linha['senha_hash'] ?? ''),
            perfil:       (string) ($linha['perfil'] ?? 'comum'),
            ativo:        (int) ($linha['ativo'] ?? 1) === 1,
            excluidoEm:   ($linha['excluido_em'] ?? null) !== null ? (string) $linha['excluido_em'] : null,
            criadoEm:     ($linha['criado_em'] ?? null) !== null ? (string) $linha['criado_em'] : null,
            atualizadoEm: ($linha['atualizado_em'] ?? null) !== null ? (string) $linha['atualizado_em'] : null,
        );
    }
}
