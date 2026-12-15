# AGENTS.md — Regras de trabalho do projeto FindIt

> Leia junto com `PRODUCT.md` (o que construir) e `PLANO.md` (em que ordem).
> Em caso de conflito: `PRODUCT.md` define escopo, `AGENTS.md` define como trabalhar.

---

## 1. Escopo

- Implementar **somente F1 a F5** do `PRODUCT.md`.
- **Não** criar recursos extras (chat, notificações, e-mail, API, tema escuro, exportação, etc.) sem pedido explícito.
- **Não** alterar `PRODUCT.md` nem este arquivo sem combinar antes.
- Trabalhar **uma tarefa do `PLANO.md` por vez**, respeitando o critério de pronto.
- Se faltar uma decisão (D1–D9 do `PLANO.md`), perguntar em vez de inventar.

---

## 2. Tecnologias permitidas

| Área | Permitido |
|------|-----------|
| Back-end | PHP 8.2 puro (procedural), sem framework |
| Banco | MySQL/MariaDB via **PDO** |
| Front-end | HTML5, CSS3, JavaScript puro (Vanilla) |
| Sessão | `$_SESSION` nativa |
| Ambiente | XAMPP local (`C:\xampp`), navegador |
| Editor/CLI | VS Code e terminal do PowerShell |

**Proibido sem autorização:**

- Frameworks (Laravel, Symfony, CodeIgniter), Composer e bibliotecas externas.
- Bootstrap, Tailwind, jQuery, React, Vue, CDNs de terceiros.
- ORMs, geradores de código, Docker, Node.js no projeto.
- `mysqli` misturado com PDO (escolha: **PDO** em todo o projeto).
- `extract()`, `eval()`, variáveis globais como `global $conn` espalhadas.
- "Lembrar de mim", cookies de login persistente, JWT.

**Observação:** se uma tarefa parecer exigir algo fora dessa lista, parar e perguntar.

---

## 3. Estrutura e convenções de código

### 3.1 Organização

- A estrutura está definida no `PLANO.md` — não criar pastas novas sem necessidade.
- **Uma página = um arquivo `.php`**. Sem roteador, sem `?page=`.
- Toda página que precisa de banco inclui `includes/conexao.php`.
- Toda página protegida inclui `includes/auth.php` e chama a função de exigência **antes de qualquer saída HTML**.
- Todo HTML usa `includes/header.php` e `includes/footer.php`.
- Processamento de formulário fica no **topo do mesmo arquivo** da página (POST → redirect → GET), nunca em arquivo separado, exceto os `*-salvar.php`/`*-excluir.php` de `admin/`.

### 3.2 PHP

- `declare(strict_types=1);` no topo dos arquivos novos (quando não houver HTML antes).
- Arquivos de lógica puros **não fecham** `?>` no final.
- Nomes de funções e variáveis em **camelCase** (`usuarioAtual`, `$totalItens`); nomes de arquivos em **kebab-case** (`item-form.php`).
- Comentários e mensagens de interface em **português**; código sem comentário óbvio.
- Não repetir código: conexão, sessão, escape e mensagens ficam em `includes/`.
- **Toda consulta SQL** com dados do usuário usa prepared statement (`prepare` + `execute`) com parâmetros nomeados.
- Nenhum erro de PHP pode aparecer para o usuário: usar `try/catch` nas operações de banco e mensagem amigável.
- Sempre `require_once` para includes (evita inclusão dupla).

### 3.3 Banco de dados

- Tabelas em minúsculas e plural: `usuarios`, `categorias`, `itens`.
- Colunas em `snake_case`: `nome`, `email`, `senha_hash`, `categoria_id`, `data_encontrado`, `criado_em`.
- Toda tabela tem `id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY`.
- Datas e horários: `DATETIME` / `DATE`, sem string solta.
- Charset `utf8mb4` / collation `utf8mb4_unicode_ci`; engine `InnoDB`.
- Chaves estrangeiras com `ON DELETE RESTRICT` (não apagar categoria/item em cascata sem decisão).
- Senhas sempre em `senha_hash` (nunca coluna `senha`).
- Schema e seed vivem em `sql/` e devem poder ser executados do zero.

### 3.4 HTML, CSS e JS

- HTML semântico (`header`, `main`, `nav`, `section`, `article`), idioma `pt-BR`.
- CSS em `assets/css/estilo.css`; sem estilo inline, exceto caso justificado.
- Layout responsivo primeiro para celular (mínimo testado: 375 px).
- JS em `assets/js/app.js`, sem dependências (Vanilla JS). Pode ser usado em todas as páginas para melhorar interação/UX (validação de formulários no cliente, filtros, prévia de imagem, confirmações, feedback visual), desde que:
  - a funcionalidade continue operando sem JS quando possível (progressive enhancement);
  - **não substitua** validação, autorização, CSRF e regras de negócio no servidor;
  - não adicione bibliotecas/CDNs de JS de terceiros (além das já previstas no protótipo);
  - mantenha acessibilidade (`aria-invalid`, `aria-live`, foco, teclado).
- Formulários com `label` associado, `required` onde couber e validação **também no servidor**.
- Toda saída dinâmica no HTML passa por `e()` (`htmlspecialchars`).

---

## 4. Segurança obrigatória

Checklist que vale para toda entrega:

- [ ] **SQL** — 100% prepared statements; nenhuma concatenação de variável em SQL.
- [ ] **Senhas** — `password_hash()` ao gravar e `password_verify()` ao logar; nunca exibir senha.
- [ ] **Sessão** — `session_start()` antes de qualquer saída; `session_regenerate_id(true)` no login; logout com `session_destroy()`.
- [ ] **Autorização no servidor** — `exigirLogin()` em páginas comuns e `exigirAdmin()` em `admin/`. Esconder botão no HTML não é proteção.
- [ ] **CSRF** — todo POST (cadastro, login, editar, excluir, status, redefinir senha) com token em sessão e validação no servidor.
- [ ] **XSS** — toda saída dinâmica escapada com `e()`.
- [ ] **E-mail institucional** — validado **no servidor** no cadastro, comparando o domínio configurado (não confiar em `pattern` do HTML).
- [ ] **Upload** — validar tamanho (≤ 2 MB), extensão e MIME real (`finfo`), gerar nome aleatório, salvar só em `uploads/` e bloquear execução nessa pasta (`.htaccess`).
- [ ] **IDs de URL** — validar como inteiro positivo; item inexistente gera 404 amigável.
- [ ] **Mensagens de erro** — login não revela se o erro foi e-mail ou senha.
- [ ] **Redirecionamentos** — destino sempre interno e conhecido (nunca URL da query string crua).
- [ ] **Configuração** — `display_errors` desligado em apresentação; em desenvolvimento pode ligar, mas sem mostrar credenciais.

---

## 5. Cuidados com segredos

- **Nunca** commitar: senhas, tokens, chaves, credenciais de banco, `includes/config.php`, arquivos em `uploads/`, dumps do banco com dados reais.
- O modelo `includes/config.example.php` é versionado e contém **valores fictícios**. A cópia real (`config.php`) fica no `.gitignore`.
- O repositório tem um **token do GitHub embutido na URL do remote** (`.git/config`). Ele deve ser **revogado/rotacionado** e removido do remote (ver T0.3 do `PLANO.md`). Tratar como vazado.
- Se um segredo for commitado por engano: **não** apenas apagar no próximo commit — avisar, revogar a credencial e limpar o histórico.
- Não colar credenciais em mensagens, prints, issues ou logs.
- Não logar `$_POST` completo (pode conter senha).
- Antes de cada commit: revisar `git status` e `git diff --stat` procurando arquivos indevidos.

---

## 6. Git

- Branch de trabalho: `main` para o MVP do curso; commits pequenos e frequentes.
- Mensagem no padrão: `tipo: descrição curta` — tipos: `feat`, `fix`, `docs`, `style`, `refactor`, `test`, `chore`.
  Exemplos: `feat: login com validacao de dominio`, `docs: adiciona plano de execucao`, `fix: escape de saida no card do item`.
- Um commit por tarefa concluída do `PLANO.md`, no máximo.
- Nunca usar `git add -A` sem revisar; nunca commitar `config.php`.
- Se o push falhar por credencial, configurar o Git Credential Manager — **não** colocar token na URL.

---

## 7. Procedimento de testes

### 7.1 Antes de cada commit (obrigatório)

1. **Sintaxe PHP** — para cada arquivo alterado:
   ```powershell
   & C:\xampp\php\php.exe -l caminho\do\arquivo.php
   ```
   Resultado esperado: `No syntax errors detected`.

2. **Abrir a página no navegador** com o Apache do XAMPP ligado (`http://localhost/FindIt/...`) e conferir o console (F12) sem erros.

3. **Teste do critério de pronto** da tarefa atual (descrito no `PLANO.md`).

### 7.2 Rodar sem Apache (opcional)

```powershell
& C:\xampp\php\php.exe -S localhost:8000 -t C:\xampp\htdocs\FindIt
```

Depois acessar `http://localhost:8000`.

### 7.3 Reimportar o banco do zero

Preferir phpMyAdmin (Importar `sql/schema.sql` e depois `sql/seed.sql`). Pela linha de comando:

```powershell
Get-Content C:\xampp\htdocs\FindIt\sql\schema.sql | & C:\xampp\mysql\bin\mysql.exe -u root findit
Get-Content C:\xampp\htdocs\FindIt\sql\seed.sql   | & C:\xampp\mysql\bin\mysql.exe -u root findit
```

### 7.4 Casos de teste mínimos por funcionalidade

Executar manualmente e anotar o resultado. Um caso que falha **impede** marcar a tarefa como pronta.

**F1 — Autenticação**

| Caso | Ação | Esperado |
|------|------|----------|
| A1 | Abrir `index.php` deslogado | Redireciona para login |
| A2 | Cadastrar com e-mail fora do domínio | Erro, nada gravado |
| A3 | Cadastrar com e-mail já existente | Erro amigável |
| A4 | Cadastrar senha curta ou confirmação diferente | Erro de validação |
| A5 | Cadastro válido | Usuário criado, senha criptografada no banco |
| A6 | Login com senha errada | Erro genérico, sem sessão |
| A7 | Login correto | Entra no mural |
| A8 | Abrir página protegida deslogado e logar | Volta à página original |
| A9 | Logout e usar "voltar" | Não acessa página protegida |
| A10 | Usuário comum em `admin/` | Bloqueado |
| A11 | POST sem token CSRF | Rejeitado |

**F2 — Mural**

| Caso | Ação | Esperado |
|------|------|----------|
| B1 | 0 itens | Mensagem de estado vazio |
| B2 | 13 itens | Página 1 com 12, link para página 2 |
| B3 | `?pagina=0`, `-1`, `abc` | Cai na página 1, sem erro |
| B4 | Item com e sem foto | Foto correta ou imagem padrão |
| B5 | Item com `<script>` no título (via seed) | Texto aparece literal, não executa |

**F4 — Detalhe**

| Caso | Ação | Esperado |
|------|------|----------|
| C1 | `item.php?id=1` | Detalhe completo |
| C2 | `item.php?id=9999` | "Não encontrado" |
| C3 | `item.php?id=1'` | Sem erro SQL |

**F3 — Filtro**

| Caso | Ação | Esperado |
|------|------|----------|
| D1 | Filtrar categoria existente | Só itens da categoria |
| D2 | Paginar com filtro | Filtro preservado |
| D3 | Categoria inexistente | Sem erro e sem itens indevidos |

**F5 — Admin**

| Caso | Ação | Esperado |
|------|------|----------|
| E1 | Cadastrar item sem foto | Erro de validação |
| E2 | Enviar `.php` renomeado para `.jpg` | Upload recusado |
| E3 | Enviar imagem > 2 MB | Upload recusado |
| E4 | Cadastro válido | Aparece no mural imediatamente |
| E5 | Editar sem trocar foto | Foto antiga mantida |
| E6 | Excluir item | Some do mural e foto removida de `uploads/` |
| E7 | Marcar devolvido | Estado muda na lista e no detalhe |
| E8 | Redefinir senha de usuário comum | Senha antiga falha, nova funciona |
| E9 | Acessar `admin/item-excluir.php` via GET | Não exclui (só POST) |

**Transversais (sempre)**

| Caso | Ação | Esperado |
|------|------|----------|
| X1 | Desligar MySQL e abrir o mural | Mensagem amigável, sem stack trace |
| X2 | Ver código-fonte da página | Sem credenciais, caminhos internos ou erros |
| X3 | `git status` | Sem `config.php`, sem `uploads/` |

---

## 8. O que o agente NÃO deve fazer

- Implementar mais de uma tarefa do `PLANO.md` por vez.
- Criar arquivos fora da estrutura aprovada.
- Instalar dependências, alterar stack ou adicionar CDN.
- Commitar segredos, uploads ou dumps.
- "Consertar" a spec por conta própria: dúvida vira pergunta.
- Deixar `var_dump`, `print_r`, `die()` ou credenciais no código entregue.
- Marcar tarefa como pronta sem executar o caso de teste correspondente.
