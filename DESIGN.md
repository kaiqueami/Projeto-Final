# DESIGN.md — Diretrizes visuais e componentes (MVP FindIt)

> Complementa `NAVEGACAO.md` (telas, fluxos e estados) e respeita as regras de
> `AGENTS.md`: CSS único em `assets/css/estilo.css`, JS mínimo em
> `assets/js/app.js`, sem frameworks, sem CDN, sem fontes externas e sem estilo
> inline.
>
> **Objetivo visual:** um mural institucional simples, confiável e legível, que
> funcione bem no celular (375 px) e no computador.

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
- Admin é apenas a conta do seed `secretaria@ifsp.edu.br` (D8); ter e-mail
  institucional não concede esse perfil.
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
