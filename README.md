# FindIt

Mural web de objetos achados do campus IFSP (MVP F1-F5).

## O que o sistema faz

- Cadastro e login com e-mail institucional `@ifsp.edu.br` / subdomínios.
- Mural de itens achados com paginação, filtro por categoria e detalhe do item.
- Área administrativa (secretaria) para cadastrar, editar, alterar status e remover itens do mural (exclusão lógica), além de redefinir senha de usuários.

## Requisitos

- XAMPP com Apache e MySQL/MariaDB.
- PHP 8.2 (o projeto foi validado com o PHP do XAMPP).
- Navegador.

## Como executar (XAMPP)

1. Coloque a pasta do projeto em `C:\xampp\htdocs\FindIt` (ou clone este repositório dentro de `htdocs`).
2. Copie a configuração de exemplo:
   - `includes/config.example.php` -> `includes/config.php`
   - ajuste as credenciais do MySQL se necessário (o padrão do XAMPP usa `root` sem senha).
3. Inicie **Apache** e **MySQL** no XAMPP Control Panel.
4. Importe o banco (phpMyAdmin -> Importar), nesta ordem:
   - `sql/schema.sql`
   - `sql/seed.sql`
5. Acesse: `http://localhost/FindIt/`

> Observação: `includes/config.php` é local e não deve ser commitado.

## Contas de demonstração (seed local)

- Secretaria (admin): `secretaria@ifsp.edu.br` / `FindIt@2026`
- Usuário comum: `joao@aluno.ifsp.edu.br` / `FindIt@2026`

## Estrutura principal

- `index.php` — mural (lista, filtro e paginação).
- `item.php` — detalhe do item.
- `login.php` / `cadastro.php` / `logout.php` — autenticação.
- `admin/` — administração de itens e usuários.
- `includes/` — configuração, conexão PDO, auth, helpers e layout.
- `sql/` — `schema.sql` e `seed.sql`.
- `uploads/` — fotos enviadas pelo sistema (não versionadas).

## Regras do projeto

- Escopo e decisões: `PRODUCT.md` e `PLANO.md`.
- Convenções, segurança e testes: `AGENTS.md`.
- Somente F1-F5; sem frameworks, sem dependências externas além da exceção de CDN registrada no `PLANO.md` (D10).
