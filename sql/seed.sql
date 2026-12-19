-- FindIt: dados iniciais (categorias, contas e itens de demonstraÃ§Ã£o).
-- ReexecutÃ¡vel: categorias/usuÃ¡rios usam ON DUPLICATE KEY; itens sÃ³ sÃ£o inseridos se o nome nÃ£o existir.

USE `FindIt`;

INSERT INTO categorias (nome, slug) VALUES
  ('Mochila', 'mochila'),
  ('EletrÃ´nico', 'eletronico'),
  ('Documento', 'documento'),
  ('Chave', 'chave'),
  ('Roupa', 'roupa'),
  ('Outro', 'outro')
ON DUPLICATE KEY UPDATE nome = VALUES(nome);

-- Senha local/demo de todas as contas abaixo: FindIt@2026.
-- Hash gerado com password_hash; nunca guardar senha em texto puro.
INSERT INTO usuarios (nome, prontuario, email, senha_hash, perfil, ativo) VALUES
  ('Secretaria', NULL, 'secretaria@ifsp.edu.br', '$2y$10$syjVJvuipzFgHe7pQH6Hzuir1tE1yLRPHu90b6QgeRszZnma8UcVK', 'admin', 1),
  ('JoÃ£o Aluno', 'GU3077578', 'joao@aluno.ifsp.edu.br', '$2y$10$mhHDs5X5ixd4FijocgOtReJhD//48RaldG.zG5J7SB.H7XN7bfIiW', 'comum', 1),
  ('Maria Professora', 'GU1234567', 'maria@ifsp.edu.br', '$2y$10$mhHDs5X5ixd4FijocgOtReJhD//48RaldG.zG5J7SB.H7XN7bfIiW', 'comum', 1)
ON DUPLICATE KEY UPDATE
  nome = VALUES(nome),
  prontuario = VALUES(prontuario),
  senha_hash = VALUES(senha_hash),
  perfil = VALUES(perfil),
  ativo = VALUES(ativo);

INSERT INTO itens (categoria_id, nome, descricao, local_encontrado, data_encontrado, status, foto)
SELECT (SELECT id FROM categorias WHERE slug = 'mochila'), 'Mochila preta com caderno', 'Mochila preta de tecido, tamanho mÃ©dio, com caderno azul e estojo no bolso da frente.', 'Biblioteca, 2Âº andar', '2026-05-12', 'disponivel', 'assets/img/itens/mochila.svg'
WHERE NOT EXISTS (SELECT 1 FROM itens WHERE nome = 'Mochila preta com caderno');

INSERT INTO itens (categoria_id, nome, descricao, local_encontrado, data_encontrado, status, foto)
SELECT (SELECT id FROM categorias WHERE slug = 'chave'), 'Chave com chaveiro azul', 'Chave prata com chaveiro de tecido azul e pequeno pingente circular.', 'Bloco B, corredor', '2026-05-10', 'disponivel', 'assets/img/itens/chave.svg'
WHERE NOT EXISTS (SELECT 1 FROM itens WHERE nome = 'Chave com chaveiro azul');

INSERT INTO itens (categoria_id, nome, descricao, local_encontrado, data_encontrado, status, foto)
SELECT (SELECT id FROM categorias WHERE slug = 'documento'), 'CartÃ£o de identificaÃ§Ã£o', 'CartÃ£o de identificaÃ§Ã£o institucional com foto e nome parcialmente ilegÃ­vel.', 'Secretaria', '2026-05-08', 'devolvido', 'assets/img/itens/documento.svg'
WHERE NOT EXISTS (SELECT 1 FROM itens WHERE nome = 'CartÃ£o de identificaÃ§Ã£o');

INSERT INTO itens (categoria_id, nome, descricao, local_encontrado, data_encontrado, status, foto)
SELECT (SELECT id FROM categorias WHERE slug = 'eletronico'), 'Fone de ouvido preto', 'Fone de ouvido preto sobre-orelha, com cabo e pequena marca na lateral.', 'LaboratÃ³rio 2', '2026-05-07', 'disponivel', 'assets/img/itens/fone.svg'
WHERE NOT EXISTS (SELECT 1 FROM itens WHERE nome = 'Fone de ouvido preto');

INSERT INTO itens (categoria_id, nome, descricao, local_encontrado, data_encontrado, status, foto)
SELECT (SELECT id FROM categorias WHERE slug = 'outro'), 'Garrafa tÃ©rmica azul', 'Garrafa tÃ©rmica azul de 500 ml, sem identificaÃ§Ã£o externa.', 'RefeitÃ³rio', '2026-05-09', 'disponivel', 'assets/img/itens/garrafa.svg'
WHERE NOT EXISTS (SELECT 1 FROM itens WHERE nome = 'Garrafa tÃ©rmica azul');

INSERT INTO itens (categoria_id, nome, descricao, local_encontrado, data_encontrado, status, foto)
SELECT (SELECT id FROM categorias WHERE slug = 'roupa'), 'Casaco cinza', 'Casaco cinza de manga longa, tamanho mÃ©dio, encontrado dobrado sobre uma cadeira.', 'AuditÃ³rio', '2026-05-06', 'devolvido', 'assets/img/itens/casaco.svg'
WHERE NOT EXISTS (SELECT 1 FROM itens WHERE nome = 'Casaco cinza');

INSERT INTO itens (categoria_id, nome, descricao, local_encontrado, data_encontrado, status, foto)
SELECT (SELECT id FROM categorias WHERE slug = 'documento'), 'Caderno universitÃ¡rio', 'Caderno universitÃ¡rio azul com anotaÃ§Ãµes e aproximadamente 40 folhas.', 'Sala 104', '2026-05-05', 'disponivel', 'assets/img/itens/caderno.svg'
WHERE NOT EXISTS (SELECT 1 FROM itens WHERE nome = 'Caderno universitÃ¡rio');

INSERT INTO itens (categoria_id, nome, descricao, local_encontrado, data_encontrado, status, foto)
SELECT (SELECT id FROM categorias WHERE slug = 'eletronico'), 'Calculadora cientÃ­fica', 'Calculadora cientÃ­fica preta, modelo portÃ¡til, com capa protetora.', 'LaboratÃ³rio 1', '2026-05-04', 'disponivel', 'assets/img/itens/calculadora.svg'
WHERE NOT EXISTS (SELECT 1 FROM itens WHERE nome = 'Calculadora cientÃ­fica');

INSERT INTO itens (categoria_id, nome, descricao, local_encontrado, data_encontrado, status, foto)
SELECT (SELECT id FROM categorias WHERE slug = 'mochila'), 'Mochila cinza pequena', 'Mochila cinza pequena com alÃ§a simples e bolso frontal.', 'PraÃ§a central', '2026-05-03', 'devolvido', 'assets/img/itens/mochila.svg'
WHERE NOT EXISTS (SELECT 1 FROM itens WHERE nome = 'Mochila cinza pequena');

INSERT INTO itens (categoria_id, nome, descricao, local_encontrado, data_encontrado, status, foto)
SELECT (SELECT id FROM categorias WHERE slug = 'chave'), 'Chave de cadeado', 'Chave pequena prateada para cadeado, sem etiqueta identificadora.', 'GinÃ¡sio', '2026-05-02', 'disponivel', 'assets/img/itens/chave.svg'
WHERE NOT EXISTS (SELECT 1 FROM itens WHERE nome = 'Chave de cadeado');

INSERT INTO itens (categoria_id, nome, descricao, local_encontrado, data_encontrado, status, foto)
SELECT (SELECT id FROM categorias WHERE slug = 'roupa'), 'Camiseta branca', 'Camiseta branca de manga curta, tamanho G, sem estampa.', 'VestiÃ¡rio', '2026-05-01', 'disponivel', 'assets/img/itens/camiseta.svg'
WHERE NOT EXISTS (SELECT 1 FROM itens WHERE nome = 'Camiseta branca');

INSERT INTO itens (categoria_id, nome, descricao, local_encontrado, data_encontrado, status, foto)
SELECT (SELECT id FROM categorias WHERE slug = 'eletronico'), 'Pen drive 16GB', 'Pen drive preto de 16 GB com tampa destacÃ¡vel.', 'Biblioteca', '2026-04-30', 'devolvido', 'assets/img/itens/pendrive.svg'
WHERE NOT EXISTS (SELECT 1 FROM itens WHERE nome = 'Pen drive 16GB');

INSERT INTO itens (categoria_id, nome, descricao, local_encontrado, data_encontrado, status, foto)
SELECT (SELECT id FROM categorias WHERE slug = 'outro'), 'Guarda-chuva preto', 'Guarda-chuva preto dobrÃ¡vel com pequeno defeito na ponta.', 'Entrada principal', '2026-04-29', 'disponivel', 'assets/img/itens/guarda-chuva.svg'
WHERE NOT EXISTS (SELECT 1 FROM itens WHERE nome = 'Guarda-chuva preto');

INSERT INTO itens (categoria_id, nome, descricao, local_encontrado, data_encontrado, status, foto)
SELECT (SELECT id FROM categorias WHERE slug = 'documento'), 'CrachÃ¡ funcional', 'CrachÃ¡ funcional com foto e logotipo da instituiÃ§Ã£o.', 'Bloco G', '2026-04-28', 'disponivel', 'assets/img/itens/cracha.svg'
WHERE NOT EXISTS (SELECT 1 FROM itens WHERE nome = 'CrachÃ¡ funcional');

INSERT INTO itens (categoria_id, nome, descricao, local_encontrado, data_encontrado, status, foto)
SELECT (SELECT id FROM categorias WHERE slug = 'roupa'), 'BonÃ© azul', 'BonÃ© azul com aba curta e ajuste traseiro.', 'Quadras', '2026-04-27', 'devolvido', 'assets/img/itens/bone.svg'
WHERE NOT EXISTS (SELECT 1 FROM itens WHERE nome = 'BonÃ© azul');

INSERT INTO itens (categoria_id, nome, descricao, local_encontrado, data_encontrado, status, foto)
SELECT (SELECT id FROM categorias WHERE slug = 'outro'), 'Ã“culos de grau preto', 'Ã“culos de grau com armaÃ§Ã£o preta, encontrados em estojo escuro, sem identificaÃ§Ã£o.', 'AuditÃ³rio', '2026-05-01', 'disponivel', 'assets/img/itens/oculos.svg'
WHERE NOT EXISTS (SELECT 1 FROM itens WHERE nome = 'Ã“culos de grau preto');