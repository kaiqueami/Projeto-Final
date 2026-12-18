-- FindIt: dados iniciais (categorias, contas e itens de demonstração).
-- Reexecutável: categorias/usuários usam ON DUPLICATE KEY; itens só são inseridos se o nome não existir.

USE `FindIt`;

INSERT INTO categorias (nome, slug) VALUES
  ('Mochila', 'mochila'),
  ('Eletrônico', 'eletronico'),
  ('Documento', 'documento'),
  ('Chave', 'chave'),
  ('Roupa', 'roupa'),
  ('Outro', 'outro')
ON DUPLICATE KEY UPDATE nome = VALUES(nome);

-- Senha local/demo de todas as contas abaixo: FindIt@2026.
-- Hash gerado com password_hash; nunca guardar senha em texto puro.
INSERT INTO usuarios (nome, prontuario, email, senha_hash, perfil, ativo) VALUES
  ('Secretaria', NULL, 'secretaria@ifsp.edu.br', '$2y$10$syjVJvuipzFgHe7pQH6Hzuir1tE1yLRPHu90b6QgeRszZnma8UcVK', 'admin', 1),
  ('João Aluno', 'GU3077578', 'joao@aluno.ifsp.edu.br', '$2y$10$mhHDs5X5ixd4FijocgOtReJhD//48RaldG.zG5J7SB.H7XN7bfIiW', 'comum', 1),
  ('Maria Professora', 'GU1234567', 'maria@ifsp.edu.br', '$2y$10$mhHDs5X5ixd4FijocgOtReJhD//48RaldG.zG5J7SB.H7XN7bfIiW', 'comum', 1)
ON DUPLICATE KEY UPDATE
  nome = VALUES(nome),
  prontuario = VALUES(prontuario),
  senha_hash = VALUES(senha_hash),
  perfil = VALUES(perfil),
  ativo = VALUES(ativo);

INSERT INTO itens (categoria_id, nome, descricao, local_encontrado, data_encontrado, status, foto)
SELECT (SELECT id FROM categorias WHERE slug = 'mochila'), 'Mochila preta com caderno', 'Mochila preta de tecido, tamanho médio, com caderno azul e estojo no bolso da frente.', 'Biblioteca, 2º andar', '2026-05-12', 'disponivel', 'sem-foto.png'
WHERE NOT EXISTS (SELECT 1 FROM itens WHERE nome = 'Mochila preta com caderno');

INSERT INTO itens (categoria_id, nome, descricao, local_encontrado, data_encontrado, status, foto)
SELECT (SELECT id FROM categorias WHERE slug = 'chave'), 'Chave com chaveiro azul', 'Chave prata com chaveiro de tecido azul e pequeno pingente circular.', 'Bloco B, corredor', '2026-05-10', 'disponivel', 'sem-foto.png'
WHERE NOT EXISTS (SELECT 1 FROM itens WHERE nome = 'Chave com chaveiro azul');

INSERT INTO itens (categoria_id, nome, descricao, local_encontrado, data_encontrado, status, foto)
SELECT (SELECT id FROM categorias WHERE slug = 'documento'), 'Cartão de identificação', 'Cartão de identificação institucional com foto e nome parcialmente ilegível.', 'Secretaria', '2026-05-08', 'devolvido', 'sem-foto.png'
WHERE NOT EXISTS (SELECT 1 FROM itens WHERE nome = 'Cartão de identificação');

INSERT INTO itens (categoria_id, nome, descricao, local_encontrado, data_encontrado, status, foto)
SELECT (SELECT id FROM categorias WHERE slug = 'eletronico'), 'Fone de ouvido preto', 'Fone de ouvido preto sobre-orelha, com cabo e pequena marca na lateral.', 'Laboratório 2', '2026-05-07', 'disponivel', 'sem-foto.png'
WHERE NOT EXISTS (SELECT 1 FROM itens WHERE nome = 'Fone de ouvido preto');

INSERT INTO itens (categoria_id, nome, descricao, local_encontrado, data_encontrado, status, foto)
SELECT (SELECT id FROM categorias WHERE slug = 'outro'), 'Garrafa térmica azul', 'Garrafa térmica azul de 500 ml, sem identificação externa.', 'Refeitório', '2026-05-09', 'disponivel', 'sem-foto.png'
WHERE NOT EXISTS (SELECT 1 FROM itens WHERE nome = 'Garrafa térmica azul');

INSERT INTO itens (categoria_id, nome, descricao, local_encontrado, data_encontrado, status, foto)
SELECT (SELECT id FROM categorias WHERE slug = 'roupa'), 'Casaco cinza', 'Casaco cinza de manga longa, tamanho médio, encontrado dobrado sobre uma cadeira.', 'Auditório', '2026-05-06', 'devolvido', 'sem-foto.png'
WHERE NOT EXISTS (SELECT 1 FROM itens WHERE nome = 'Casaco cinza');

INSERT INTO itens (categoria_id, nome, descricao, local_encontrado, data_encontrado, status, foto)
SELECT (SELECT id FROM categorias WHERE slug = 'documento'), 'Caderno universitário', 'Caderno universitário azul com anotações e aproximadamente 40 folhas.', 'Sala 104', '2026-05-05', 'disponivel', 'sem-foto.png'
WHERE NOT EXISTS (SELECT 1 FROM itens WHERE nome = 'Caderno universitário');

INSERT INTO itens (categoria_id, nome, descricao, local_encontrado, data_encontrado, status, foto)
SELECT (SELECT id FROM categorias WHERE slug = 'eletronico'), 'Calculadora científica', 'Calculadora científica preta, modelo portátil, com capa protetora.', 'Laboratório 1', '2026-05-04', 'disponivel', 'sem-foto.png'
WHERE NOT EXISTS (SELECT 1 FROM itens WHERE nome = 'Calculadora científica');

INSERT INTO itens (categoria_id, nome, descricao, local_encontrado, data_encontrado, status, foto)
SELECT (SELECT id FROM categorias WHERE slug = 'mochila'), 'Mochila cinza pequena', 'Mochila cinza pequena com alça simples e bolso frontal.', 'Praça central', '2026-05-03', 'devolvido', 'sem-foto.png'
WHERE NOT EXISTS (SELECT 1 FROM itens WHERE nome = 'Mochila cinza pequena');

INSERT INTO itens (categoria_id, nome, descricao, local_encontrado, data_encontrado, status, foto)
SELECT (SELECT id FROM categorias WHERE slug = 'chave'), 'Chave de cadeado', 'Chave pequena prateada para cadeado, sem etiqueta identificadora.', 'Ginásio', '2026-05-02', 'disponivel', 'sem-foto.png'
WHERE NOT EXISTS (SELECT 1 FROM itens WHERE nome = 'Chave de cadeado');

INSERT INTO itens (categoria_id, nome, descricao, local_encontrado, data_encontrado, status, foto)
SELECT (SELECT id FROM categorias WHERE slug = 'roupa'), 'Camiseta branca', 'Camiseta branca de manga curta, tamanho G, sem estampa.', 'Vestiário', '2026-05-01', 'disponivel', 'sem-foto.png'
WHERE NOT EXISTS (SELECT 1 FROM itens WHERE nome = 'Camiseta branca');

INSERT INTO itens (categoria_id, nome, descricao, local_encontrado, data_encontrado, status, foto)
SELECT (SELECT id FROM categorias WHERE slug = 'eletronico'), 'Pen drive 16GB', 'Pen drive preto de 16 GB com tampa destacável.', 'Biblioteca', '2026-04-30', 'devolvido', 'sem-foto.png'
WHERE NOT EXISTS (SELECT 1 FROM itens WHERE nome = 'Pen drive 16GB');

INSERT INTO itens (categoria_id, nome, descricao, local_encontrado, data_encontrado, status, foto)
SELECT (SELECT id FROM categorias WHERE slug = 'outro'), 'Guarda-chuva preto', 'Guarda-chuva preto dobrável com pequeno defeito na ponta.', 'Entrada principal', '2026-04-29', 'disponivel', 'sem-foto.png'
WHERE NOT EXISTS (SELECT 1 FROM itens WHERE nome = 'Guarda-chuva preto');

INSERT INTO itens (categoria_id, nome, descricao, local_encontrado, data_encontrado, status, foto)
SELECT (SELECT id FROM categorias WHERE slug = 'documento'), 'Crachá funcional', 'Crachá funcional com foto e logotipo da instituição.', 'Bloco G', '2026-04-28', 'disponivel', 'sem-foto.png'
WHERE NOT EXISTS (SELECT 1 FROM itens WHERE nome = 'Crachá funcional');

INSERT INTO itens (categoria_id, nome, descricao, local_encontrado, data_encontrado, status, foto)
SELECT (SELECT id FROM categorias WHERE slug = 'roupa'), 'Boné azul', 'Boné azul com aba curta e ajuste traseiro.', 'Quadras', '2026-04-27', 'devolvido', 'sem-foto.png'
WHERE NOT EXISTS (SELECT 1 FROM itens WHERE nome = 'Boné azul');

-- Item de teste B5: o título com <script> deve aparecer como texto, nunca executado.
INSERT INTO itens (categoria_id, nome, descricao, local_encontrado, data_encontrado, status, foto)
SELECT (SELECT id FROM categorias WHERE slug = 'outro'), '<script>alert(1)</script>', 'Item usado para conferir o escape de HTML no mural e no detalhe.', 'Auditório', '2026-05-01', 'disponivel', 'sem-foto.png'
WHERE NOT EXISTS (SELECT 1 FROM itens WHERE nome = '<script>alert(1)</script>');
