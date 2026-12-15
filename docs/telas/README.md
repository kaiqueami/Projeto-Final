# Protótipo visual — telas do FindIt

Representação estática das telas descritas em `NAVEGACAO.md` e `DESIGN.md`.
Serve para revisar hierarquia, textos, componentes e estados antes de implementar
as fases F1–F5 em PHP.

## Como abrir

Abra `docs/telas/index.html` no navegador (pelo Apache do XAMPP ou diretamente).
A galeria mostra as capturas em celular e computador e leva para cada tela
navegável.

- Galeria: `index.html`
- Estados e mensagens: `estados.html`
- Capturas: `capturas/` (390×844 e 1440×900)

## Telas

| Tela | Arquivo | Acesso |
|------|---------|--------|
| Login | `login.html` | visitante |
| Cadastro | `cadastro.html` | visitante |
| Mural | `mural.html` | logado |
| Detalhe do item | `item.html` | logado |
| Detalhe devolvido (variação) | `item-devolvido.html` | logado |
| Admin — Itens | `admin-itens.html` | admin |
| Admin — Novo item | `item-form.html` | admin |
| Admin — Editar item | `item-form-editar.html` | admin |
| Admin — Usuários | `admin-usuarios.html` | admin |
| Estados e mensagens | `estados.html` | documentação |

Ações sem tela (`logout`, `item-salvar`, `item-excluir`, `item-status`) não têm
mockup próprio: o resultado delas aparece como flash nas telas acima.

## O que é real e o que é encenação

- **Real:** estrutura HTML, CSS responsivo, textos, estados, foco visível,
  rótulos, imagens SVG e navegação por links.
- **Encenado:** os formulários não gravam nada. Eles enviam `POST` para uma
  página `.html` apenas para simular o redirecionamento; não há PHP, sessão,
  banco, upload real, CSRF de verdade ou confirmação de exclusão. A prévia da
  foto no formulário de cadastro é ilustrativa: o seletor nativo não carrega um
  arquivo de verdade.
- **Menu:** as telas de usuário comum (`mural.html`, `item.html`,
  `item-devolvido.html`) mostram apenas **Mural** e **Sair**. As telas de
  administração mostram **Administração** (visão da secretaria). A galeria
  `index.html` leva direto às telas de administração.
- **Acesso:** só `secretaria@ifsp.edu.br` tem perfil admin. Qualquer outro e-mail
  institucional válido (D1) cria conta comum; o cadastro recusa o e-mail da
  secretaria. No protótipo isso aparece em `estados.html`; na implementação,
  `exigirAdmin()` verificará o perfil, não o domínio do e-mail.
- **Dados:** nomes, e-mails, datas, fotos e senhas são fictícios. O bloco de
  contato usa o contato fixo D4 definido no `PLANO.md`.
- **CSS:** `estilo.css` é exclusivo do protótipo. A implementação de produção
  usa `assets/css/estilo.css`, conforme o `AGENTS.md`.

## Escopo

Somente F1–F5. O protótipo não inclui tema escuro, menu “hambúrguer”, modal
customizado, biblioteca de ícones, fonte externa, spinner, skeleton, chat,
notificação, e-mail, API ou recuperação de senha.
