# PRODUCT.md — Mural de Objetos Achados do Campus

> Documento de definição de produto (MVP) gerado a partir das decisões confirmadas
> com o solicitante. Serve como referência única de escopo para o desenvolvimento
> ao longo do curso.

---

## 1. Problema

No campus, objetos perdidos por estudantes, professores e funcionários são
entregues à secretaria, mas não há um canal centralizado e confiável para que
as pessoas descubram se o seu item foi encontrado. A comunicação informal
(boca a boca, grupos de mensagem, cartazes) é lenta, descentralizada e não
garante que apenas membros da instituição tenham acesso às informações.

**Consequência:** objetos ficam esquecidos na secretaria e pessoas perdem tempo
procurando sem saber onde consultar.

**Objetivo do produto:** oferecer um mural digital, acessível apenas a membros
da instituição, onde a secretaria registra os objetos achados e os demais
usuários consultam para localizar o seu item e saber como retirá-lo.

---

## 2. Público

| Perfil | Descrição | Permissões |
|--------|-----------|------------|
| **Usuário comum** | Estudante, professor ou funcionário com e-mail institucional. | Somente leitura: consulta o mural, filtra por categoria e vê o detalhe dos itens (incluindo o contato fixo da secretaria). Não cadastra, edita nem exclui nada. |
| **Secretaria** | Funcionário responsável pelo recebimento e guarda dos objetos. Perfil administrativo (adm). | Todas as ações de um administrador: cadastrar, editar, excluir e marcar itens como devolvidos; redefinir a senha de usuários comuns. |

**Restrição de acesso:** todas as páginas exigem login. O cadastro de usuário
comum é aberto, mas **restrito ao domínio de e-mail institucional** configurado
(ex.: `@escola.edu.br`). Visitantes sem sessão são redirecionados ao login.

---

## 3. Escopo

### 3.1 Stack e ambiente (confirmado)

- **Front-end:** HTML, CSS, JavaScript.
- **Back-end:** PHP (puro, sem framework).
- **Banco de dados:** MySQL/MariaDB.
- **Ambiente:** XAMPP / localhost.
- **Sessão:** `$_SESSION` do PHP (sem "lembrar de mim").

### 3.2 Funcionalidades essenciais (MVP — 5)

| # | Funcionalidade | Descrição resumida | Depende de |
|---|----------------|--------------------|------------|
| **F1** | Autenticação e controle de acesso | Cadastro de usuário comum restrito ao domínio institucional + login + logout + bloqueio de páginas sem sessão + retorno à página original após login. | seed da secretaria |
| **F2** | Consultar mural (autenticado) | Lista paginada de objetos achados com foto, nome, categoria, local, data e status. | F1 |
| **F3** | Filtrar o mural por categoria | Filtro por categoria combinado com paginação e refletido na URL. | F2 |
| **F4** | Ver o detalhe de um item | Página com foto ampliada, descrição completa, local, data, status e contato fixo da secretaria. | F2 |
| **F5** | CRUD de itens + redefinir senha (secretaria) | Cadastrar, editar, excluir e marcar como devolvido; redefinir senha de usuário comum. | F1 (perfil secretaria); alimenta F2 |

### 3.3 Ordem de implementação sugerida
