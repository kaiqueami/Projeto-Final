# NAVEGACAO.md — Telas e fluxo de navegação (MVP FindIt)

> Documento derivado de `PRODUCT.md` (F1–F5), `PLANO.md` (tarefas e decisões D1–D9)
> e `AGENTS.md` (convenções e segurança). O desenho visual das telas está em
> `DESIGN.md`.
>
> **Escopo fechado:** apenas F1 a F5. Nada de chat, notificações, e-mail, API,
> tema escuro, exportação ou recuperação de senha por e-mail.

---

## 1. Como ler este documento

- **Tela:** página `.php` que o usuário vê.
- **Ação:** arquivo que só processa `POST` e redireciona (sem interface própria).
- **Estado:** situação momentânea da tela (carregando, vazio, sucesso, erro).
- **Flash:** mensagem guardada na sessão e exibida uma única vez após um
  redirecionamento.
- Todas as telas são renderizadas no servidor (PHP). Não há SPA, AJAX ou
  skeleton. O estado de **carregamento** é o intervalo entre o envio do
  formulário e a recarga da página; o navegador sinaliza o envio nativamente.
  Para não ampliar o escopo do `assets/js/app.js` (permitido apenas para
  confirmação de exclusão e prévia de imagem), **não haverá spinner nem troca
  de texto do botão** no MVP.
- Datas são exibidas como `dd/mm/aaaa`. Valores dinâmicos sempre passam por
  `e()` (escape de HTML).

---

## 2. Princípios de navegação

1. **Login obrigatório:** nenhuma tela de conteúdo abre sem sessão. Visitante é
   enviado ao login e retorna à página pedida depois de entrar.
2. **URLs previsíveis:** uma página = um arquivo. Filtro e paginação ficam na
   query string (`?categoria=slug&pagina=2`).
3. **Uma ação principal por tela:** o botão primário é único; ações destrutivas
   ficam visualmente separadas e pedem confirmação.
4. **Mobile primeiro:** o layout nasce para 375 px e cresce para tablet e
   desktop. Nenhuma informação essencial depende de hover.
5. **Feedback sempre:** toda ação termina em sucesso, erro ou estado vazio
   explicado. Nada de tela em branco ou mensagem técnica.
6. **Sem becos sem saída:** toda tela tem caminho de volta (menu, "Voltar ao
   mural" ou "Cancelar").
7. **Autorização no servidor:** esconder um link não protege nada. As páginas de
   `admin/` chamam `exigirAdmin()` antes de qualquer HTML.

---

## 3. Mapa de telas e URLs

### 3.1 Telas

| # | Tela | Arquivo / URL | Acesso | Parâmetros | Vai para |
|---|------|---------------|--------|------------|----------|
| 1 | Login | `login.php` | Sem sessão (logado volta ao mural) | — | `index.php` ou página de intenção |
| 2 | Cadastro | `cadastro.php` | Sem sessão (logado volta ao mural) | — | `login.php` |
| 3 | Logout | `logout.php` | Logado | — | `login.php` |
| 4 | Mural | `index.php` | Logado | `categoria` (slug), `pagina` (inteiro ≥ 1) | `item.php` |
| 5 | Detalhe do item | `item.php` | Logado | `id` (inteiro > 0), `categoria` e `pagina` (contexto de volta) | `index.php` |
| 6 | Admin — Itens | `admin/itens.php` | Admin | — | `admin/item-form.php`, ações POST |
| 7 | Admin — Formulário | `admin/item-form.php` | Admin | `id` (opcional; ausente = cadastrar) | `admin/itens.php` |
| 8 | Admin — Usuários | `admin/usuarios.php` | Admin | — | própria página (POST no topo) |

### 3.2 Ações sem tela (POST + redirect)

| Ação | Arquivo | Método | Sucesso | Falha |
|------|---------|--------|---------|-------|
| Salvar item (criar/editar) | `admin/item-salvar.php` | POST | `admin/itens.php` + flash | volta ao formulário com erros |
| Excluir item | `admin/item-excluir.php` | POST | `admin/itens.php` + flash | `admin/itens.php` + flash |
| Alternar status | `admin/item-status.php` | POST | `admin/itens.php` + flash | `admin/itens.php` + flash |
| Sair | `logout.php` | GET | `login.php` + flash | — |

> Acesso por `GET` às ações de escrita é recusado: redireciona para
> `admin/itens.php` com a mensagem **"Ação inválida."** (caso E9 do `AGENTS.md`).

### 3.3 Menu principal

| Sessão | Itens do menu |
|--------|---------------|
| Visitante | `FindIt` (link para `login.php`) · **Entrar** · **Criar conta** |
| Usuário comum | `FindIt` (link para `index.php`) · **Mural** · **Sair** |
| Secretaria (admin) | `FindIt` · **Mural** · **Administração** · **Sair** |

- O item da página atual recebe `aria-current="page"` e destaque visual.
- O menu não usa "hambúrguer": os links quebram linha em telas estreitas.
- O rodapé mostra `FindIt — Mural de objetos achados do campus` e nada mais.

### 3.4 Matriz de permissões

| Rota | Visitante | Usuário comum | Secretaria (admin) |
|------|-----------|---------------|--------------------|
| `login.php`, `cadastro.php` | ✅ | ↩️ redireciona ao mural | ↩️ redireciona ao mural |
| `index.php`, `item.php` | ↩️ login + retorno | ✅ | ✅ |
| `admin/*` | ↩️ login + retorno | ↩️ mural + flash "Acesso restrito à secretaria." | ✅ |
| `logout.php` | ↩️ login | ✅ | ✅ |

### 3.5 Conta da secretaria (regra de acesso)

- A **única** conta com perfil `admin` é `secretaria@ifsp.edu.br`, criada no
  seed (D8/T1.2). Nenhuma outra conta é promovida a admin pelo cadastro ou
  pela redefinição de senha.
- `cadastro.php` cria sempre usuário comum e **recusa** o e-mail reservado da
  secretaria; a validação de domínio (D1) continua valendo para os demais.
- `exigirAdmin()` verifica o **perfil salvo na sessão/banco**, não o domínio do
  e-mail. Ter `@ifsp.edu.br` ou `@aluno.ifsp.edu.br` garante apenas acesso ao
  mural.
- `admin/usuarios.php` lista e redefine senha somente de usuários comuns; a
  conta da secretaria nunca aparece na lista.
- Esconder **Administração** do menu é cortesia visual; o bloqueio real é o
  `exigirAdmin()` no servidor.

---

## 4. Fluxo principal de navegação

### 4.1 Visão geral

```text
                       ┌──────────────┐
        visita ───────►│  login.php   │◄──────────── logout.php
                       └──────┬───────┘
                              │ Entrar
                              ▼
                       ┌──────────────┐   filtrar/paginar   ┌──────────────┐
                       │  index.php   │────────────────────►│  index.php   │
                       │   (Mural)    │                     │  ?categoria= │
                       └──────┬───────┘                     └──────────────┘
                              │ abre card
                              ▼
                       ┌──────────────┐
                       │   item.php   │──► Voltar ao mural (mantém filtro/página)
                       └──────────────┘

       Secretaria (admin), a partir do menu "Administração":

       admin/itens.php ──► admin/item-form.php ──► item-salvar.php ──┐
            ▲   │                                                     │
            │   ├──► item-excluir.php (POST) ─────────────────────────┤
            │   ├──► item-status.php  (POST) ─────────────────────────┤
            │   └──► admin/usuarios.php (POST no topo) ───────────────┤
            └──────────────────── flash + redirect ◄─────────────────┘
```

### 4.2 Fluxo A — visitante abre uma página protegida

1. Visitante acessa `index.php` ou `item.php?id=1`.
2. `exigirLogin()` grava a URL interna pedida na sessão (`url_intencao`) e
   redireciona para `login.php` com o aviso **"Faça login para continuar."**
3. Visitante entra com e-mail e senha válidos.
4. Sistema valida, regenera a sessão e redireciona para a URL guardada.
5. Se a URL guardada for de `admin/` e o usuário não for admin, vai para
   `index.php` com **"Acesso restrito à secretaria."**

**Regra de segurança:** a URL de retorno é sempre um caminho interno conhecido
(whitelist), nunca uma URL crua da query string.

### 4.3 Fluxo B — primeiro acesso (cadastro)

1. Em `login.php`, o visitante toca em **Criar conta**.
2. Preenche nome, e-mail institucional, senha e confirmação.
3. Se houver erro, a página recarrega com as mensagens e mantém nome/e-mail
   digitados (senhas sempre em branco).
4. Cadastro válido grava a senha com `password_hash()` e redireciona para
   `login.php` com **"Conta criada com sucesso. Faça login para continuar."**
5. O usuário entra e cai no mural.

> O MVP **não** faz login automático após o cadastro.

### 4.4 Fluxo C — consulta do mural

1. Usuário logado cai em `index.php` (12 itens por página, mais recentes
   primeiro — D5/D6).
2. Pode filtrar por categoria: **Todas**, Mochila, Eletrônico, Documento,
   Chave, Roupa, Outro (D2).
3. Pode paginar com **Anterior / Próxima / números**, preservando o filtro na
   URL.
4. Toca no nome/foto de um card e abre `item.php?id=N` com o contexto
   `&categoria=slug&pagina=N`.
5. No detalhe, vê foto ampliada, descrição, categoria, local, data, status e o
   contato fixo da secretaria (D4).
6. **Voltar ao mural** reconstrói `index.php` com o mesmo filtro e página.
7. Se o item já foi devolvido, o selo **"Devolvido"** aparece na lista e no
   detalhe.

### 4.5 Fluxo D — secretaria cadastra um item

1. Admin entra e escolhe **Administração** no menu.
2. Em `admin/itens.php`, toca em **Novo item**.
3. Preenche nome, categoria, local, data, descrição e envia a foto (obrigatória
   no cadastro — D7).
4. **Cadastrar item** envia o `POST` para `item-salvar.php`.
5. Sucesso: grava o item, salva a foto com nome aleatório em `uploads/` e volta
   para `admin/itens.php` com **"Item cadastrado com sucesso."**
6. O item já aparece no mural imediatamente.

### 4.6 Fluxo E — editar, mudar status e excluir

- **Editar:** `admin/itens.php` → **Editar** → `admin/item-form.php?id=N`
  (foto atual visível; nova foto é opcional) → **Salvar alterações**.
- **Status:** botão **Marcar como devolvido** ou **Marcar como disponível**
  (POST) → muda o selo na lista, no detalhe e no mural (D3).
- **Excluir:** botão **Excluir** (POST) → confirmação nativa do navegador →
  remove o registro e a foto de `uploads/`.
- Toda ação volta para `admin/itens.php` com flash de sucesso ou erro.

### 4.7 Fluxo F — redefinir senha de usuário comum

1. Admin acessa **Administração → Usuários** (`admin/usuarios.php`).
2. Escolhe o usuário comum na lista, digita a senha temporária e confirma.
3. **Redefinir senha** processa no topo da própria página.
4. Sucesso: **"Senha redefinida. Comunique a nova senha presencialmente."**
5. A senha antiga deixa de funcionar e a nova entra normalmente.

> A tela lista **somente usuários comuns**. O servidor recusa redefinir a senha
> de outro admin (D9 e T6.7). Não há envio de e-mail.

### 4.8 Fluxo G — logout e sessão expirada

- **Sair** (`logout.php`) destrói a sessão e volta ao login com
  **"Você saiu da sua conta."**
- Sessão expirada em qualquer página protegida: redireciona ao login com
  **"Faça login para continuar."**
- O botão "voltar" do navegador não reabre conteúdo protegido (cache + nova
  checagem de sessão no servidor).

### 4.9 Caminhos de erro

| Situação | Onde | Comportamento |
|----------|------|---------------|
| Item inexistente ou `id` inválido | `item.php` | HTTP 404 + tela **"Item não encontrado"** com botão **Voltar ao mural** |
| Categoria inexistente | `index.php` | Ignora o filtro, mostra todos e avisa **"Categoria não encontrada. Mostrando todos os itens."** |
| Página inválida (`0`, `-1`, `abc`) | `index.php` | Normaliza para a página 1, sem erro |
| POST sem CSRF | qualquer ação | Ação não processada; redireciona com flash **"Sessão expirada. Recarregue a página e tente novamente."** |
| GET em ação de escrita | `admin/item-*.php` | Redireciona para a lista com **"Ação inválida."** |
| Usuário comum em `admin/` | `exigirAdmin()` | Redireciona ao mural com **"Acesso restrito à secretaria."** |
| Banco indisponível | qualquer tela de dados | HTTP 500 + mensagem amigável na própria página; detalhe só no log |
| Erro de validação | formulários | Página recarrega com erros por campo e dados preservados |

---

## 5. Telas em detalhe

### 5.1 Login — `login.php`

**Objetivo:** autenticar usuário comum ou secretaria.
**Acesso:** visitante. Quem já está logado é redirecionado ao mural.

**Campos**

| Campo | Tipo | Obrigatório | Regras e ajuda |
|-------|------|-------------|----------------|
| E-mail | `email` | Sim | `autocomplete="username"`, `inputmode="email"`; validado no servidor |
| Senha | `password` | Sim | `autocomplete="current-password"`; nunca exibida |
| `csrf_token` | `hidden` | Sim | Gerado na sessão e validado no POST |

**Botões e links**

- **Entrar** — botão primário, largura total no celular.
- **Criar conta** — link secundário abaixo do botão.
- Sem "Esqueci minha senha" (fora do escopo).

**Mensagens**

| Situação | Tipo | Texto |
|----------|------|-------|
| Campos vazios | Erro inline | "Informe e-mail e senha." |
| Credenciais inválidas | Erro genérico | "E-mail ou senha inválidos." (não revela qual campo) |
| Sessão expirada / CSRF | Erro | "Sessão expirada. Recarregue a página e tente novamente." |
| Vindo de página protegida | Aviso | "Faça login para continuar." |
| Logout | Sucesso | "Você saiu da sua conta." |
| Falha de banco | Erro | "Não foi possível entrar agora. Tente novamente em instantes." |

**Estados**

| Estado | Comportamento |
|--------|---------------|
| Carregando | Envio síncrono; o navegador aguarda a resposta. Sem spinner. |
| Lista vazia | Não se aplica. |
| Sucesso | Redireciona ao mural (ou à página de intenção) após `session_regenerate_id(true)`. |
| Erro | Permanece na tela, mantém o e-mail digitado e limpa a senha; foco no primeiro erro. |

**Navegação:** `Criar conta` → `cadastro.php`; sucesso → `index.php` / intenção;
logout → esta tela.

---

### 5.2 Cadastro — `cadastro.php`

**Objetivo:** criar conta de usuário comum com e-mail institucional.
**Acesso:** visitante. Logado é redirecionado ao mural.

**Campos**

| Campo | Tipo | Obrigatório | Regras e ajuda |
|-------|------|-------------|----------------|
| Nome | `text` | Sim | Até 100 caracteres; `autocomplete="name"` |
| E-mail institucional | `email` | Sim | Sufixo `ifsp.edu.br` ou `.ifsp.edu.br` validado **no servidor** (D1) |
| Senha | `password` | Sim | Mínimo de 8 caracteres (premissa — confirmar na T2.3); `autocomplete="new-password"` |
| Confirmar senha | `password` | Sim | Precisa ser igual à senha |
| `csrf_token` | `hidden` | Sim | Validado no POST |

Ajuda sob o e-mail: **"Use seu e-mail @ifsp.edu.br (ou subdomínio, como
@aluno.ifsp.edu.br)."** e **"A conta da secretaria é criada separadamente e não
usa este formulário."**

**Botões e links**

- **Criar conta** — primário, largura total no celular.
- **Já tenho conta: Entrar** — link para `login.php`.

**Mensagens**

| Situação | Tipo | Texto |
|----------|------|-------|
| Nome vazio | Erro inline | "Informe seu nome." |
| E-mail vazio/inválido | Erro inline | "Informe um e-mail institucional válido." |
| Domínio fora do IFSP | Erro inline | "Use um e-mail @ifsp.edu.br (ou subdomínio, como @aluno.ifsp.edu.br)." |
| E-mail da secretaria | Erro inline | "Este e-mail é reservado à secretaria. Use sua conta institucional ou entre como secretaria." |
| E-mail já cadastrado | Erro | "Este e-mail já está cadastrado. Tente entrar." |
| Senha curta | Erro inline | "A senha deve ter no mínimo 8 caracteres." |
| Confirmação diferente | Erro inline | "As senhas não conferem." |
| CSRF inválido | Erro | "Sessão expirada. Recarregue a página e tente novamente." |
| Sucesso | Flash | "Conta criada com sucesso. Faça login para continuar." |
| Falha de banco | Erro | "Não foi possível concluir o cadastro agora. Tente novamente em instantes." |

**Estados**

| Estado | Comportamento |
|--------|---------------|
| Carregando | Envio síncrono; sem spinner. |
| Lista vazia | Não se aplica. |
| Sucesso | Redireciona ao login com flash; não faz login automático. |
| Erro | Recarrega com mensagens, preserva nome/e-mail; senhas em branco. |
| E-mail reservado | Erro no campo de e-mail; nada é gravado e a conta da secretaria não é alterada. |

**Navegação:** `Entrar` → `login.php`.

---

### 5.3 Mural — `index.php`

**Objetivo:** listar objetos achados de forma paginada e filtrável.
**Acesso:** logado.

**Conteúdo e campos de consulta**

- Título **"Objetos achados"** e resumo **"X objetos no mural"** (singular/plural).
- Filtro por categoria: **Todas** + as 6 categorias (D2), em links/chips.
- Cards com: foto (ou `sem-foto.png`), selo de status, nome do objeto,
  categoria, local encontrado e data.
- 12 itens por página (D5), ordenados por `criado_em DESC` (D6).
- Paginação com **Anterior**, números, **Próxima**; preserva `categoria`.

**Botões e links**

- **Todas** / categorias — filtro (links GET).
- **Anterior / 1 / 2 / Próxima** — paginação (links GET); oculta se houver uma
  página só.
- Card inteiro clicável (link no nome/foto) → detalhe.

**Mensagens**

| Situação | Tipo | Texto |
|----------|------|-------|
| Sem nenhum item | Vazio | "Nenhum objeto foi cadastrado ainda." (+ **Cadastrar primeiro item** para admin) |
| Filtro sem resultados | Vazio | "Nenhum item encontrado em [Categoria]." + link **Ver todas as categorias** |
| Categoria inexistente | Aviso | "Categoria não encontrada. Mostrando todos os itens." |
| Item cadastrado/editado/excluído | Flash | Mensagem da ação (ver 5.6 e 5.7) |
| Banco indisponível | Erro | "Não foi possível carregar o mural agora. Tente novamente em instantes." |

**Estados**

| Estado | Comportamento |
|--------|---------------|
| Carregando | Página renderizada de uma vez; imagens com `loading="lazy"` e fundo neutro até carregar. Sem skeleton. |
| Lista vazia | Bloco central com mensagem e ação de saída (limpar filtro ou cadastrar). |
| Sucesso | Cards, filtro ativo e paginação coerentes entre si. |
| Erro | HTTP 500 + mensagem amigável + link **Tentar novamente**; sem stack trace. |

**Navegação:** filtro/página → mesma tela; card → `item.php`.

---

### 5.4 Detalhe do item — `item.php`

**Objetivo:** mostrar todas as informações do objeto e como retirá-lo.
**Acesso:** logado. Parâmetros: `id` (obrigatório), `categoria` e `pagina`
(opcionais, apenas para o link de volta).

**Conteúdo**

- Foto ampliada (ou imagem padrão), com texto alternativo.
- Nome do objeto + selo **Disponível** / **Devolvido** (D3).
- Categoria, local encontrado, data encontrada e descrição completa
  (quebras de linha preservadas).
- Bloco de contato fixo (D4):
  `Secretaria — Bloco G, CAE, sala 38 · (11) 8888-8888 ·
  secretaria@ifsp.edu.br · Seg à Sex, 7h–18h`
- Telefone como link `tel:` e e-mail como `mailto:`.
- Orientação: **"Para retirar, procure a secretaria no horário de atendimento."**
- Se devolvido: aviso **"Este item já foi devolvido."**

**Botões e links**

- **Voltar ao mural** — reconstrói `index.php` com filtro e página de origem.
- Sem botão de edição no detalhe: a edição acontece em `admin/`.

**Mensagens**

| Situação | Tipo | Texto |
|----------|------|-------|
| `id` inválido/inexistente | 404 | "Item não encontrado." + "O item pode ter sido removido ou o endereço está incorreto." |
| Item devolvido | Aviso | "Este item já foi devolvido." |
| Banco indisponível | Erro | "Não foi possível carregar este item agora. Tente novamente em instantes." |

**Estados**

| Estado | Comportamento |
|--------|---------------|
| Carregando | Foto com fundo neutro/placeholder até carregar. |
| Lista vazia | Não se aplica. |
| Sucesso | Conteúdo completo + contato. |
| Erro | 404 amigável ou 500 amigável; sempre com caminho de volta. |

**Navegação:** **Voltar ao mural** → `index.php?categoria=...&pagina=...`
(quando o contexto existir).

---

### 5.5 Logout — `logout.php`

**Objetivo:** encerrar a sessão.
**Acesso:** logado. Não tem interface.
**Comportamento:** `session_destroy()` + redirect para `login.php` com flash
**"Você saiu da sua conta."**
**Erro:** se não houver sessão, apenas redireciona ao login.

---

### 5.6 Admin — Lista de itens — `admin/itens.php`

**Objetivo:** gerenciar todos os itens, inclusive devolvidos.
**Acesso:** admin (`exigirAdmin()`).

**Conteúdo**

- Título **"Itens cadastrados"**, contagem total e botão **Novo item**.
- Tabela (desktop): Foto (miniatura), Nome, Categoria, Local, Data, Status,
  Ações.
- Cards empilhados (celular), com os mesmos dados e rótulos.
- Ordem: `criado_em DESC`. Sem paginação no MVP (T6.2).
- Ações por item: **Editar** (link), **Marcar como devolvido** ou
  **Marcar como disponível** (POST), **Excluir** (POST + confirmação).

**Mensagens**

| Situação | Tipo | Texto |
|----------|------|-------|
| Nenhum item | Vazio | "Nenhum item cadastrado." + **Cadastrar primeiro item** |
| Item cadastrado | Flash | "Item cadastrado com sucesso." |
| Item atualizado | Flash | "Item atualizado com sucesso." |
| Item excluído | Flash | "Item excluído com sucesso." |
| Marcado como devolvido | Flash | "Item marcado como devolvido." |
| Marcado como disponível | Flash | "Item marcado como disponível." |
| Item não encontrado | Erro | "Item não encontrado." |
| Falha ao excluir | Erro | "Não foi possível excluir o item. Tente novamente." |
| Falha ao mudar status | Erro | "Não foi possível alterar o status. Tente novamente." |
| GET em ação de escrita | Erro | "Ação inválida." |
| Banco indisponível | Erro | "Não foi possível carregar a lista agora. Tente novamente em instantes." |

**Estados**

| Estado | Comportamento |
|--------|---------------|
| Carregando | Renderização única; miniaturas com fundo neutro. |
| Lista vazia | Bloco vazio + CTA de cadastro. |
| Sucesso | Lista atualizada + flash no topo. |
| Erro | Flash de erro; lista permanece utilizável. |

**Navegação:** **Novo item** → `item-form.php`; **Editar** →
`item-form.php?id=N`; ações POST → esta tela; menu → mural/usuários.

---

### 5.7 Admin — Formulário de item — `admin/item-form.php`

**Objetivo:** cadastrar um item novo ou editar um existente.
**Acesso:** admin. `id` ausente = cadastro; `id` presente = edição.

**Campos**

| Campo | Tipo | Obrigatório | Regras e ajuda |
|-------|------|-------------|----------------|
| Nome do objeto | `text` | Sim | Até 120 caracteres (premissa) |
| Categoria | `select` | Sim | Opções vindas de `categorias` (D2); placeholder "Selecione…" |
| Local encontrado | `text` | Sim | Até 120 caracteres; ex.: "Bloco B, sala 12" |
| Data encontrada | `date` | Sim | Data válida; exibida como `dd/mm/aaaa` |
| Descrição | `textarea` | Sim | Até 1000 caracteres (premissa); texto completo do detalhe |
| Foto | `file` | Sim no cadastro; opcional na edição | JPG, PNG ou WEBP, até 2 MB; MIME real validado no servidor (D7) |
| `id` | `hidden` | Só na edição | Inteiro positivo |
| `csrf_token` | `hidden` | Sim | Validado no POST |

**Botões e links**

- **Cadastrar item** (novo) ou **Salvar alterações** (edição) — primário.
- **Cancelar** — link de volta para `admin/itens.php`.
- Para trocar a foto, o admin escolhe outro arquivo; não há botão separado de
  remoção no MVP.

**Mensagens**

| Situação | Tipo | Texto |
|----------|------|-------|
| Nome vazio | Erro inline | "Informe o nome do objeto." |
| Categoria não escolhida | Erro inline | "Escolha uma categoria." |
| Local vazio | Erro inline | "Informe onde o objeto foi encontrado." |
| Data vazia/inválida | Erro inline | "Informe uma data válida." |
| Descrição vazia | Erro inline | "Descreva o objeto." |
| Foto ausente no cadastro | Erro inline | "Envie uma foto do objeto." |
| Tipo não permitido | Erro inline | "Envie uma imagem JPG, PNG ou WEBP." |
| Arquivo acima de 2 MB | Erro inline | "A imagem deve ter no máximo 2 MB." |
| Arquivo não é imagem real | Erro inline | "O arquivo enviado não é uma imagem válida." |
| Falha no upload | Erro | "Não foi possível salvar a foto. Tente novamente." |
| CSRF inválido | Erro | "Sessão expirada. Recarregue a página e tente novamente." |
| Sucesso | Flash | "Item cadastrado com sucesso." / "Item atualizado com sucesso." |
| Item inexistente na edição | Flash | "Item não encontrado." + volta à lista |
| Falha de banco | Erro | "Não foi possível salvar o item agora. Tente novamente em instantes." |

**Estados**

| Estado | Comportamento |
|--------|---------------|
| Carregando | Envio síncrono; sem spinner. |
| Lista vazia | Não se aplica (select de categorias precisa ter seed). |
| Sucesso | Redirect PRG para a lista + flash. |
| Erro | Volta ao formulário com erros, valores preservados e foto atual (na edição); arquivo enviado não é reutilizado. |
| Edição | Miniatura da foto atual + texto "Se nenhuma foto for enviada, a atual será mantida." |

**Navegação:** **Cancelar** → lista; sucesso → lista.

**Validação de upload no servidor:** tamanho ≤ 2 MB, extensão permitida, MIME
real via `finfo`, nome aleatório, gravação apenas em `uploads/` (execução
bloqueada por `.htaccess`). A foto antiga é apagada somente após o sucesso da
substituição.

---

### 5.8 Admin — Usuários — `admin/usuarios.php`

**Objetivo:** listar usuários comuns e redefinir senha temporária (D9).
**Acesso:** admin.

**Conteúdo**

- Título **"Usuários"** e explicação curta: **"A senha temporária deve ser
  comunicada presencialmente. Não enviamos e-mail."**
- Formulário no topo da página: **Usuário** (select com usuários comuns),
  **Nova senha temporária**, **Confirmar senha** e `csrf_token`.
- Lista abaixo: Nome, E-mail, Perfil e data de cadastro.
- Usuários admin **não** aparecem no select nem na lista de redefinição
  (T6.7).

**Campos**

| Campo | Tipo | Obrigatório | Regras e ajuda |
|-------|------|-------------|----------------|
| Usuário | `select` | Sim | Somente usuários de perfil comum; placeholder "Selecione…" |
| Nova senha temporária | `password` | Sim | Mínimo de 8 caracteres (premissa); `autocomplete="new-password"` |
| Confirmar senha | `password` | Sim | Precisa ser igual à nova senha |
| `csrf_token` | `hidden` | Sim | Validado no POST |

**Botões e links**

- **Redefinir senha** — primário (POST no topo da própria página).

**Mensagens**

| Situação | Tipo | Texto |
|----------|------|-------|
| Nenhum usuário comum | Vazio | "Nenhum usuário comum cadastrado ainda." |
| Usuário não escolhido | Erro | "Escolha um usuário." |
| Senha curta | Erro | "A senha deve ter no mínimo 8 caracteres." |
| Confirmação diferente | Erro | "As senhas não conferem." |
| Tentativa de redefinir admin | Erro | "Não é possível redefinir a senha de um administrador por esta tela." |
| Sucesso | Flash | "Senha redefinida. Comunique a nova senha presencialmente." |
| Falha de banco | Erro | "Não foi possível carregar os usuários agora. Tente novamente em instantes." / "Não foi possível redefinir a senha. Tente novamente." |

**Estados**

| Estado | Comportamento |
|--------|---------------|
| Carregando | Envio síncrono; sem spinner. |
| Lista vazia | Bloco vazio; formulário fica desabilitado/explica que não há usuários. |
| Sucesso | Flash no topo, formulário limpo e lista atualizada. |
| Erro | Mensagens no topo do formulário; usuário selecionado preservado; senhas em branco. |

**Navegação:** menu → mural/itens; sucesso/erro → mesma página.

---

### 5.9 Ações de processamento (sem tela)

#### `admin/item-salvar.php`

- Aceita **somente POST**; valida CSRF e `exigirAdmin()` antes de tudo.
- Em erro de validação: grava erros + dados antigos na sessão e redireciona de
  volta para `item-form.php` (com `id` na edição). Senhas não se aplicam.
- Em sucesso: insere/atualiza, processa a foto e redireciona para
  `admin/itens.php` com flash.
- Em falha de banco: flash **"Não foi possível salvar o item agora. Tente
  novamente em instantes."** e retorno ao formulário.
- Sempre usa o padrão **POST → redirect → GET**.

#### `admin/item-excluir.php`

- Somente POST + CSRF + `exigirAdmin()`.
- Busca o item; se não existir, flash **"Item não encontrado."**
- Exclui o registro e remove a foto de `uploads/`; falha de disco não expõe
  caminho técnico ao usuário (registra no log).
- Redireciona para `admin/itens.php` com sucesso ou erro.

#### `admin/item-status.php`

- Somente POST + CSRF + `exigirAdmin()`.
- Alterna entre `disponivel` e `devolvido` (D3).
- Redireciona para `admin/itens.php` com
  **"Item marcado como devolvido."** ou **"Item marcado como disponível."**
- Item inexistente: **"Item não encontrado."**

---

## 6. Estados e mensagens transversais

| Elemento | Onde aparece | Regra |
|----------|--------------|-------|
| Flash de sucesso | Topo do conteúdo, após o menu | `role="status"`; uma vez só; fundo verde suave |
| Flash de erro | Topo do conteúdo | `role="alert"`; fundo vermelho suave; foco visível |
| Aviso | Topo do conteúdo | Fundo amarelo suave (ex.: item devolvido, categoria inválida) |
| Erro por campo | Abaixo do campo | Texto curto + borda vermelha + `aria-describedby` |
| Vazio | Área principal | Título + explicação + ação de saída |
| 404 | `item.php` | HTTP 404 + "Item não encontrado" + voltar |
| Erro de banco | Tela atual | HTTP 500 + texto amigável + **Tentar novamente** |
| Sessão expirada | Login | Aviso + formulário limpo |

**Regras de texto:** sem termos técnicos, sem SQL, sem caminho de arquivo, sem
`var_dump`/`print_r`, sem revelar se o erro de login foi e-mail ou senha.

---

## 7. Premissas de interface (confirmar antes de implementar)

Estes pontos não estão fechados no `PRODUCT.md`/`PLANO.md` e foram adotados
apenas para dar forma às telas. **Não alteram o escopo**, mas devem ser
confirmados na tarefa correspondente:

1. Senha mínima de **8 caracteres** (T2.3 fala em "senha mínima", sem número).
2. **Descrição obrigatória** no item e limite de 1000 caracteres; nome e local
   com limite de 120 caracteres.
3. Cadastro **não** autentica automaticamente; volta ao login com sucesso.
4. Usuário já logado que abre `login.php`/`cadastro.php` é enviado ao mural.
5. Categoria inexistente **ignora o filtro** e mostra todos com aviso (T5.2
   permite ignorar ou avisar).
6. Lista administrativa **sem paginação** no MVP (T6.2 pede todos os itens).
7. Status do item gravado como `disponivel` / `devolvido` (rótulos
   "Disponível" / "Devolvido").
8. "Nome do objeto" corresponde à coluna `nome` do item; a estrutura definitiva
   do banco é a da T1.1.

---

## 8. Checklist de navegação (para validar nas fases)

- [ ] Nenhuma tela de conteúdo abre sem sessão (A1).
- [ ] Login volta à página original (A8) e logout bloqueia o "voltar" (A9).
- [ ] Usuário comum não abre `admin/` (A10) e POST sem CSRF é recusado (A11).
- [ ] Somente `secretaria@ifsp.edu.br` entra em `admin/`; cadastro recusa esse e-mail.
- [ ] Mural tem estado vazio (B1), pagina com 12 itens (B2) e tolera
      `pagina` inválida (B3).
- [ ] Cards mostram foto ou padrão (B4) e título com `<script>` aparece
      literal (B5).
- [ ] Detalhe abre por `id`, trata `9999` e `abc` (C1–C3).
- [ ] Filtro funciona, pagina preservando categoria e tolera slug inexistente
      (D1–D3).
- [ ] Admin cadastra com foto (E1–E4), edita sem trocar foto (E5), exclui (E6),
      muda status (E7), redefine senha (E8) e recusa GET em ação de escrita
      (E9).
- [ ] Banco desligado mostra mensagem amigável (X1) e o código-fonte não revela
      segredos (X2).
