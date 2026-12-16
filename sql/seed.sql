-- FindIt: dados iniciais (categorias e conta administradora de demonstração).

USE `FindIt`;

INSERT INTO categorias (nome, slug) VALUES
  ('Mochila', 'mochila'),
  ('Eletrônico', 'eletronico'),
  ('Documento', 'documento'),
  ('Chave', 'chave'),
  ('Roupa', 'roupa'),
  ('Outro', 'outro')
ON DUPLICATE KEY UPDATE nome = VALUES(nome);

-- Senha: FindIt026 (hash gerado com password_hash; nunca guardar em texto puro).
INSERT INTO usuarios (nome, email, senha_hash, perfil) VALUES
  ('Administrador', 'admin@findit.com.br', '$2y$10$/GIqHmja.k9UxeJhvu6JxuUoo77YMo4KmtDuJZOpdnU6M5Y/7s7aa', 'admin')
ON DUPLICATE KEY UPDATE
  nome = VALUES(nome),
  senha_hash = VALUES(senha_hash),
  perfil = 'admin';
