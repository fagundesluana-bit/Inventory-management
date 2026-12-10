# Inventory Management System

Sistema administrativo de controle de estoque desenvolvido com PHP 8+, MySQL, PDO e arquitetura MVC.

## Funcionalidades
- Login administrativo e criação segura do primeiro administrador.
- Dashboard com total de produtos, valor estimado do estoque, itens com estoque baixo e movimentações recentes.
- Cadastro, listagem, edição, visualização e exclusão de produtos.
- SKU único, categoria, descrição, preço de custo, preço de venda, quantidade e estoque mínimo.
- Pesquisa por nome/SKU, filtros por categoria e situação do estoque.
- Paginação.
- Entradas e saídas de estoque com validação para impedir saldo negativo.
- Histórico de movimentações com tipo, quantidade, observação, data e administrador responsável.
- Registro de movimentação inicial ao cadastrar produto com saldo.
- Ajuste de estoque não altera o cadastro do produto silenciosamente: toda alteração gera movimentação.
- Proteção CSRF, consultas preparadas PDO, escape de saída HTML e validação no servidor.
- Interface responsiva com a mesma identidade visual do Projeto 1.

## Requisitos
- XAMPP (Apache, MySQL e PHP 8+).
- PDO MySQL habilitado.

## Instalação no XAMPP
1. Extraia `02-inventory-management` em `C:\xampp\htdocs`.
2. Inicie Apache e MySQL.
3. Acesse `http://localhost/phpmyadmin`.
4. Importe `database/schema.sql`. O banco criado será `inventory_management_completo`, sem alterar o banco antigo `inventory_management`.
5. Confira usuário e senha em `config/database.php` (padrão XAMPP: `root` e senha vazia).
6. Abra `http://localhost/02-inventory-management/public/setup.php` e crie o primeiro administrador.
7. Acesse `http://localhost/02-inventory-management/public/` e faça login.

## Segurança
- Não existe senha padrão.
- O instalador inicial é bloqueado automaticamente depois que o primeiro administrador é criado.
- Em produção, use HTTPS, segredos fora da pasta pública, backups e controles adicionais de acesso.

## Estrutura
- `app/Core`: autenticação, CSRF e funções auxiliares.
- `app/Models`: consultas e regras de persistência.
- `app/Controllers`: fluxo e validação das operações.
- `app/Views`: telas do sistema.
- `config`: conexão com o banco.
- `database`: estrutura SQL.
- `public`: ponto de entrada e arquivos públicos.
