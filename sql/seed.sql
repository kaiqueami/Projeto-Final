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
ON DUPLICATE KEY UPDATE
  nome = VALUES(nome),
  slug = VALUES(slug);

-- Senha de demonstração para todas as contas: FindIt@2026
-- Hash gerado com password_hash('FindIt@2026', PASSWORD_DEFAULT).
INSERT INTO usuarios (nome, prontuario, email, senha_hash, perfil, ativo) VALUES
  ('Secretaria', NULL, 'secretaria@ifsp.edu.br', '$2y$10$mhHDs5X5ixd4FijocgOtReJhD//48RaldG.zG5J7SB.H7XN7bfIiW', 'admin', 1),
  ('João Aluno', 'GU3077578', 'joao@aluno.ifsp.edu.br', '$2y$10$mhHDs5X5ixd4FijocgOtReJhD//48RaldG.zG5J7SB.H7XN7bfIiW', 'comum', 1)
ON DUPLICATE KEY UPDATE
  nome = VALUES(nome),
  prontuario = VALUES(prontuario),
  senha_hash = VALUES(senha_hash),
  perfil = VALUES(perfil),
  ativo = VALUES(ativo);

-- Itens de demonstração (imagens ilustrativas locais em assets/img/itens/).
INSERT INTO itens (categoria_id, nome, descricao, local_encontrado, data_encontrado, status, foto)
SELECT (SELECT id FROM categorias WHERE slug = 'mochila'), 'Mochila preta com caderno', 'Mochila preta de tecido, tamanho médio, com caderno azul e estojo no bolso da frente.', 'Biblioteca, 2º andar', '2026-05-12', 'disponivel', 'assets/img/itens/mochila.svg'
WHERE NOT EXISTS (SELECT 1 FROM itens WHERE nome = 'Mochila preta com caderno');

INSERT INTO itens (categoria_id, nome, descricao, local_encontrado, data_encontrado, status, foto)
SELECT (SELECT id FROM categorias WHERE slug = 'chave'), 'Chave com chaveiro azul', 'Chave única com chaveiro azul de borracha, sem identificação de nome.', 'Bloco B, corredor', '2026-05-10', 'disponivel', 'assets/img/itens/chave.svg'
WHERE NOT EXISTS (SELECT 1 FROM itens WHERE nome = 'Chave com chaveiro azul');

INSERT INTO itens (categoria_id, nome, descricao, local_encontrado, data_encontrado, status, foto)
SELECT (SELECT id FROM categorias WHERE slug = 'documento'), 'Cartão de identificação', 'Cartão de identificação institucional com foto e nome parcialmente ilegível.', 'Secretaria', '2026-05-08', 'devolvido', 'assets/img/itens/documento.svg'
WHERE NOT EXISTS (SELECT 1 FROM itens WHERE nome = 'Cartão de identificação');

INSERT INTO itens (categoria_id, nome, descricao, local_encontrado, data_encontrado, status, foto)
SELECT (SELECT id FROM categorias WHERE slug = 'eletronico'), 'Fone de ouvido preto', 'Fone de ouvido preto sobre-orelha, com cabo e pequena marca na lateral.', 'Laboratório 2', '2026-05-07', 'disponivel', 'assets/img/itens/fone.svg'
WHERE NOT EXISTS (SELECT 1 FROM itens WHERE nome = 'Fone de ouvido preto');

INSERT INTO itens (categoria_id, nome, descricao, local_encontrado, data_encontrado, status, foto)
SELECT (SELECT id FROM categorias WHERE slug = 'outro'), 'Garrafa térmica verde', 'Garrafa térmica de metal verde, capacidade aproximada de 500 ml.', 'Refeitório', '2026-05-06', 'disponivel', 'assets/img/itens/garrafa.svg'
WHERE NOT EXISTS (SELECT 1 FROM itens WHERE nome = 'Garrafa térmica verde');

INSERT INTO itens (categoria_id, nome, descricao, local_encontrado, data_encontrado, status, foto)
SELECT (SELECT id FROM categorias WHERE slug = 'roupa'), 'Casaco cinza', 'Casaco cinza tamanho M, com zíper e bolso frontal.', 'Auditório', '2026-05-05', 'disponivel', 'assets/img/itens/casaco.svg'
WHERE NOT EXISTS (SELECT 1 FROM itens WHERE nome = 'Casaco cinza');

INSERT INTO itens (categoria_id, nome, descricao, local_encontrado, data_encontrado, status, foto)
SELECT (SELECT id FROM categorias WHERE slug = 'documento'), 'Caderno universitário', 'Caderno universitário de capa azul, 10 matérias, com nome apagado na capa.', 'Sala 203', '2026-05-04', 'disponivel', 'assets/img/itens/caderno.svg'
WHERE NOT EXISTS (SELECT 1 FROM itens WHERE nome = 'Caderno universitário');

INSERT INTO itens (categoria_id, nome, descricao, local_encontrado, data_encontrado, status, foto)
SELECT (SELECT id FROM categorias WHERE slug = 'eletronico'), 'Calculadora científica', 'Calculadora científica preta com tampa, sem nome aparente.', 'Laboratório 1', '2026-05-03', 'disponivel', 'assets/img/itens/calculadora.svg'
WHERE NOT EXISTS (SELECT 1 FROM itens WHERE nome = 'Calculadora científica');

INSERT INTO itens (categoria_id, nome, descricao, local_encontrado, data_encontrado, status, foto)
SELECT (SELECT id FROM categorias WHERE slug = 'mochila'), 'Mochila azul pequena', 'Mochila azul pequena de lona, sem conteúdo visível.', 'Pátio central', '2026-05-02', 'disponivel', 'assets/img/itens/mochila.svg'
WHERE NOT EXISTS (SELECT 1 FROM itens WHERE nome = 'Mochila azul pequena');

INSERT INTO itens (categoria_id, nome, descricao, local_encontrado, data_encontrado, status, foto)
SELECT (SELECT id FROM categorias WHERE slug = 'chave'), 'Chave de cadeado', 'Chave pequena prateada, aparenta ser de cadeado.', 'Vestiário', '2026-05-01', 'disponivel', 'assets/img/itens/chave.svg'
WHERE NOT EXISTS (SELECT 1 FROM itens WHERE nome = 'Chave de cadeado');

INSERT INTO itens (categoria_id, nome, descricao, local_encontrado, data_encontrado, status, foto)
SELECT (SELECT id FROM categorias WHERE slug = 'roupa'), 'Camiseta branca', 'Camiseta branca tamanho G, dobrada, sem estampa.', 'Quadra', '2026-04-30', 'disponivel', 'assets/img/itens/camiseta.svg'
WHERE NOT EXISTS (SELECT 1 FROM itens WHERE nome = 'Camiseta branca');

INSERT INTO itens (categoria_id, nome, descricao, local_encontrado, data_encontrado, status, foto)
SELECT (SELECT id FROM categorias WHERE slug = 'eletronico'), 'Pen drive 16GB', 'Pen drive preto de 16 GB, sem etiqueta.', 'Laboratório de informática', '2026-04-29', 'disponivel', 'assets/img/itens/pendrive.svg'
WHERE NOT EXISTS (SELECT 1 FROM itens WHERE nome = 'Pen drive 16GB');

INSERT INTO itens (categoria_id, nome, descricao, local_encontrado, data_encontrado, status, foto)
SELECT (SELECT id FROM categorias WHERE slug = 'outro'), 'Guarda-chuva preto', 'Guarda-chuva preto dobrável, cabo emborrachado.', 'Portaria', '2026-04-28', 'disponivel', 'assets/img/itens/guarda-chuva.svg'
WHERE NOT EXISTS (SELECT 1 FROM itens WHERE nome = 'Guarda-chuva preto');

INSERT INTO itens (categoria_id, nome, descricao, local_encontrado, data_encontrado, status, foto)
SELECT (SELECT id FROM categorias WHERE slug = 'documento'), 'Crachá funcional', 'Crachá com cordão azul, nome parcialmente visível.', 'Bloco G', '2026-04-27', 'disponivel', 'assets/img/itens/cracha.svg'
WHERE NOT EXISTS (SELECT 1 FROM itens WHERE nome = 'Crachá funcional');

INSERT INTO itens (categoria_id, nome, descricao, local_encontrado, data_encontrado, status, foto)
SELECT (SELECT id FROM categorias WHERE slug = 'roupa'), 'Boné azul', 'Boné azul marinho com aba curva.', 'Quadras', '2026-04-26', 'disponivel', 'assets/img/itens/bone.svg'
WHERE NOT EXISTS (SELECT 1 FROM itens WHERE nome = 'Boné azul');

INSERT INTO itens (categoria_id, nome, descricao, local_encontrado, data_encontrado, status, foto)
SELECT (SELECT id FROM categorias WHERE slug = 'outro'), 'Óculos de grau preto', 'Óculos de grau com armação preta, encontrados em estojo escuro, sem identificação.', 'Auditório', '2026-04-25', 'disponivel', 'assets/img/itens/oculos.svg'
WHERE NOT EXISTS (SELECT 1 FROM itens WHERE nome = 'Óculos de grau preto');
