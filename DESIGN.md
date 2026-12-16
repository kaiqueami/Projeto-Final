# DESIGN.md — Diretrizes visuais e componentes (MVP FindIt)

> Complementa `NAVEGACAO.md` (telas, fluxos e estados).
>
> **Objetivo visual:** um mural institucional simples, confiável e legível, que
> funcione bem no celular (375 px) e no computador.

---

## 0. Padrão vigente (revisão de 16/12/2026)

> **Precedência:** esta seção é a fonte atual. As seções 1 a 14 abaixo são a
> especificação original (CSS puro, sem CDN, verde IFSP) e ficam como
> **referência histórica**; aplicam-se apenas onde não contradizerem esta seção.
>
> **Decisão autorizada pelo usuário em 16/12/2026:** FlyonUI 2.4.1 e Tailwind
> Browser 4 via CDN passam a ser o padrão do FindIt. Essa autorização substitui,
> somente para estes dois pacotes, a vedação genérica de `AGENTS.md` §2.
> Também passam a valer os dados já implementados: banco `FindIt` e conta
> administradora `admin@findit.com.br` (não `secretaria@ifsp.edu.br`, que segue
> existindo apenas como contato institucional em D4).

### 0.1 Stack e inclusão obrigatória

Toda página nova deve repetir exatamente este bloco no `<head>` (em `admin/`,
usar `../assets/css/estilo.css` e `../assets/js/app.js`):

```html
<link href="https://cdn.jsdelivr.net/npm/flyonui@2.4.1/flyonui.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
<link rel="stylesheet" href="assets/css/estilo.css">
```

No `<body>`:

```html
<body class="min-h-screen bg-base-200 text-base-content font-[system-ui,-apple-system,'Segoe_UI',Roboto,'Helvetica_Neue',Arial,sans-serif]">
```

`assets/css/estilo.css` é um complemento curto (33 linhas), **não** contém os
tokens das seções históricas. Hoje ele define apenas:

- `:root { --cor-foco: #0b63ce; }`;
- `html { scroll-behavior: smooth; }`;
- `:focus-visible` com `outline: 3px solid var(--cor-foco)` e `outline-offset: 2px`;
- `.menu a, .navbar a.btn { min-height: 44px; }`;
- `@media (prefers-reduced-motion: reduce)` desligando animações e scroll suave.

Portanto: cor, espaçamento, raio e tipografia vêm das classes FlyonUI/Tailwind.
Não inventar variáveis CSS novas sem atualizar esta seção.

### 0.2 Paleta medida no navegador (FlyonUI/Tailwind padrão)

| Elemento | Cor calculada | Origem |
|----------|---------------|--------|
| Primário (`.btn-primary`, `.text-primary`) | `#794DFF` | FlyonUI/Tailwind |
| Texto do primário | `#F3F2FF` | FlyonUI/Tailwind |
| Fundo da página (`bg-base-200`) | `#F8F7FB` | FlyonUI/Tailwind |
| Texto principal (`text-base-content`) | `#3F404D` | FlyonUI/Tailwind |
| Superfície de cards | `#FFFFFF` | FlyonUI/Tailwind |
| Fundo de badge primário | `#EFEFFF` | FlyonUI/Tailwind |

Raio: botões `6px`; cards `8px`; badge `4px`. Fonte: a do sistema, via classe
arbitrária do Tailwind; não há fonte externa.

> Essa paleta é **roxo/azulada**, diferente do verde das seções históricas.
> Para manter consistência, use as classes, não valores hexados soltos.

### 0.3 Estrutura repetível de cabeçalho e rodapé

```html
<a class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-[100] btn btn-primary shadow-lg" href="#conteudo-principal">Pular para o conteúdo</a>

<header class="bg-base-100 border-b border-base-300/60 sticky top-0 z-50">
  <nav class="navbar mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 min-h-[72px]" aria-label="Navegação principal">
    <div class="navbar-start">…logo…</div>
    <div class="navbar-center hidden lg:flex">
      <ul class="menu menu-horizontal gap-1 px-1 text-[0.95rem] font-medium">…</ul>
    </div>
    <div class="navbar-end gap-2">…Entrar / Criar conta ou Mural / Sair…</div>
  </nav>
  <div class="border-t border-base-300/50 lg:hidden">
    <ul class="menu menu-horizontal flex-wrap justify-center gap-1 px-4 py-2 text-sm font-medium">…</ul>
  </div>
</header>

<main id="conteudo-principal" tabindex="-1">…</main>
<footer class="border-t border-base-300/60 bg-base-100 mt-auto">…</footer>
```

Regras observadas:

- Logo: bloco `inline-flex h-10 w-10 items-center justify-center rounded-xl bg-primary text-primary-content`
  com SVG de lupa `aria-hidden="true"`, seguido de `Find<span class="text-primary">It</span>`.
- Container: `mx-auto max-w-7xl px-4 sm:px-6 lg:px-8` (máximo 1280 px).
- Menu desktop aparece em `lg` (≥ 1024 px); menu móvel aparece abaixo disso,
  sem JavaScript e sem `hambúrguer`.
- Links de menu e botões do navbar têm no mínimo 44 px de altura por
  `estilo.css`; botões de formulário com `.btn` medem 38 px (ver pendência).

### 0.4 Padrão de botões e componentes

| Uso | Classes |
|-----|---------|
| Ação principal | `btn btn-primary font-semibold` (ou `btn btn-primary btn-lg` em hero) |
| Ação secundária | `btn btn-outline font-semibold` / `btn btn-outline btn-primary font-semibold` |
| Navegação discreta | `btn btn-ghost btn-sm sm:btn-md font-semibold` |
| Sair | `btn btn-ghost btn-sm font-semibold` apontando para `logout.php` |
| Badge/selo | `badge badge-soft badge-primary` (demais variações: `badge-neutral`, `badge-success`) |
| Cartão | `card bg-base-100 border border-base-300/60 shadow-sm` |
| Campo | `label label-text font-medium mb-1.5 block` + `input input-bordered w-full` |
| Alerta | `alert alert-soft alert-success|alert-error|alert-warning` com `role` |

Hierarquia de títulos medida: `h1` com `text-4xl sm:text-5xl font-extrabold`
(36 px no celular, 48 px no desktop, peso 800); `h2` com `text-base`/`text-lg`
conforme a seção; corpo 16 px.

### 0.5 Roteiro de revisão página a página

Ordem acordada, com pausa para aprovação após cada ficha:

1. `index.php` — **revisado em 16/12/2026** (ficha abaixo).
2. `login.php` — **revisado em 16/12/2026** (ficha abaixo).
3. `cadastro.php` — **revisado em 16/12/2026** (ficha abaixo).
4. `mural.php` — **revisado em 16/12/2026** (ficha abaixo).
5. `item.php` — **revisado em 16/12/2026** (ficha abaixo).
6. `admin/itens.php` — **revisado em 16/12/2026** (ficha abaixo).
7. `admin/item-form.php` — **revisado em 16/12/2026** (ficha abaixo).

### 0.6 Ficha — `index.php` (home pública)

**Desktop** (viewport 1296 × 886; documento 1281 px de largura):

- Cabeçalho sticky de 84 px; `nav` de 1280 px com padding 12 px 32 px; menu
  desktop visível e menu móvel oculto.
- Hero com `grid gap-10 lg:grid-cols-2 lg:gap-14`: duas colunas de 580 px,
  gap 56 px; padding interno 80 px 32 px; `h1` de 48 px/800 com 180 px de altura.
- Seções: hero, “Como funciona”, “Itens recentes”, “Contato”, CTA final.
  Cards de item com 389 px de largura; rodapé branco com borda superior.
- Recursos externos carregaram com HTTP 200; nenhum erro de console da página.

**Mobile** (moldura de 375 × 812 px; largura útil 360 px pelo scrollbar):

- Logo 114 × 40 px; “Entrar” 64 × 44 px; “Criar conta” 95 × 44 px;
  menu móvel com três links de 44 px, quebrando em linha.
- Hero em uma coluna; `h1` de 36 px; botões principais de 46 px de altura e
  largura total; formulário “Consulta rápida” com inputs de 38 px.
- **Pendência visual encontrada:** `document.scrollWidth = 426 px` contra
  360 px de largura útil (rolagem horizontal). Causa medida: o texto
  “A gente ajuda a encontrar.” tem 387 px de largura mínima e o item do grid
  não usa `min-w-0`; o formulário e o bloco de estatísticas herdam 398 px.
  Correção futura sugerida: `min-w-0` no item do grid e/ou quebrar o `h1`.
  Não alterada nesta revisão, conforme escopo “somente DESIGN.md”.
- **Pendência de link:** o logo ainda aponta para `abertura.php`, arquivo que
  não existe no projeto. Nas próximas páginas, usar `mural.php` para usuários
  logados e `login.php`/`index.php` para visitantes.

### 0.7 Ficha — `login.php` (pública)

**Desktop** (viewport 1296 × 886; documento 886 px, cabe exatamente na tela):

- Cabeçalho de 73 px, `position: static` (não sticky), sem menu central nem
  menu móvel. Logo aponta para `index.php`; links “Entrar” e “Criar conta”.
- Cartão centralizado de 448 × 376 px (esquerda 424 px), branco, borda
  `base-300/60`, raio 8 px. Dentro: badge “Acesso à comunidade”, `h1`
  “Entrar no FindIt” e o formulário de 382 px de largura.
- Campos `email` e `senha` de 382 × 38 px, `required`, `autocomplete`
  `username`/`current-password`, `aria-describedby` próprio; botão “Entrar”
  de 382 × 38 px; hidden `csrf_token` de 64 caracteres; `action=login.php`,
  `method=post`.
- Alerta global começa com `alert alert-soft alert-error mb-2 hidden`,
  `role="alert"`, `aria-live="polite"`. Com POST inválido, o `hidden` sai e o
  texto é **“E-mail ou senha inválidos.”** (texto genérico, sem dizer qual
  campo falhou). Validado por POST de teste.
- Rodapé de 69 px no topo 809 px com classe `mt-auto`, mas `body` é
  `display: block` e `margin-top` resolvido é `0`: ele não é realmente
  empurrado para o fim da página.
- Sem erros de console e sem requisições falhas; CDN carregou normalmente.

**Mobile** (moldura de 375 × 812 px; largura útil 360 px):

- **Sem rolagem horizontal:** `scrollW = clientW = 360 px`. Há apenas rolagem
  vertical (`scrollH = 894 px`), esperada.
- Cabeçalho de 73 px; logo 114 × 40 px; “Entrar” 64 × 44 px; “Criar conta”
  95 × 44 px (altura de 44 px vinda de `estilo.css`).
- Cartão de 328 px (margens laterais de 16 px); formulário de 278 px; campos
  e botão de 278 × 38 px; rodapé de 117 px.
- Padrão a replicar nas próximas telas de autenticação: cartão centralizado,
  uma coluna só, botão de envio ocupando toda a largura no celular.

**Pendências observadas (documentadas, não corrigidas):**

- Inputs e botão do formulário medem 38 px, abaixo do alvo de 44 px do
  `DESIGN.md` histórico; apenas os controles do navbar chegam a 44 px.
- `mt-auto` não resolve sem `body { display: flex; flex-direction: column }`
  e `main { flex: 1 }`. Se o rodapé no fim da viewport for desejado, aplicar
  isso globalmente antes das próximas páginas.
- `login.php` não emite `aria-invalid` nos campos nem após erro; usa apenas o
  alerta global. `cadastro.php` já marca `aria-invalid`, então alinhar as
  próximas telas com o padrão mais acessível.

### 0.8 Ficha — `cadastro.php` (pública)

**Desktop** (viewport 1296 × 886; documento 1281 × 1170 px, com rolagem
vertical):

- Cabeçalho de 73 px, `static`, igual ao de `login.php`; badge “Primeiro acesso”
  e `h1` “Criar conta”.
- Cartão de 512 × 668 px (esquerda 385 px), raio 8 px; formulário de 446 ×
  602 px. Quatro campos (nome, e-mail, senha, confirmação) de 446 × 38 px,
  checkbox de 24 × 24 px e botão “Criar conta” de 446 × 38 px.
- `action=cadastro.php`, `method=post`, `csrf_token` de 64 caracteres,
  `data-dominio="ifsp.edu.br,aluno.ifsp.edu.br"` (ajuda no cliente; a regra real
  é no servidor, via `config.php`).
- Estado inicial: cinco controles com `aria-invalid="false"`; parágrafos de erro
  `mt-2 text-sm text-error hidden` com `aria-live="polite"`; alerta global
  `hidden`. Com POST inválido, os parágrafos perdem o `hidden`, surgem classes
  `input-error`, cinco `aria-invalid="true"` e o alerta global mostra as
  mensagens concatenadas. Validado por POST de teste.
- Rodapé de 69 px no topo 1101 px com `mt-auto` resolvido em `0` — mesma
  pendência de `login.php`. Sem erros de console e sem requisições falhas.

**Mobile** (moldura de 375 × 812 px; largura útil 360 px):

- **Sem rolagem horizontal:** `scrollW = clientW = 360 px`. Rolagem vertical de
  1231 px, esperada para cinco campos.
- Cartão de 328 px (margens 16 px); formulário de 278 × 667 px; campos e botão
  de 278 × 38 px; checkbox de 24 px; rodapé de 117 px.
- Header idêntico ao do login: logo 114 × 40 px, “Entrar” 64 × 44 px, “Criar
  conta” 95 × 44 px.

**Padrão a replicar:** formulários mais longos usam `max-w-lg` (512 px no
desktop), uma única coluna, parágrafos de erro associados por
`aria-describedby` + `aria-live`, e `aria-invalid="true"` no estado inválido.

**Pendências observadas (documentadas, não corrigidas):**

- Campos e botão de 38 px; checkbox de 24 px — abaixo do alvo de 44 px.
- Parágrafos de erro usam `aria-live="polite"`, mas não `role="alert"`; o
  alerta global concentra todas as mensagens em um bloco longo, o que pode
  ficar verboso em 375 px.
- `mt-auto` continua sem efeito na prática pelo mesmo motivo de `login.php`.

### 0.9 Ficha — `mural.php` (protegida, pós-login)

**Desktop** (viewport 1296 × 886; documento 1281 × 1696 px):

- Header **sticky** de 85 px (diferente de login/cadastro, que são `static`).
  Logo `FindIt` 114 × 40 px → `mural.php`; links “Mural” 72 × 44 px,
  “Administração” 131 × 44 px → `admin/itens.php` e “Sair” 50 × 44 px →
  `logout.php`. Há duplicatas ocultas dos links de menu para o breakpoint móvel.
- `h1` “Objetos achados” de 672 × 40 px; blocos “Mural do campus” e
  “Consulte os itens entregues à secretaria…”. `h2` “Buscar itens” com
  `text-lg font-bold`.
- Formulário de busca `form[data-form="filtros-mural"]`: `grid gap-4
  md:grid-cols-[1fr_220px_auto] md:items-end`, 1166 × 72 px; `input type=search`
  838 × 38 px, `select` de categoria 220 × 38 px, botão de envio 76 × 38 px.
- Chips de categoria (`Todas`, `Mochila`, `Eletrônico`, `Documento`, `Chave`,
  `Roupa`, `Outro`) com `badge badge-soft badge-primary` / `badge-neutral`,
  altura 24 px, larguras 61–99 px; “Todas” é o estado ativo.
- Grade de cards `grid gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4`:
  1216 × 838 px, 4 colunas de 286 px, gap 24 px, 8 cards de 286 × 407 px.
- Card: `card bg-base-100 border border-base-300/70 shadow-sm hover:shadow-md
  transition-shadow cursor-pointer`. `figure` de 192 px (`h-48`) com gradiente
  `from-slate-100 to-slate-200`, ícone SVG de mala e texto “Foto do item” quando
  não há imagem; badges de categoria (`badge-neutral`) e estado
  (`badge-success` = “Disponível”); `h3.card-title text-lg` com link para
  `item.php?id=…`; metadados em `dl space-y-1.5 text-sm text-base-content/70`.
- Paginação: `<nav aria-label="Paginação do mural">` de 1216 × 30 px,
  `mt-10 flex flex-col sm:flex-row items-center justify-between gap-4`.
  Texto “Mostrando **1-8** de **13** itens”; controles em `join`: “Anterior”
  desabilitado (`btn-disabled`), página `1` ativa (`btn-primary`), página `2` e
  “Próxima” → `mural.php?pagina=2`.
- Rodapé branco de 1281 × 109 px no topo 1587 px, `margin-top` resolvido 32 px.
  `body` continua `display: block`. Sem erros de console e sem requisições
  falhas; CDN carregou normalmente.

**Mobile** (moldura de 375 × 812 px; largura útil 360 px):

- **Sem rolagem horizontal:** `scrollW = clientW = 360 px`; rolagem vertical de
  4705 px (8 cards em uma coluna).
- Header sticky de 360 × 134 px: linha superior com logo 114 × 40 px e “Sair”
  50 × 44 px; linha inferior com “Mural” 69 × 44 px e “Administração” 124 ×
  44 px. Mesmo padrão de `index.php` — segunda linha de links, sem
  “hambúrguer” —, mas com breakpoint `md` em vez de `lg` (`navbar-center
  hidden md:flex` e linha inferior `md:hidden`). O avatar do usuário aparece
  só em `sm+`; no celular restam apenas logo, “Sair” e a linha de menu.
- `h1` de 328 × 36 px; formulário de busca em uma coluna, 294 × 214 px
  (input, select e botão de 294 × 38 px). Chips quebram em três linhas
  (2 / 3 / 2 itens), todos com 24 px de altura.
- Cards em uma coluna, 328 px de largura e 407 px de altura; paginação de
  328 × 66 px; rodapé de 360 × 173 px.

**Padrão a replicar:** página protegida com header sticky de duas linhas no
celular; grade responsiva `1 → 2 → 3 → 4` colunas; filtros por chip em links
GET (`mural.php?categoria=…`) e cards clicáveis por inteiro.

**Comportamento JS observado (documentado, não alterado):** `app.js` faz
`preventDefault()` no submit do formulário de busca e filtra apenas os cards já
carregados nesta página; atualiza `data-contador-itens` (linha “Mostrando 8
itens encontrados (nesta página)”) e alterna `data-estado-vazio`. O texto da
paginação (“1-8 de 13”) é estático e não é atualizado. O clique em qualquer
parte do card redireciona para o `a[href*="item.php"]` interno.

**Pendências observadas (documentadas, não corrigidas):**

- Inputs, select e botão de busca medem 38 px, abaixo do alvo de 44 px.
- Chips medem 24 px de altura e quebram em três linhas no celular; se o alvo
  de 44 px for exigido, será preciso revisar o espaçamento do filtro.
- `figure` dos cards tem altura fixa de 192 px; conferir recorte de imagem
  quando houver fotos reais (hoje o seed só mostra o placeholder).
- Busca e filtro no cliente podem divergir da paginação do servidor; manter
  a filtragem no servidor para páginas futuras com mais de uma página.

### 0.10 Ficha — `item.php` (protegida, detalhe)

**Desktop** (viewport 1296 × 886; documento 1281 × 1302 px):

- Header sticky de 85 px, igual ao do mural, **mas sem a linha inferior de
  menu**: `navbar-center hidden md:flex` e nenhum `md:hidden` complementar.
  Logo → `mural.php`, “Mural”, “Administração”, “Sair”; avatar do usuário em
  `sm+`.
- Breadcrumb `<nav aria-label="Breadcrumb">` de 1216 × 20 px no topo 125 px:
  `Mural / Mochila / Mochila preta com caderno`, com separadores `/` e
  `aria-current="page"` no último item; links `link link-hover hover:text-primary`.
- Corpo em `grid gap-8 lg:grid-cols-[1.1fr_0.9fr] items-start`: 1216 × 952 px,
  colunas de 651 px e 533 px, gap 32 px.
- Coluna da imagem: card de 651 × 554 px. Placeholder `aspect-[4/3]` de
  649 × 487 px com gradiente `from-slate-100 to-slate-200`, SVG de mala
  (`h-24 w-24`), “Foto do item” e “Imagem ilustrativa (protótipo)”. Rodapé do
  card com “Registrado pela secretaria em 12/05/2026” e badge
  `badge-success badge-soft` “Disponível para retirada”.
- Coluna de detalhes: card de 533 × 523 px com badges “Mochila”
  (`badge-neutral`) e “Disponível” (`badge-success`), `h1` de 475 × 40 px
  (`text-3xl sm:text-4xl font-extrabold`), descrição em `leading-relaxed`,
  divisor e `dl grid gap-4 sm:grid-cols-2` com quatro blocos
  `rounded-2xl bg-base-200/60 p-4` (Categoria, Local onde foi achado, Data,
  Status). Status usa `text-success`.
- Ações: “Voltar ao mural” 146 × 38 px (`btn btn-primary`) e “Como retirar”
  126 × 38 px (`btn btn-outline`), em `card-actions flex-col sm:flex-row`.
- Card “Como retirar” de 533 × 405 px no topo 716 px: badge `badge-primary`,
  `h2` “Retirada na secretaria” de 28 px, divisor e `dl` com Local, Telefone
  (`tel:+551188888888`), E-mail (`mailto:secretaria@ifsp.edu.br` — contato D4,
  não a conta admin) e Horário. Links de contato medem 24 px de altura.
- Rodapé de 1281 × 109 px no topo 1193 px. Sem erros de console e sem
  requisições falhas.

**Mobile** (moldura de 375 × 812 px; largura útil 360 px):

- **Sem rolagem horizontal:** `scrollW = clientW = 360 px`; rolagem vertical de
  2032 px.
- Header de 360 × 73 px: **apenas** logo 114 × 40 px e “Sair” 50 × 44 px.
  Diferente de `mural.php`, os links “Mural” e “Administração” desaparecem
  abaixo de `md` (não há segunda linha). A navegação de volta depende do
  breadcrumb ou do botão “Voltar ao mural”.
- Breadcrumb de 328 × 20 px no topo 105 px; `h1` de 278 × 72 px (quebra em
  duas linhas).
- Grade em uma coluna de 328 px, gap 32 px: card da imagem 328 × 336 px
  (placeholder 326 × 245 px), card de detalhes 328 × 841 px e card “Como
  retirar” 328 × 433 px.
- Botões mantêm largura intrínseca (146 × 38 px e 126 × 38 px), não ocupam a
  largura toda como os formulários. Rodapé de 360 × 153 px.

**Padrão a replicar:** detalhe em duas colunas no desktop (`1.1fr / 0.9fr`),
uma coluna no celular; breadcrumb com `aria-current="page"`; bloco de retirada
separado no fim com contatos em `tel:` / `mailto:`.

**Pendências observadas (documentadas, não corrigidas):**

- Header sem menu móvel diverge de `mural.php`; alinhar com a segunda linha
  `md:hidden` se a navegação precisar ser consistente.
- Botões de ação e links de contato com 38/24 px, abaixo do alvo de 44 px.
- Placeholder com `aspect-[4/3]` fixo (487 px no desktop, 245 px no mobile);
  conferir recorte quando houver foto real.
- `?id=1'` e `?id=9999` precisam continuar caindo em erro amigável/404 —
  validado nos casos C2/C3 de F4, não reavaliado visualmente nesta passagem.

### 0.11 Ficha — `admin/itens.php` (protegida, admin)

**Desktop** (viewport 1296 × 886; documento 1281 × 1253 px):

- Header sticky de 85 px, mesmo padrão do mural, mas com caminhos relativos:
  logo e “Mural” → `../mural.php`, “Administração” → `itens.php`,
  “Sair” → `../logout.php`. Links de 44 px; avatar em `sm+`.
- Cabeçalho da página: eyebrow “ADMINISTRAÇÃO”, `h1` “Itens do mural” de
  469 × 40 px, subtítulo e botão “Novo item” (`btn btn-primary`) de
  138 × 38 px alinhado ao fim do bloco.
- Três cartões de estatística em `mt-8 grid gap-4 sm:grid-cols-3`:
  “Total de itens 13”, “Disponíveis 9”, “Devolvidos 4” — 395 × 102 px cada,
  gap 16 px.
- Card “Filtrar itens” de 1216 × 174 px; formulário GET `action=itens.php`
  com `grid gap-4 md:grid-cols-[1fr_220px_220px_auto] md:items-end` de
  1166 × 72 px: busca 602 × 38 px, `select` de categoria 220 × 38 px,
  `select` de status 220 × 38 px (Todos/Disponível/Devolvido) e botão
  “Filtrar” 76 × 38 px.
- Card “Lista de itens” de 1216 × 475 px, com badge “Dados fictícios” e
  tabela `table` de 1214 × 349 px dentro de um wrapper `overflow-x-auto`.
  Seis colunas: Item, Categoria, Local, Data, Status, Ações; 5 linhas por
  página. Célula de ações com `text-right`.
- Ações por linha: “Editar” (`btn btn-ghost btn-xs`) 50 × 24 px →
  `item-form.php?id=…`; “Marcar devolvido” (`btn-soft btn-warning btn-xs`)
  111 × 24 px; “Marcar disponível” (`btn-soft btn-success btn-xs`)
  113 × 24 px; “Excluir” (`btn-soft btn-error btn-xs`) 51 × 24 px. Todos os
  botões de status/exclusão são `type="button"`, sem formulário nem CSRF.
- Paginação em `<nav>` com `join`: “Mostrando 5 de 13 itens (exemplo)” e
  botões “Anterior” (desabilitado), `1` (btn-primary), `2`, `3`, “Próxima”,
  todos de 30 px de altura. Rodapé de 69 px.
- Nota visível no fim: “* Protótipo: os botões de status/exclusão são apenas
  visuais nesta versão (sem backend).” Sem erros de console e sem requisições
  falhas.

**Mobile** (moldura de 375 × 812 px; largura útil 360 px):

- **Sem rolagem horizontal no documento:** `scrollW = clientW = 360 px`;
  rolagem vertical de 2165 px.
- Header sticky de 360 × 134 px: linha superior com logo 114 × 40 px e
  “Sair” 50 × 44 px, linha inferior (`md:hidden`) com “Mural” 69 × 44 px e
  “Administração” 124 × 44 px — mesmo padrão de `mural.php`.
- `h1` de 328 × 36 px; “Novo item” ocupa 328 × 38 px (largura toda).
  Estatísticas empilhadas em uma coluna: três blocos de 328 × 102 px.
- Card de filtro de 328 × 388 px; form de 294 × 302 px com busca, dois
  `select` e botão de 294 × 38 px.
- Card da lista de 328 × 782 px. A tabela **transborda dentro do card**:
  wrapper `overflow-x-auto` de 326 px visíveis e `scrollWidth = 861 px`.
  Por isso 63 elementos aparecem além da viewport na medição, mas o documento
  permanece em 360 px — o scroll é local à tabela.
- Botões de ação continuam com 24 px de altura e larguras intrínsecas; a
  paginação quebra em linhas dentro dos 328 px. Rodapé de 360 × 97 px.

**Padrão a replicar:** páginas `admin/` usam o mesmo container e cards do
mural, com `../` nos links do header, cartões de estatística acima do filtro e
tabela em wrapper `overflow-x-auto` para não quebrar o layout no celular.

**Estado atual (documentado, não alterado):** ações de status/exclusão ainda
são apenas visuais — `app.js` mostra `window.confirm()` e não há POST/CSRF nem
arquivos `*-salvar.php`/`*-excluir.php`. A nota “Dados fictícios” e o rodapé
“sem backend” refletem o estado real; F5 ainda não foi implementado.

**Pendências observadas (documentadas, não corrigidas):**

- Botões de ação (`btn-xs`) com 24 px e paginação com 30 px, abaixo do alvo
  de 44 px; a seleção de toque no celular fica difícil.
- Tabela de 861 px exige rolagem horizontal local; considerar colunas
  condensadas no celular quando F5 for implementado.
- Paginação usa `<button>` sem `href`, diferente do mural (que usa links GET);
  alinhar comportamento e acessibilidade na implementação de F5.

### 0.12 Ficha — `admin/item-form.php` (protegida, admin)

**Desktop** (viewport 1296 × 886; documento 1281 × 1424 px):

- Header sticky de 85 px, idêntico ao de `admin/itens.php` (links com `../`).
- Breadcrumb “Administração / Novo item” de 832 × 20 px; eyebrow
  “ADMINISTRAÇÃO”; `h1` “Cadastrar item” de 832 × 40 px e subtítulo.
- Card de 832 × 986 px com `card-body p-6 sm:p-8`; formulário de 766 × 920 px
  com `space-y-6`. Seis parágrafos de erro `mt-2 text-sm text-error hidden`
  (`nome-item-erro`, `categoria-item-erro`, `data-encontrado-erro`,
  `descricao-item-erro`, `status-item-erro`, `foto-item-erro`) e alerta global
  `hidden` com `role="alert"` e `aria-live="polite"`.
- Controles realmente renderizados dentro do formulário: “Local onde foi
  encontrado” (`input type=text` 766 × 38 px), “Status” (`select` 373 × 38 px,
  Disponível/Devolvido), “Foto do item” (`input type=file` 373 × 38 px,
  `accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"`) e botão
  “Cadastrar item” (`btn btn-primary`) de 140 × 38 px. “Cancelar” é link
  `btn btn-ghost`. Ações em `flex flex-col-reverse sm:flex-row sm:justify-end`.
- Bloco de prévia: `rounded-2xl bg-base-200/60 border border-base-300/60 p-4
  sm:p-5`, caixa de 128 × 96 px (`h-24 w-32`) com SVG de imagem de 32 px e
  `<img id="preview-foto">` oculta; texto “Pré-visualização da foto (protótipo)”.
- Formulário: `action="itens.php"`, `method="get"`, `novalidate`,
  `data-form="item"`, `data-modo="cadastro"` — **sem `enctype` e sem
  `csrf_token`**. Rodapé de 69 px com “© 2026 FindIt — Administração” e link
  “Voltar para a lista”.
- Há um **aviso de console** (sem requisições falhas): “An `<input>` tag was
  parsed within an open `<select>` tag … add the missing `</select>` end tag”,
  origem `admin/item-form.php:104`.

**Mobile** (moldura de 375 × 812 px; largura útil 360 px):

- **Sem rolagem horizontal:** `scrollW = clientW = 360 px`; rolagem vertical de
  1490 px.
- Header de 360 × 73 px: apenas logo e “Sair” (mesmo padrão de `item.php`,
  sem a linha inferior de menu).
- `h1` de 328 × 36 px; formulário de 278 × 982 px; controles de 278 × 38 px;
  prévia com ícone de 32 px; rodapé de 360 × 97 px.

**Problemas estruturais encontrados (documentados, não corrigidos):**

- Os rótulos “Nome do item”, “Categoria”, “Data em que foi achado” e
  “Descrição” existem, mas **os controles correspondentes não foram
  renderizados**: não há `<input id="nome-item">`, `<select
  id="categoria-item">`, `<input type="date" id="data-encontrado-item">` nem
  `<textarea id="descricao-item">`. As opções de categoria aparecem como texto
  solto, e os `for=` dos rótulos apontam para ids inexistentes.
- O `<select id="status-item">` não é fechado antes do parágrafo de erro e do
  rótulo de foto; por isso o `input type=file` é analisado dentro do `select` e
  o navegador emite o aviso acima. O rótulo “Foto do item *” também aparece
  como texto solto, sem associação com o campo.
- `?id=1` **não ativa edição**: a página continua com `data-modo="cadastro"`,
  título “Cadastrar item”, sem valores preenchidos. `item-form.php?id=…`
  linkado a partir da lista não funciona como editar.
- `method="get"` sem `enctype` impede upload real; somado à ausência de CSRF,
  confirma que F5 ainda não foi implementado (coerente com a nota do
  `admin/itens.php`).
- Texto da prévia diz “(protótipo)” e “No sistema real…”, embora `app.js` já
  implemente a prévia no cliente — atualizar o texto quando F5 for feito.
- Controles e botões de 38 px, abaixo do alvo de 44 px.

**Padrão a recuperar na implementação de F5:** manter o card de 832 px, o
`grid gap-5 sm:grid-cols-2` para pares de campos, a ordem nome → categoria →
data → local → descrição → status → foto, a prévia e as ações alinhadas à
direita no desktop; trocar `method=get` por `post` com CSRF e `enctype`
multipart, e passar a tratar `?id=` como edição.

---

## 1. Princípios de design

1. **Clareza antes de decoração** — o objeto achado e o status são a informação
   principal; o resto é apoio.
2. **Institucional, mas acolhedor** — verde do IFSP, fundo neutro, cartões
   brancos e microcopy direto.
3. **Mobile primeiro** — uma coluna no celular; grid e tabela se adaptam a
   partir de 640 px.
4. **Consistência** — mesmos botões, campos, selos e alertas em todas as telas.
5. **Acessível por padrão** — contraste AA, foco visível, alvos de toque de
   44 px e status nunca apenas por cor.
6. **Leve** — fonte do sistema, nenhuma imagem decorativa pesada, nenhuma
   biblioteca externa.
7. **Sem tema escuro no MVP** — fora do escopo.

---

## 2. Identidade visual

### 2.1 Marca

- Nome: **FindIt** (sempre com `F` e `I` maiúsculos).
- Assinatura: **"Mural de objetos achados do campus"**.
- Logo textual, sem imagem externa:
  - `Find` em `--cor-texto`;
  - `It` em `--cor-primaria`;
  - peso 700, `letter-spacing: -0.02em`, tamanho 1.5 rem no header.
- Opcional: um ponto verde (`•`) após o nome ou uma lupa desenhada em CSS.
  Não usar ícone de biblioteca.
- O logo é sempre um link para `login.php` (visitante) ou `index.php` (logado).
  Na home atual ele ainda aponta para `abertura.php` — ver pendência na §0.6.

### 2.2 Tom de voz

- Frases curtas, em português, sem jargão técnico.
- Voz ativa e acolhedora: "Nenhum item encontrado", não "Query retornou 0".
- Instruções de retirada sempre com o contato fixo da secretaria (D4).
- Nunca expor erro de SQL, caminho de arquivo ou detalhe interno.

### 2.3 Contato da secretaria (D4)

Exibir exatamente:

> **Secretaria** — Bloco G, CAE, sala 38 · (11) 8888-8888 ·
> secretaria@ifsp.edu.br · Seg à Sex, 7h–18h

Telefone vira link `tel:+551188888888`; e-mail vira `mailto:`. O bloco aparece
no detalhe do item; páginas de erro seguem os estados definidos em
`NAVEGACAO.md`.

---

## 3. Tokens de design

Todos os valores ficam em variáveis CSS no topo de `assets/css/estilo.css`.
Nenhum componente usa cor "solta".

```css
:root {
  /* Cores */
  --cor-primaria: #146c43;
  --cor-primaria-escura: #0f5132;
  --cor-primaria-clara: #e6f4ec;
  --cor-texto: #1b1f1d;
  --cor-texto-suave: #55605b;
  --cor-fundo: #f6f7f5;
  --cor-superficie: #ffffff;
  --cor-borda: #d7ded9;
  --cor-foco: #0b63ce;

  --cor-sucesso: #17663c;
  --cor-sucesso-fundo: #e6f4ec;
  --cor-aviso: #6b4300;
  --cor-aviso-fundo: #fff4d6;
  --cor-erro: #b42318;
  --cor-erro-fundo: #fdecea;
  --cor-info: #175cd3;
  --cor-info-fundo: #e8f0fe;

  /* Tipografia (fonte do sistema, sem download) */
  --fonte: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue",
    Arial, sans-serif;
  --texto-xs: 0.75rem;
  --texto-sm: 0.875rem;
  --texto-base: 1rem;
  --texto-lg: 1.125rem;
  --texto-xl: 1.375rem;
  --texto-2xl: 1.75rem;
  --texto-3xl: 2.25rem;

  /* Espaçamento (escala de 4 px) */
  --esp-1: 0.25rem;
  --esp-2: 0.5rem;
  --esp-3: 0.75rem;
  --esp-4: 1rem;
  --esp-5: 1.5rem;
  --esp-6: 2rem;
  --esp-7: 3rem;
  --esp-8: 4rem;

  /* Forma */
  --raio-sm: 6px;
  --raio-md: 10px;
  --raio-lg: 14px;
  --raio-pill: 999px;
  --sombra-1: 0 1px 2px rgba(16, 24, 40, 0.06);
  --sombra-2: 0 6px 16px rgba(16, 24, 40, 0.1);

  /* Layout */
  --largura-conteudo: 1120px;
  --altura-toque: 44px;
}
```

### 3.1 Tabela de cores

| Token | Hex | Uso | Contraste |
|-------|-----|-----|-----------|
| `--cor-primaria` | `#146C43` | Botões primários, links, filtro ativo | ~6,5:1 sobre branco |
| `--cor-primaria-escura` | `#0F5132` | Hover/active do primário | ~8:1 |
| `--cor-primaria-clara` | `#E6F4EC` | Fundo de selo "Disponível", destaque suave | — |
| `--cor-texto` | `#1B1F1D` | Texto principal | ~15:1 |
| `--cor-texto-suave` | `#55605B` | Metadados, ajuda, rodapé | ~7:1 |
| `--cor-fundo` | `#F6F7F5` | Fundo das páginas | — |
| `--cor-superficie` | `#FFFFFF` | Cards, formulários, tabela | — |
| `--cor-borda` | `#D7DED9` | Bordas e divisores | — |
| `--cor-foco` | `#0B63CE` | Anel de foco | ~5,8:1 |
| `--cor-sucesso` | `#17663C` | Texto de sucesso | AA |
| `--cor-aviso` | `#6B4300` | Texto de aviso | AA |
| `--cor-erro` | `#B42318` | Texto de erro, botão destrutivo | ~6,6:1 |
| `--cor-info` | `#175CD3` | Texto informativo | AA |

> Os contrastes atendem ao mínimo **WCAG AA** para texto normal. Selos usam
> texto + cor de fundo, nunca apenas um ponto colorido.

### 3.2 Tipografia

| Elemento | Tamanho | Peso | Altura de linha |
|----------|---------|------|-----------------|
| `h1` | `clamp(1.75rem, 1.3rem + 2vw, 2.25rem)` | 700 | 1.2 |
| `h2` | 1.375 rem | 700 | 1.25 |
| `h3` (título do card) | 1.0625 rem | 600 | 1.35 |
| Corpo | 1 rem | 400 | 1.55 |
| Metadados | 0.875 rem | 400 | 1.45 |
| Botões | 0.9375 rem | 600 | 1 |
| Selos | 0.75 rem | 600 | 1 |

- Fonte do sistema (sem Google Fonts).
- Não usar texto menor que 12 px; corpo nunca abaixo de 16 px no celular.
- Evitar parágrafos longos: largura máxima de 70 caracteres.

---

## 4. Layout e grid

### 4.1 Breakpoints

| Nome | Largura | Comportamento |
|------|---------|---------------|
| Base (celular) | 375–639 px | 1 coluna; menu quebra linha; tabela vira cards |
| Tablet | ≥ 640 px | 2 colunas de cards; formulário centralizado |
| Desktop pequeno | ≥ 900 px | 3 colunas; detalhe em 2 colunas |
| Desktop | ≥ 1024 px | 3–4 colunas; tabela administrativa completa |

### 4.2 Estrutura da página

```text
┌─────────────────────────────────────┐
│ <header class="cabecalho">          │  logo + menu
├─────────────────────────────────────┤
│ <main id="conteudo" class="container">│
│   alertas flash                     │
│   <h1> + conteúdo da tela           │
│ </main>                             │
├─────────────────────────────────────┤
│ <footer class="rodape">             │
└─────────────────────────────────────┘
```

- `main` com largura máxima de `1120px`, centralizado e padding lateral de
  `16px` no celular e `24–32px` a partir de 640 px.
- `min-height: 100vh` no `body` com `display: flex; flex-direction: column` e
  `main { flex: 1 }` para o rodapé não "subir".
- Fundo da página `--cor-fundo`; cards e formulários em `--cor-superficie`.
- Não usar layout de duas colunas no login/cadastro: cartão central de até
  440 px é mais simples e legível.

### 4.3 Grid do mural

```css
.mural {
  display: grid;
  gap: var(--esp-4);
  grid-template-columns: repeat(
    auto-fill,
    minmax(min(100%, 240px), 1fr)
  );
}

@media (min-width: 640px) {
  .mural { gap: var(--esp-5); }
}
```

Resultado esperado: 1 coluna a 375 px, 2 no tablet, 3–4 no desktop. Nunca criar
colunas com largura fixa que estourem a tela.

### 4.4 Detalhe em duas colunas

- Até 899 px: foto em cima, informações embaixo.
- ≥ 900 px: `grid-template-columns: minmax(0, 1.1fr) minmax(0, 1fr)`; foto à
  esquerda, informações e contato à direita.
- A foto mantém proporção 4:3 e `object-fit: cover`.

---

## 5. Header, navegação e rodapé

### 5.1 Cabeçalho

- Fundo branco, borda inferior de 1 px, sem sombra forte.
- Conteúdo em `max-width: 1120px`, `padding: 12px 16px`.
- Mobile: logo e menu na mesma linha com `flex-wrap: wrap`; se não couber, o
  menu desce alinhado à esquerda.
- Desktop: logo à esquerda; menu à direita com `margin-left: auto`.
- Links com altura mínima de 44 px, `padding: 8px 10px`, raio 8 px.
- Página atual: cor primária, fundo `--cor-primaria-clara` e
  `aria-current="page"`.
- Sem "hambúrguer" (evita JS fora do escopo).

### 5.2 Menu por perfil

| Perfil | Links |
|--------|-------|
| Visitante | Entrar · Criar conta |
| Usuário comum | Mural · Sair |
| Admin | Mural · Administração · Sair |

- **Sair** é um link discreto, não um botão vermelho.
- **Administração** só é renderizado para admin; a proteção real é
  `exigirAdmin()`.
- Admin é apenas a conta do seed `admin@findit.com.br` (decisão de 16/12/2026;
  D8 original era `secretaria@ifsp.edu.br`); ter e-mail institucional não concede
  esse perfil. `secretaria@ifsp.edu.br` continua apenas no contato D4.
- Os esquemas ascii deste documento que mostram **Administração** representam a
  visão da secretaria. Na visão de usuário comum, o menu é **Mural · Sair**.

### 5.3 Rodapé

- Fundo transparente, borda superior, texto `--texto-sm` em
  `--cor-texto-suave`.
- Conteúdo: `FindIt — Mural de objetos achados do campus`.
- Padding vertical de 24 px; centralizado no celular.

### 5.4 Link "pular para o conteúdo"

Primeiro elemento focável da página:

```css
.pular-link {
  position: absolute;
  left: -9999px;
}
.pular-link:focus {
  left: 16px;
  top: 16px;
  z-index: 10;
  background: var(--cor-superficie);
  padding: 12px 16px;
  border-radius: var(--raio-md);
}
```

---

## 6. Componentes

### 6.1 Botões

| Variante | Classe | Uso | Visual |
|----------|--------|-----|--------|
| Primário | `.botao .botao--primario` | Entrar, Criar conta, Cadastrar item, Salvar, Redefinir | Fundo verde, texto branco |
| Secundário | `.botao .botao--secundario` | Cancelar, Voltar, Tentar novamente | Fundo branco, borda verde, texto verde |
| Perigo | `.botao .botao--perigo` | Excluir | Fundo vermelho, texto branco |
| Discreto | `.botao .botao--discreto` | Ações dentro de tabela (status) | Texto verde, fundo transparente |
| Link | `.link-acao` | "Ver todas as categorias", "Voltar" | Texto verde sublinhado no hover |

**Especificação base**

- Altura mínima: 44 px; padding: 12px 20px; raio 10px.
- Fonte 0.9375 rem, peso 600; sem `text-transform: uppercase`.
- Ícone opcional: nenhum no MVP (evita dependência).
- Mobile: botão primário de formulário ocupa 100% da largura; ações de tabela
  ficam lado a lado com `flex-wrap`.
- Estado **hover**: escurece o fundo; **active**: desloca 1 px; **disabled**:
  opacidade 0.55 e `cursor: not-allowed`.
- **Foco:** sempre `:focus-visible` com anel de 3 px e offset de 2 px.

```css
.botao {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: var(--esp-2);
  min-height: var(--altura-toque);
  padding: 12px 20px;
  border: 1px solid transparent;
  border-radius: var(--raio-md);
  font: 600 0.9375rem/1 var(--fonte);
  cursor: pointer;
  transition: background-color 160ms ease, border-color 160ms ease,
    transform 160ms ease;
}

.botao--primario {
  background: var(--cor-primaria);
  color: #fff;
}
.botao--primario:hover { background: var(--cor-primaria-escura); }

:focus-visible {
  outline: 3px solid var(--cor-foco);
  outline-offset: 2px;
}

@media (prefers-reduced-motion: reduce) {
  * { transition: none !important; animation: none !important; }
}
```

**Estado de carregamento:** o envio é síncrono e o botão **não** muda de texto
nem vira spinner (limite do `app.js`). O navegador permanece na página até a
resposta. Não criar estado "carregando" falso com CSS.

### 6.2 Links

- Cor primária, sem sublinhado por padrão; sublinhado em `hover` e
  `focus-visible`.
- Não usar azul padrão do navegador.
- Dentro de texto corrido, manter sublinhado para não depender só da cor.

### 6.3 Formulários

- Largura máxima: 640 px (login/cadastro: 440 px), centralizado.
- Cartão branco com borda, raio 14 px, padding 24 px (32 px no desktop).
- Campos em coluna, `gap: 16px`.
- `label` sempre associado (`for`/`id`), peso 600, 0.9375 rem.
- Obrigatório: asterisco visual + `required`; legenda
  **"* Campos obrigatórios"** no topo ou no rodapé do formulário.
- Altura de input/select: 44 px; padding 10px 12px; borda 1 px; raio 8 px;
  fundo branco.
- Foco: borda primária + anel de foco.
- Erro: borda vermelha + `.campo-erro` abaixo, com `role="alert"` quando
  aplicável; `aria-invalid="true"` e `aria-describedby`.
- Ajuda: `.campo-ajuda` em 0.875 rem, `--cor-texto-suave`.
- `textarea`: mínimo 120 px, `resize: vertical`.
- `select`: nativo, sem customização de seta (simplicidade e acessibilidade).
- Upload: `input[type=file]` nativo + texto de ajuda
  **"JPG, PNG ou WEBP, até 2 MB."** + prévia de 160 × 120 px.
- Nunca usar placeholder como substituto do label.
- Não usar máscara de data: `input[type=date]` nativo.

**Erro de campo (exemplo de marcação)**

```html
<label for="email">E-mail institucional *</label>
<input id="email" name="email" type="email" required
       aria-invalid="true" aria-describedby="erro-email ajuda-email">
<p id="ajuda-email" class="campo-ajuda">Use seu e-mail @ifsp.edu.br.</p>
<p id="erro-email" class="campo-erro">Informe um e-mail institucional válido.</p>
```

### 6.4 Card do item

- Superfície branca, borda 1 px, raio 14 px, `overflow: hidden`.
- Sombra suave no hover e `transform: translateY(-2px)` (desativado com
  `prefers-reduced-motion`).
- Estrutura:
  1. foto 4:3 (`object-fit: cover`);
  2. corpo com padding 16 px;
  3. linha do selo de status;
  4. título (link) com até 2 linhas;
  5. metadados em 0.875 rem: categoria · local · data.
- O card inteiro é clicável por um link "esticado" no título
  (`::after` com `position: absolute; inset: 0`), sem aninhar links.
- Foto ausente: `assets/img/sem-foto.png`, com borda e fundo neutro.
- Não truncar o título com "…" no detalhe; no card, limitar a 2 linhas com
  `-webkit-line-clamp` e manter o texto completo no `title`/`aria-label`.

```css
.cartao {
  position: relative;
  display: flex;
  flex-direction: column;
  overflow: hidden;
  background: var(--cor-superficie);
  border: 1px solid var(--cor-borda);
  border-radius: var(--raio-lg);
  box-shadow: var(--sombra-1);
}
.cartao-foto {
  aspect-ratio: 4 / 3;
  width: 100%;
  object-fit: cover;
  background: var(--cor-primaria-clara);
}
.cartao-titulo a::after {
  content: "";
  position: absolute;
  inset: 0;
}
```

### 6.5 Selos de status

| Selo | Fundo | Texto | Regra |
|------|-------|-------|-------|
| Disponível | `#DDF2E5` | `#0F5132` | Estado padrão ao cadastrar |
| Devolvido | `#E8EDEA` | `#3D4A44` | D3; continua visível no mural |

- Formato pill, 0.75 rem, peso 600, padding 4px 10px.
- Sempre com texto; a cor é reforço, não a única informação.
- No detalhe, o selo fica ao lado do título; no card, acima do título.

### 6.6 Alertas e mensagens

| Tipo | Classe | Uso | `role` |
|------|--------|-----|--------|
| Sucesso | `.alerta--sucesso` | Cadastro, edição, exclusão, senha | `status` |
| Erro | `.alerta--erro` | Falha de validação, banco, CSRF | `alert` |
| Aviso | `.alerta--aviso` | Item devolvido, categoria inexistente | `status` |
| Info | `.alerta--info` | Orientação neutra (raro) | `status` |

- Bloco com borda esquerda de 4 px na cor do tipo, fundo suave, raio 8 px,
  padding 12px 16px, margem inferior 16 px.
- Título curto em negrito + texto; sem ícones externos.
- Flash aparece **uma vez**, no topo de `main`, depois do menu.
- Erros de campo não usam alerta global; ficam junto ao campo.
- Nunca exibir mensagens técnicas.

```html
<div class="alerta alerta--sucesso" role="status">
  <strong>Item cadastrado com sucesso.</strong>
</div>

<div class="alerta alerta--erro" role="alert">
  <strong>E-mail ou senha inválidos.</strong>
</div>
```

### 6.7 Filtro de categorias

- Lista horizontal de chips/links com `flex-wrap: wrap`, `gap: 8px`.
- Cada chip: altura 40–44 px, padding 8px 14px, raio pill, borda 1 px.
- Ativo: fundo primário, texto branco, `aria-current="true"`.
- Inativo: fundo branco, texto primário.
- Em 375 px, os chips quebram em várias linhas; não usar rolagem horizontal
  escondida.

### 6.8 Paginação

- `nav` com `aria-label="Paginação"`, centralizada, `flex-wrap`, `gap: 8px`.
- Botões de 44 × 44 px (ou largura automática com padding).
- Página atual: fundo primário, texto branco, `aria-current="page"`.
- Anterior/Próxima desabilitados quando não se aplicam (sem link, com
  `aria-disabled="true"`).
- Preservar `?categoria=` em todos os links.
- Ocultar a paginação quando houver apenas uma página.

### 6.9 Estado vazio

- Bloco central com padding 40 px 24 px, borda tracejada 1 px, raio 14 px,
  fundo branco.
- Título 1.125 rem + explicação em `--cor-texto-suave`.
- Ação de saída:
  - mural vazio: **"Cadastrar primeiro item"** (admin) ou nada (comum);
  - filtro vazio: **"Ver todas as categorias"**;
  - admin vazio: **"Cadastrar primeiro item"**;
  - usuários vazios: texto explicativo (formulário desabilitado).
- Não usar ilustração externa; no máximo um círculo CSS com a lupa textual.

### 6.10 Tabela administrativa

**Desktop (≥ 768 px)**

- Largura 100%, `border-collapse: collapse`, fundo branco, borda externa.
- Cabeçalho com fundo `#F0F3F1`, texto 0.8125 rem, peso 600.
- Linhas separadas por borda de 1 px; hover suave.
- Miniatura 56 × 42 px, raio 6 px, `object-fit: cover`.
- Coluna de ações com `display: flex; gap: 8px; flex-wrap: wrap`.
- Botões de ação em tamanho compacto (altura 36–40 px), mas com área de toque
  aceitável e foco visível.
- Não usar `overflow-x` como solução principal no celular.

**Mobile (< 768 px)**

- Cada linha vira um card empilhado.
- O `thead` é ocultado; cada célula mostra o rótulo via `data-rotulo`.

```css
@media (max-width: 767px) {
  .tabela-admin thead { display: none; }
  .tabela-admin, .tabela-admin tbody,
  .tabela-admin tr, .tabela-admin td { display: block; width: 100%; }
  .tabela-admin tr {
    margin-bottom: var(--esp-4);
    background: var(--cor-superficie);
    border: 1px solid var(--cor-borda);
    border-radius: var(--raio-lg);
    padding: var(--esp-3);
  }
  .tabela-admin td {
    display: flex;
    justify-content: space-between;
    gap: var(--esp-3);
    padding: var(--esp-2) 0;
    border: 0;
  }
  .tabela-admin td::before {
    content: attr(data-rotulo);
    font-weight: 600;
    color: var(--cor-texto-suave);
  }
}
```

### 6.11 Bloco de contato da secretaria

- Cartão destacado com fundo `--cor-primaria-clara`, borda esquerda verde,
  raio 12 px.
- Título **"Onde retirar"** e o texto D4.
- Telefone e e-mail como links; quebrar linha no celular.
- Não esconder o contato atrás de botão ou acordeão.

### 6.12 Confirmação de exclusão e prévia de foto

- **Exclusão:** usar `window.confirm()` via `assets/js/app.js`. O formulário
  tem `data-confirmar="Excluir este item? A foto também será removida. Esta
  ação não pode ser desfeita."`; o JS apenas intercepta o `submit`.
  - Sem JS, o POST continua funcionando; a proteção real é CSRF + autorização.
  - Não criar modal customizado no MVP.
- **Prévia da foto:** ao escolher o arquivo, o JS lê com `FileReader` e troca a
  imagem de prévia (160 × 120 px). Nenhum upload acontece no navegador.
- Nenhum outro comportamento em JavaScript.

---

## 7. Wireframes

> Desenhos de baixa fidelidade. Os estados (vazio, erro, sucesso) seguem a
> seção 5 de `NAVEGACAO.md` e usam os componentes acima.

### 7.1 Login / Cadastro — celular

```text
┌─────────────────────────────────┐
│ FindIt                  Entrar  │
├─────────────────────────────────┤
│                                 │
│  ┌───────────────────────────┐  │
│  │ Entrar                    │  │
│  │ Acesse o mural de objetos │  │
│  │ achados do campus.        │  │
│  │                           │  │
│  │ E-mail *                  │  │
│  │ [_______________________] │  │
│  │ Senha *                   │  │
│  │ [_______________________] │  │
│  │                           │  │
│  │ [        Entrar       ]   │  │
│  │                           │  │
│  │ Ainda não tem conta?      │  │
│  │ Criar conta               │  │
│  └───────────────────────────┘  │
│                                 │
├─────────────────────────────────┤
│ FindIt — Mural de achados       │
└─────────────────────────────────┘
```

### 7.2 Login / Cadastro — desktop

```text
┌──────────────────────────────────────────────────────────────┐
│ FindIt                                      Entrar           │
├──────────────────────────────────────────────────────────────┤
│                                                              │
│                  ┌──────────────────────────┐                │
│                  │ Entrar                   │                │
│                  │ Acesse o mural de objetos│                │
│                  │ achados do campus.       │                │
│                  │                          │                │
│                  │ E-mail *                 │                │
│                  │ [______________________] │                │
│                  │ Senha *                  │                │
│                  │ [______________________] │                │
│                  │                          │                │
│                  │ [       Entrar       ]   │                │
│                  │                          │                │
│                  │ Ainda não tem conta?     │                │
│                  │ Criar conta              │                │
│                  └──────────────────────────┘                │
│                                                              │
├──────────────────────────────────────────────────────────────┤
│ FindIt — Mural de objetos achados do campus                  │
└──────────────────────────────────────────────────────────────┘
```

O cadastro usa o mesmo cartão, com quatro campos e o botão **Criar conta**.

### 7.3 Mural — celular (375 px)

```text
┌─────────────────────────────────┐
│ FindIt                          │
│ Mural  Administração  Sair      │
├─────────────────────────────────┤
│ Objetos achados                 │
│ 15 objetos no mural             │
│                                 │
│ [Todas] [Mochila] [Eletrônico]  │
│ [Documento] [Chave] [Roupa]     │
│ [Outro]                         │
│                                 │
│ ┌─────────────────────────────┐ │
│ │ [ foto 4:3 ]                │ │
│ │ [Disponível]                │ │
│ │ Mochila azul                │ │
│ │ Mochila · Bloco B           │ │
│ │ 12/12/2026                  │ │
│ └─────────────────────────────┘ │
│                                 │
│ ┌─────────────────────────────┐ │
│ │ [ sem-foto.png ]            │ │
│ │ [Devolvido]                 │ │
│ │ Chave com chaveiro          │ │
│ │ Chave · Bloco G             │ │
│ │ 11/12/2026                  │ │
│ └─────────────────────────────┘ │
│                                 │
│ [‹ Anterior]  1  2  [Próxima ›] │
│                                 │
├─────────────────────────────────┤
│ FindIt — Mural de achados       │
└─────────────────────────────────┘
```

### 7.4 Mural — desktop (≥ 1024 px)

```text
┌──────────────────────────────────────────────────────────────────┐
│ FindIt                         Mural   Administração   Sair      │
├──────────────────────────────────────────────────────────────────┤
│ Objetos achados                    15 objetos no mural           │
│                                                                  │
│ [Todas] [Mochila] [Eletrônico] [Documento] [Chave] [Roupa] [Outro]│
│                                                                  │
│ ┌────────────┐  ┌────────────┐  ┌────────────┐                   │
│ │ [foto 4:3] │  │ [foto 4:3] │  │ [sem foto] │                   │
│ │ Disponível │  │ Devolvido  │  │ Disponível │                   │
│ │ Mochila    │  │ Chave      │  │ Documento  │                   │
│ │ Mochila ·  │  │ Chave ·    │  │ Documento ·│                   │
│ │ Bloco B    │  │ Bloco G    │  │ Bloco A    │                   │
│ │ 12/12/2026 │  │ 11/12/2026 │  │ 10/12/2026 │                   │
│ └────────────┘  └────────────┘  └────────────┘                   │
│                                                                  │
│                   [‹ Anterior]  1  2  [Próxima ›]                │
│                                                                  │
├──────────────────────────────────────────────────────────────────┤
│ FindIt — Mural de objetos achados do campus                      │
└──────────────────────────────────────────────────────────────────┘
```

### 7.5 Detalhe — celular

```text
┌─────────────────────────────────┐
│ FindIt                          │
│ Mural  Administração  Sair      │
├─────────────────────────────────┤
│ ‹ Voltar ao mural               │
│                                 │
│ ┌─────────────────────────────┐ │
│ │ [ foto ampliada 4:3 ]       │ │
│ └─────────────────────────────┘ │
│                                 │
│ Mochila azul                    │
│ [Disponível]                    │
│                                 │
│ Categoria   Mochila             │
│ Local       Bloco B, sala 12    │
│ Data        12/12/2026          │
│                                 │
│ Descrição                       │
│ Mochila azul com caderno e      │
│ estojo. Encontrada no corredor. │
│                                 │
│ ┌─────────────────────────────┐ │
│ │ Onde retirar                │ │
│ │ Secretaria — Bloco G, CAE,  │ │
│ │ sala 38 · (11) 8888-8888 ·  │ │
│ │ secretaria@ifsp.edu.br      │ │
│ │ Seg à Sex, 7h–18h           │ │
│ └─────────────────────────────┘ │
│                                 │
│ Para retirar, procure a         │
│ secretaria no horário de        │
│ atendimento.                    │
│                                 │
│ [       Voltar ao mural      ]  │
├─────────────────────────────────┤
│ FindIt — Mural de achados       │
└─────────────────────────────────┘
```

### 7.6 Detalhe — desktop

```text
┌──────────────────────────────────────────────────────────────────┐
│ FindIt                         Mural   Administração   Sair      │
├──────────────────────────────────────────────────────────────────┤
│ ‹ Voltar ao mural                                                │
│                                                                  │
│ ┌───────────────────────────────┐  ┌───────────────────────────┐ │
│ │                               │  │ Mochila azul              │ │
│ │      [ foto ampliada ]        │  │ [Disponível]              │ │
│ │                               │  │                           │ │
│ │                               │  │ Categoria   Mochila       │ │
│ │                               │  │ Local       Bloco B, 12   │ │
│ │                               │  │ Data        12/12/2026    │ │
│ └───────────────────────────────┘  │                           │ │
│                                    │ Descrição                 │ │
│                                    │ Mochila azul com caderno  │ │
│                                    │ e estojo. Encontrada no   │ │
│                                    │ corredor.                 │ │
│                                    │                           │ │
│                                    │ ┌───────────────────────┐ │ │
│                                    │ │ Onde retirar          │ │ │
│                                    │ │ Secretaria — Bloco G, │ │ │
│                                    │ │ CAE, sala 38          │ │ │
│                                    │ │ (11) 8888-8888        │ │ │
│                                    │ │ secretaria@ifsp.edu.br│ │ │
│                                    │ │ Seg à Sex, 7h–18h     │ │ │
│                                    │ └───────────────────────┘ │ │
│                                    └───────────────────────────┘ │
│                                                                  │
├──────────────────────────────────────────────────────────────────┤
│ FindIt — Mural de objetos achados do campus                      │
└──────────────────────────────────────────────────────────────────┘
```

### 7.7 Admin — lista de itens (desktop)

```text
┌──────────────────────────────────────────────────────────────────────┐
│ FindIt                         Mural   Administração   Sair          │
├──────────────────────────────────────────────────────────────────────┤
│ Itens cadastrados                              [+ Novo item]         │
│ 15 itens                                                             │
│                                                                      │
│ ┌──────┬──────────────┬───────────┬────────────┬──────────┬────────┐ │
│ │ Foto │ Nome         │ Categoria │ Local      │ Status   │ Ações  │ │
│ ├──────┼──────────────┼───────────┼────────────┼──────────┼────────┤ │
│ │ [img]│ Mochila azul │ Mochila   │ Bloco B    │ Disponível│ Editar │ │
│ │      │              │           │ 12/12/2026 │          │ Devolv.│ │
│ │      │              │           │            │          │ Excluir│ │
│ ├──────┼──────────────┼───────────┼────────────┼──────────┼────────┤ │
│ │ [img]│ Chave        │ Chave     │ Bloco G    │ Devolvido│ Editar │ │
│ │      │              │           │ 11/12/2026 │          │ Dispon.│ │
│ │      │              │           │            │          │ Excluir│ │
│ └──────┴──────────────┴───────────┴────────────┴──────────┴────────┘ │
│                                                                      │
├──────────────────────────────────────────────────────────────────────┤
│ FindIt — Mural de objetos achados do campus                          │
└──────────────────────────────────────────────────────────────────────┘
```

> No desenho, os rótulos de ação aparecem abreviados por causa do espaço
> ("Devolv." / "Dispon."). Na interface valem os textos completos:
> **Marcar como devolvido** e **Marcar como disponível**.

### 7.8 Admin — lista de itens (celular, cards)

```text
┌─────────────────────────────────┐
│ FindIt                          │
│ Mural  Administração  Sair      │
├─────────────────────────────────┤
│ Itens cadastrados               │
│ 15 itens                        │
│ [       + Novo item        ]    │
│                                 │
│ ┌─────────────────────────────┐ │
│ │ [thumb] Mochila azul        │ │
│ │ Categoria: Mochila          │ │
│ │ Local: Bloco B · 12/12/2026 │ │
│ │ [Disponível]                │ │
│ │ [Editar] [Devolvido]        │ │
│ │ [Excluir]                   │ │
│ └─────────────────────────────┘ │
│                                 │
│ ┌─────────────────────────────┐ │
│ │ [thumb] Chave               │ │
│ │ Categoria: Chave            │ │
│ │ Local: Bloco G · 11/12/2026 │ │
│ │ [Devolvido]                 │ │
│ │ [Editar] [Disponível]       │ │
│ │ [Excluir]                   │ │
│ └─────────────────────────────┘ │
│                                 │
├─────────────────────────────────┤
│ FindIt — Mural de achados       │
└─────────────────────────────────┘
```

### 7.9 Admin — formulário de item (celular)

```text
┌─────────────────────────────────┐
│ FindIt                          │
│ Mural  Administração  Sair      │
├─────────────────────────────────┤
│ ‹ Cancelar                      │
│ Cadastrar item                  │
│                                 │
│ Nome do objeto *                │
│ [_____________________________] │
│ Categoria *                     │
│ [ Selecione…                 ▾] │
│ Local encontrado *              │
│ [_____________________________] │
│ Data encontrada *               │
│ [ dd/mm/aaaa                ]   │
│ Descrição *                     │
│ [_____________________________] │
│ [_____________________________] │
│ [_____________________________] │
│ Foto *                          │
│ [ Escolher arquivo ]            │
│ JPG, PNG ou WEBP, até 2 MB.     │
│ ┌─────────────────────────────┐ │
│ │      [ prévia 160×120 ]     │ │
│ └─────────────────────────────┘ │
│                                 │
│ [      Cadastrar item       ]   │
│ [         Cancelar          ]   │
│                                 │
├─────────────────────────────────┤
│ FindIt — Mural de achados       │
└─────────────────────────────────┘
```

Na edição, o título vira **Editar item**, o botão vira **Salvar alterações** e
aparece a miniatura da foto atual com o texto **"Se nenhuma foto for enviada, a
atual será mantida."**

### 7.10 Admin — usuários

```text
DESKTOP
┌──────────────────────────────────────────────────────────────────┐
│ FindIt                         Mural   Administração   Sair      │
├──────────────────────────────────────────────────────────────────┤
│ Usuários                                                         │
│ A senha temporária deve ser comunicada presencialmente.          │
│ Não enviamos e-mail.                                             │
│                                                                  │
│ ┌──────────────────────────────────────────────────────────────┐ │
│ │ Usuário *          [ Selecione…                          ▾ ] │ │
│ │ Nova senha *       [_____________________________]           │ │
│ │ Confirmar senha *  [_____________________________]           │ │
│ │ [ Redefinir senha ]                                          │ │
│ └──────────────────────────────────────────────────────────────┘ │
│                                                                  │
│ ┌──────────────┬────────────────────────┬─────────┬───────────┐ │
│ │ Nome         │ E-mail                 │ Perfil  │ Cadastro  │ │
│ ├──────────────┼────────────────────────┼─────────┼───────────┤ │
│ │ Ana Souza    │ ana@aluno.ifsp.edu.br  │ Comum   │ 10/12/2026│ │
│ │ Bruno Lima   │ bruno@ifsp.edu.br      │ Comum   │ 09/12/2026│ │
│ └──────────────┴────────────────────────┴─────────┴───────────┘ │
│                                                                  │
├──────────────────────────────────────────────────────────────────┤
│ FindIt — Mural de objetos achados do campus                      │
└──────────────────────────────────────────────────────────────────┘

CELULAR
┌─────────────────────────────────┐
│ FindIt                          │
│ Mural  Administração  Sair      │
├─────────────────────────────────┤
│ Usuários                        │
│ A senha temporária deve ser     │
│ comunicada presencialmente.     │
│                                 │
│ ┌─────────────────────────────┐ │
│ │ Usuário *                   │ │
│ │ [ Selecione…             ▾] │ │
│ │ Nova senha *                │ │
│ │ [_________________________] │ │
│ │ Confirmar senha *           │ │
│ │ [_________________________] │ │
│ │ [     Redefinir senha    ]  │ │
│ └─────────────────────────────┘ │
│                                 │
│ ┌─────────────────────────────┐ │
│ │ Ana Souza                   │ │
│ │ ana@aluno.ifsp.edu.br       │ │
│ │ Comum · 10/12/2026          │ │
│ └─────────────────────────────┘ │
│                                 │
├─────────────────────────────────┤
│ FindIt — Mural de achados       │
└─────────────────────────────────┘
```

---

## 8. Microcopy e conteúdo

### 8.1 Títulos de página (`<title>`)

| Tela | Título |
|------|--------|
| Login | `Entrar — FindIt` |
| Cadastro | `Criar conta — FindIt` |
| Mural | `Mural — FindIt` |
| Detalhe | `[Nome do objeto] — FindIt` |
| Admin — Itens | `Itens cadastrados — FindIt` |
| Admin — Formulário | `Novo item — FindIt` / `Editar item — FindIt` |
| Admin — Usuários | `Usuários — FindIt` |
| 404 | `Item não encontrado — FindIt` |

### 8.2 Textos fixos

| Contexto | Texto |
|----------|-------|
| Marca | `FindIt` |
| Assinatura | `Mural de objetos achados do campus` |
| Botão de login | `Entrar` |
| Botão de cadastro | `Criar conta` |
| Botão de item novo | `Novo item` / `Cadastrar item` |
| Botão de edição | `Salvar alterações` |
| Ação de status | `Marcar como devolvido` / `Marcar como disponível` |
| Botão destrutivo | `Excluir` |
| Voltar | `Voltar ao mural` / `Cancelar` |
| Filtro | `Todas` + nomes das categorias (D2) |
| Vazio do mural | `Nenhum objeto foi cadastrado ainda.` |
| Vazio de filtro | `Nenhum item encontrado em [Categoria].` |
| 404 | `Item não encontrado.` |
| Contato | Texto D4, sem alterações |

- Datas sempre `dd/mm/aaaa`.
- Contagem com singular/plural correto: `1 objeto`, `2 objetos`.
- Não usar "OK", "Submit" ou "Clique aqui".
- Não abreviar "Administração" no menu desktop; no celular, se necessário,
  manter o texto e deixar quebrar linha.

### 8.3 Confirmação de exclusão

> **Excluir este item?** A foto também será removida. Esta ação não pode ser
> desfeita.

---

## 9. Acessibilidade

Checklist obrigatório:

- [ ] `lang="pt-BR"` no `html`.
- [ ] Um `<h1>` por página; hierarquia de títulos sem pular níveis.
- [ ] `header`, `nav`, `main`, `footer` e `aria-label` no menu e na paginação.
- [ ] Link "Pular para o conteúdo" como primeiro focável.
- [ ] Todo campo com `label` associado; placeholder nunca substitui label.
- [ ] Erros com `aria-invalid` e `aria-describedby`; alertas com `role`.
- [ ] Foco visível em **todos** os elementos interativos (nunca
      `outline: none` sem substituto).
- [ ] Alvos de toque com pelo menos 44 × 44 px.
- [ ] Contraste mínimo 4,5:1 para texto e 3:1 para bordas/foco.
- [ ] Status não comunicado só por cor (selo tem texto).
- [ ] Imagens com `alt`: "Foto de [nome]" ou "Sem foto disponível".
- [ ] Ícones (se houver) com `aria-hidden="true"` e texto acessível.
- [ ] Navegação completa por teclado, na ordem visual.
- [ ] `prefers-reduced-motion` respeitado.
- [ ] Zoom de 200% sem perda de conteúdo ou rolagem horizontal.
- [ ] Mensagens de sucesso/erro legíveis por leitor de tela.

---

## 10. Imagens e arquivos

| Item | Regra |
|------|-------|
| Formatos | JPG, PNG, WEBP |
| Tamanho máximo | 2 MB (D7) |
| Proporção de exibição | 4:3 (card e detalhe), `object-fit: cover` |
| Imagem padrão | `assets/img/sem-foto.png` (800 × 600 px, fundo neutro) |
| Nome no disco | Aleatório, gerado no servidor; nunca o nome original |
| Pasta | `uploads/` com `.htaccess` bloqueando execução |
| Texto alternativo | `Foto de [nome do objeto]`; padrão: `Sem foto disponível` |
| Prévia no formulário | 160 × 120 px, via `FileReader` (apenas visual) |
| Lazy loading | `loading="lazy"` nos cards do mural; detalhe carrega normal |

- Não usar imagens de banco de imagens ou URLs externas.
- Não redimensionar no CSS distorcendo; usar `object-fit`.
- Não exibir foto em tamanho maior que a largura do conteúdo.

---

## 11. Movimento

- Transições curtas: 150–200 ms, `ease`.
- Hover de card: sombra + `translateY(-2px)`.
- Botões: mudança de cor; sem animação de "pulo".
- Nada de carrossel, parallax ou animação de entrada.
- `@media (prefers-reduced-motion: reduce)` desliga transições e animações.

---

## 12. Organização do `estilo.css`

Ordem recomendada no arquivo único:

```text
1.  :root (tokens)
2.  Reset leve e box-sizing
3.  Base (body, títulos, links, imagens)
4.  Utilitários (.container, .visualmente-oculto, .pular-link)
5.  Cabeçalho e menu
6.  Rodapé
7.  Alertas
8.  Botões
9.  Formulários
10. Selos
11. Mural e cards
12. Filtro e paginação
13. Estado vazio
14. Detalhe do item e contato
15. Tabela administrativa
16. Responsivo (media queries no fim de cada bloco ou seção única)
```

**Convenção de classes:** bloco + elemento com hífen, modificador com `--`.
Exemplos: `.cartao`, `.cartao-foto`, `.cartao-titulo`, `.botao--primario`,
`.alerta--erro`, `.tabela-admin`, `.campo-erro`.

- Nada de estilo inline (exceto caso justificado e autorizado).
- Nada de `!important` fora de `prefers-reduced-motion`.
- Nada de seletor por ID para estilo.
- Evitar aninhamento profundo (máximo 3 níveis).
- Comentários em português apenas para separar blocos.

**Classes utilitárias permitidas**

```css
.container {
  width: 100%;
  max-width: var(--largura-conteudo);
  margin-inline: auto;
  padding-inline: 16px;
}

@media (min-width: 640px) {
  .container { padding-inline: 24px; }
}

.visualmente-oculto {
  position: absolute;
  width: 1px;
  height: 1px;
  padding: 0;
  margin: -1px;
  overflow: hidden;
  clip: rect(0 0 0 0);
  white-space: nowrap;
  border: 0;
}
```

---

## 13. Checklist de aceite visual

- [ ] A 375 px não existe rolagem horizontal em nenhuma tela.
- [ ] O mural mostra 1 coluna no celular, 2 no tablet e 3–4 no desktop.
- [ ] Todos os botões e links de menu têm alvo de toque ≥ 44 px.
- [ ] Foco de teclado visível em botões, links, campos e chips.
- [ ] Login e cadastro são cartões centrados, legíveis e com botão de largura
      total no celular.
- [ ] Cards mantêm a proporção da foto e não distorcem.
- [ ] Selos "Disponível" e "Devolvido" são distinguíveis por texto e cor.
- [ ] A tabela administrativa vira cards legíveis no celular.
- [ ] Estado vazio, sucesso e erro usam os componentes definidos.
- [ ] Flash aparece no topo e não cobre o menu.
- [ ] Contato da secretaria está completo e com links `tel:`/`mailto:`.
- [ ] Nenhuma cor, espaçamento ou fonte fora dos tokens.
- [ ] Nenhum estilo inline, framework, CDN ou fonte externa.
- [ ] `app.js` só faz confirmação de exclusão e prévia de foto.
- [ ] A página funciona sem JavaScript (exceto a confirmação e a prévia).
- [ ] Contraste AA verificado nas cores de texto, botões e selos.

---

## 14. Fora do escopo visual

Não implementar no MVP:

- Tema escuro ou alternância de tema.
- Menu "hambúrguer" com animação.
- Modal customizado (usar `confirm()` nativo).
- Ícones de biblioteca, fontes externas ou SVG decorativo complexo.
- Carrossel, parallax, skeleton, spinner ou animação de entrada.
- Gráficos, dashboards ou badges de notificação.
- Impressão ou exportação em PDF.
- Ilustrações personalizadas além da imagem padrão `sem-foto.png`.

> Se alguma dessas necessidades surgir, parar e confirmar antes de implementar
> (regra do `AGENTS.md`).
