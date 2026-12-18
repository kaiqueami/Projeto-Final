# PLANO.md — Plano de execução do MVP

> Este plano detalha **como** construir o que está definido no `PRODUCT.md`.
> Regras de trabalho (tecnologias, convenções, segredos e testes) estão no `AGENTS.md`.
> Escopo fechado: F1 a F5. Nada além disso entra no MVP.

---

## Como usar este plano

1. Trabalhe **uma tarefa por vez**, na ordem das fases.
2. Cada tarefa tem um **critério de pronto** concreto. Só marque `[x]` quando o critério passar no teste manual.
3. Se uma tarefa parecer grande, ela deve ser quebrada — não implemente "de uma vez".
4. As decisões D1–D9 já estão confirmadas na tabela abaixo; consulte-as antes de codar.
5. Ao final de cada fase, faça um commit pequeno e rode o roteiro de testes do `AGENTS.md`.

---

## Decisões do projeto (confirmadas em 13/12/2026)

O `PRODUCT.md` não define estes pontos. Estas são as definições fechadas para o MVP.

| # | Decisão | Definição |
|---|---------|-----------|
| D1 | Domínio de e-mail institucional | `ifsp.edu.br` — aceitar `@ifsp.edu.br` e subdomínios como `@aluno.ifsp.edu.br` (validação por sufixo, no servidor) |
| D2 | Categorias | Mochila, Eletrônico, Documento, Chave, Roupa, Outro (slugs `mochila`, `eletronico`, `documento`, `chave`, `roupa`, `outro`) |
| D3 | Item devolvido | Continua visível no mural com selo **"Devolvido"**; o admin pode alternar de volta para **"Disponível"** |
| D4 | Contato fixo da secretaria | `Secretaria — Bloco G, CAE, sala 38 · (11) 8888-8888 · secretaria@ifsp.edu.br · Seg à Sex, 7h–18h` |
| D5 | Itens por página | 12 |
| D6 | Ordem padrão da lista | Mais recentes primeiro (`criado_em DESC`) |
| D7 | Foto | Obrigatória no cadastro; JPG, PNG ou WEBP até 2 MB |
| D8 | Seed da secretaria | `secretaria@ifsp.edu.br` / senha `FindIt@2026` (somente ambiente local/demo). É a **única** conta com perfil `admin`; o cadastro recusa esse e-mail e cria apenas usuários comuns. |
| D9 | Redefinição de senha pelo admin | Admin define uma senha temporária e comunica presencialmente; sem tela de troca obrigatória (fora do escopo) |
| D10 | Exceção de CDN (autorizada em 18/12/2026) | `includes/header.php` carrega Tailwind CSS (`@tailwindcss/browser`) e FlyonUI via jsDelivr. Uso autorizado pelo usuário; fora dessa autorização, o `AGENTS.md` proíbe CDNs de terceiros. |

> **D1 — regra de validação (opção B):** no cadastro, separar a parte após o `@` e aceitar somente se for exatamente `ifsp.edu.br` **ou** terminar em `.ifsp.edu.br` (comparação case-insensitive). Assim, `joao@ifsp.edu.br` ✅, `joao@aluno.ifsp.edu.br` ✅, `joao@gmail.com` ❌ e `joao@fakeifsp.edu.br` ❌. A validação é sempre no servidor; o `pattern` do HTML é apenas ajuda visual.

---

## Estrutura de arquivos proposta (simples, para iniciante)

Sem framework, sem roteador, sem pastas `public/`. **Cada página é um arquivo `.php` na raiz** ou em `admin/`, e tudo que se repete fica em `includes/`.

```text
FindIt/
├── index.php              # Mural: lista paginada + filtro por categoria (F2/F3)
├── item.php               # Detalhe do item (F4) — recebe ?id=
├── login.php              # Login (F1)
├── cadastro.php           # Cadastro de usuário comum (F1)
├── logout.php             # Encerra a sessão (F1)
│
├── admin/
│   ├── itens.php          # Lista administrativa dos itens (F5)
│   ├── item-form.php      # Formulário único de cadastrar/editar item (F5)
│   ├── item-salvar.php    # Processa o formulário (POST) (F5)
│   ├── item-excluir.php   # Exclui item via POST (F5)
│   ├── item-status.php    # Marca como devolvido/disponível via POST (F5)
│   └── usuarios.php       # Lista usuários + redefinir senha (F5)
│
├── includes/
│   ├── config.example.php # Modelo de configuração (VERSIONADO, sem segredos)
│   ├── config.php         # Configuração real (NÃO versionado: domínio, contato, BD)
│   ├── conexao.php        # Cria a conexão PDO
│   ├── auth.php           # exigirLogin(), exigirAdmin(), usuarioAtual()
│   ├── funcoes.php        # e(), redirecionar(), mensagens flash, paginação, upload
│   ├── header.php         # <head>, CSS, menu, mensagens de erro/sucesso
│   └── footer.php         # Rodapé e fechamento do HTML
│
├── assets/
│   ├── css/estilo.css     # Estilo único do site
│   ├── js/app.js          # JS mínimo (confirmação de exclusão, prévia da foto)
│   └── img/sem-foto.png   # Imagem padrão quando o item não tem foto
│
├── uploads/               # Fotos enviadas (NÃO versionado, sem execução de scripts)
│   └── .htaccess          # Bloqueia execução de PHP nesta pasta
│
├── sql/
│   ├── schema.sql         # CREATE TABLEs
│   └── seed.sql           # Categorias + usuário secretaria + itens de exemplo
│
├── .gitignore
├── PRODUCT.md             # Escopo do produto
├── PLANO.md               # Este arquivo
├── AGENTS.md              # Regras de trabalho
└── index.php              # (já existe, vazio — será o mural)
```

**Por que assim:** um iniciante consegue abrir qualquer página e ver o HTML, o PHP e a consulta SQL no mesmo arquivo, sem precisar entender roteamento. A repetição (conexão, login, header) fica em `includes/` para não duplicar.

---

## Fase 0 — Preparação (ambiente e repositório)

- [x] **T0.1 — Conferir o ambiente**
  Rodar `C:\xampp\php\php.exe -v` e abrir `http://localhost/FindIt/` no navegador.
  **Pronto quando:** PHP 8.2 responde na linha de comando e o Apache serve o projeto.
  *Concluído em 13/12/2026: PHP 8.2.12 e `http://localhost/FindIt/` respondendo com HTTP 200.*

- [x] **T0.2 — Criar o banco vazio**
  Criar `findit` no phpMyAdmin com collation `utf8mb4_unicode_ci`.
  **Pronto quando:** o banco aparece no phpMyAdmin sem tabelas.
  *Concluído em 13/12/2026: banco `findit` criado com charset `utf8mb4` / collation `utf8mb4_unicode_ci`, 0 tabelas.*

- [x] **T0.3 — Remover segredo do Git**
  Revogar o token que está na URL do remote, trocar o remote para `https://github.com/kaiqueami/Projeto-Final.git` e configurar credencial (Git Credential Manager ou SSH).
  **Pronto quando:** `git remote -v` não exibe token e `git push` funciona pedindo credencial.
  *Concluído em 13/12/2026: token revogado no GitHub, remote limpo, cache do GCM encerrado e histórico do PowerShell sem o token.*

- [x] **T0.4 — Criar `.gitignore`**
  Ignorar `includes/config.php`, `uploads/*` (menos `.htaccess`), `.env`, `*.log`, `.DS_Store`, `Thumbs.db`.
  **Pronto quando:** criar `includes/config.php` não faz o arquivo aparecer em `git status`.
  *Concluído em 13/12/2026: validado com `git check-ignore` (config.php e uploads ignorados; `sql/` e `uploads/.htaccess` versionáveis).*

- [x] **T0.5 — Registrar decisões do projeto**
  Preencher D1–D9 na tabela acima.
  **Pronto quando:** nenhuma linha da tabela está "a definir".
  *Concluído em 13/12/2026: D1–D9 confirmadas.*

---

## Fase 1 — Base do projeto e banco de dados

- [x] **T1.1 — `sql/schema.sql`**
  Criar as tabelas `usuarios`, `categorias` e `itens` com chaves estrangeiras.
  **Pronto quando:** executar o script no phpMyAdmin cria as 3 tabelas sem erro.

- [x] **T1.2 — `sql/seed.sql`**
  Inserir categorias (D2) e o usuário secretaria com senha gerada por `password_hash`.
  **Pronto quando:** `SELECT` mostra as categorias e 1 usuário com perfil `admin`.

- [x] **T1.3 — `includes/config.example.php` e `config.php`**
  Copiar o exemplo, preencher credenciais locais e o domínio institucional.
  **Pronto quando:** `include` do arquivo não gera erro e `config.php` não aparece no Git.

- [x] **T1.4 — `includes/conexao.php`**
  Abrir PDO com `ERRMODE_EXCEPTION` e `charset=utf8mb4`.
  **Pronto quando:** uma página de teste simples executa `SELECT 1` sem erro.

- [x] **T1.5 — `includes/funcoes.php`**
  `e()` (escape), `redirecionar()`, mensagens flash (sucesso/erro).
  **Pronto quando:** um teste local exibe `e('<b>x</b>')` como texto escapado.

- [x] **T1.6 — `includes/header.php` e `footer.php`**
  HTML base, CSS e menu condicional (visitante / usuário / admin).
  **Pronto quando:** uma página vazia usando os dois includes abre sem erro de HTML.

- [x] **T1.7 — `assets/css/estilo.css` inicial**
  Layout do mural em cards responsivos, formulários e mensagens.
  **Pronto quando:** página de teste fica legível em celular (largura 375 px) e desktop.

---

## Fase 2 — F1: autenticação e controle de acesso

- [x] **T2.1 — `includes/auth.php`**
  `exigirLogin()`, `exigirAdmin()`, `usuarioAtual()`, `estaLogado()`.
  **Pronto quando:** acessar uma página protegida sem sessão redireciona para `login.php`.

- [x] **T2.2 — `cadastro.php` (formulário)**
  Campos nome, e-mail, senha e confirmação; exibe erros sem perder o que foi digitado.
  **Pronto quando:** enviar campos vazios mostra mensagens de validação e não grava nada.

- [x] **T2.3 — `cadastro.php` (processamento)**
  Validar domínio institucional no servidor, e-mail único e senha mínima; recusar o e-mail reservado da secretaria (D8); gravar com `password_hash` e perfil `comum`.
  **Pronto quando:** e-mail fora do domínio, e-mail repetido e e-mail da secretaria são recusados; e-mail válido cria usuário comum com senha criptografada.

- [x] **T2.4 — `login.php` (formulário + processamento)**
  `password_verify`, `session_regenerate_id`, mensagem de erro genérica.
  **Pronto quando:** senha errada não loga; senha certa cria sessão e entra no mural.

- [x] **T2.5 — Retorno à página original**
  Guardar a URL pedida antes do login e voltar a ela depois.
  **Pronto quando:** abrir `item.php?id=1` deslogado → login → cair no item 1.

- [x] **T2.6 — `logout.php`**
  `session_destroy` + redirecionamento ao login.
  **Pronto quando:** após logout, o "voltar" do navegador não acessa página protegida.

- [x] **T2.7 — Revisão de F1**
  Rodar os casos de teste de acesso do `AGENTS.md`.
  **Pronto quando:** todos os casos de F1 passam e nenhuma página protegida abre sem sessão.

---

## Fase 3 — F2: mural paginado

- [x] **T3.1 — Consulta paginada**
  Buscar itens com categoria e total de registros, `LIMIT/OFFSET` (12 por página, D5/D6).
  **Pronto quando:** com 13+ itens de teste, a página 1 mostra 12 e existe link para a página 2.

- [x] **T3.2 — Cards no `index.php`**
  Foto (ou imagem padrão), título, categoria, local, data e status.
  **Pronto quando:** cada item do banco aparece exatamente uma vez na lista, com dados corretos.

- [x] **T3.3 — Navegação de paginação**
  Anterior/próxima e número da página; preservar filtro na URL.
  **Pronto quando:** `?pagina=2` mostra os itens restantes e não permite `pagina=0` nem negativa.

- [x] **T3.4 — Estado vazio**
  Mensagem amigável quando não há itens.
  **Pronto quando:** banco com 0 itens mostra a mensagem, sem erro de PHP.

---

## Fase 4 — F4: detalhe do item

- [x] **T4.1 — `item.php`**
  Buscar por `id` com prepared statement; 404 amigável se não existir.
  **Pronto quando:** `item.php?id=1` abre o item; `item.php?id=9999` mostra "Item não encontrado"; `item.php?id=abc` não quebra.

- [x] **T4.2 — Conteúdo do detalhe**
  Foto ampliada, descrição, categoria, local, data, status e contato da secretaria (D4).
  **Pronto quando:** todos os campos visíveis na listagem aparecem também no detalhe e o contato é o configurado.

---

## Fase 5 — F3: filtro por categoria

- [x] **T5.1 — Filtro no `index.php`**
  Links/select de categorias com `?categoria=slug`, combinado à paginação.
  **Pronto quando:** filtrar por "Chave" lista só chaves e o total de páginas acompanha o filtro.

- [x] **T5.2 — Categoria inexistente**
  Ignorar ou avisar quando o slug não existe.
  **Pronto quando:** `?categoria=xyz` não gera erro de SQL nem lista itens indevidos.

- [x] **T5.3 — Preservar filtro**
  Paginação e link do card mantêm o contexto de volta.
  **Pronto quando:** ir para a página 2 de um filtro mantém o filtro ativo.

---

## Fase 6 — F5: CRUD de itens + redefinir senha (admin)

- [x] **T6.1 — Bloqueio de `admin/`**
  Todas as páginas de `admin/` chamam `exigirAdmin()`, que verifica o perfil
  `admin` da sessão (somente `secretaria@ifsp.edu.br`), nunca o domínio do e-mail.
  **Pronto quando:** qualquer usuário comum, mesmo com e-mail `@ifsp.edu.br` ou
  `@aluno.ifsp.edu.br`, recebe 403/redirecionamento ao abrir qualquer URL de `admin/`.

- [x] **T6.2 — Lista administrativa**
  Tabela com todos os itens e ações (editar, excluir, status).
  **Pronto quando:** admin vê todos os itens, inclusive devolvidos.

- [x] **T6.3 — Cadastrar item com upload**
  Validar campos, tamanho/tipo real da imagem, gerar nome aleatório e salvar em `uploads/`.
  **Pronto quando:** item válido aparece no mural; arquivo `.php` renomeado para `.jpg` é recusado.

- [x] **T6.4 — Editar item**
  Reaproveitar o formulário, mantendo foto atual se nenhuma nova for enviada.
  **Pronto quando:** editar título/local reflete no mural e no detalhe; sem nova foto, a antiga permanece.

- [x] **T6.5 — Excluir item (exclusão lógica)**
  Somente via POST com confirmação; marcar `excluido_em` (não apagar o registro nem remover a foto do disco), para permitir reparo caso o objeto seja entregue para a pessoa errada.
  **Pronto quando:** item excluído some do mural/detalhe público e não aparece na lista admin por padrão; o registro permanece no banco com `excluido_em` preenchido e a foto permanece em `uploads/` (sem restauração no MVP).

- [x] **T6.6 — Marcar como devolvido**
  POST que alterna o status conforme D3.
  **Pronto quando:** o selo/estado muda na lista e no detalhe.

- [x] **T6.7 — Redefinir senha de usuário**
  `admin/usuarios.php` lista usuários comuns e permite definir senha temporária.
  **Pronto quando:** senha antiga deixa de funcionar e a nova loga o usuário; admin não consegue redefinir senha de outro admin por essa tela.

---

## Fase 7 — Acabamento e entrega

- [x] **T7.1 — Revisão de segurança**
  Checklist do `AGENTS.md`: prepared statements, CSRF, escape de saída, autorização no servidor.
  **Pronto quando:** checklist inteiro revisado e anotado no commit.

- [x] **T7.2 — Revisão de UX**
  Mensagens de erro/sucesso, títulos de página, foco e navegação por teclado.
  **Pronto quando:** fluxo completo (cadastro → login → listar → filtrar → detalhe → admin) roda sem mensagem técnica na tela.

- [x] **T7.3 — Massa de teste**
  `seed.sql` com 15+ itens variados e 2 usuários comuns.
  **Pronto quando:** é possível demonstrar paginação, filtro e estado vazio trocando só o banco.

- [ ] **T7.4 — README de execução**
  Passo a passo: copiar `config.example.php`, importar `schema.sql` e `seed.sql`, acessar `http://localhost/FindIt/`.
  **Pronto quando:** alguém que nunca viu o projeto consegue rodar seguindo só o README.

---

## Definição de pronto (global)

Uma tarefa está concluída quando:

1. O critério de pronto foi verificado manualmente no navegador.
2. `C:\xampp\php\php.exe -l arquivo.php` não acusa erro de sintaxe.
3. Nenhum segredo, upload ou dado sensível aparece em `git status`.
4. Os casos de teste da funcionalidade no `AGENTS.md` passam.
5. O commit é pequeno, com mensagem no padrão definido no `AGENTS.md`.

## Ordem resumida

```text
Fase 0 (ambiente/segredos)
   └─ Fase 1 (banco + includes + layout)
        └─ F2 F1 (auth)  ──►  Fase 3 F2 (mural)  ──►  Fase 4 F4 (detalhe)
                                   └─  Fase 5 F3 (filtro)
                                        └─  Fase 6 F5 (admin)
                                             └─  Fase 7 (entrega)
```
