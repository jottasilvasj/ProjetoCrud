# Projeto CRUD

Aplicação web CRUD desenvolvida em PHP para cadastrar, listar, pesquisar, atualizar e excluir registros em um banco MySQL.

## Funcionalidades

- Cadastro de registros
- Listagem completa
- Pesquisa por nome
- Atualização por código
- Exclusão por código
- Interface responsiva em HTML e CSS

## Tecnologias

- PHP
- MySQL
- HTML5
- CSS3
- PDO
- JavaScript

## Pré-requisitos

- PHP 8 ou superior
- MySQL ou MariaDB
- Extensão PDO MySQL habilitada
- Servidor local, como XAMPP, Laragon ou PHP Built-in Server

## Como executar

1. Clone o repositório:

```bash
git clone https://github.com/jottasilvasj/ProjetoCrud.git
cd ProjetoCrud
```

2. Importe o arquivo `JoDa.sql` no MySQL.

3. Configure o banco em `conexao.php`:

```php
$servidor = "localhost";
$banco = "dbteste";
$usuario = "root";
$senha = "sua_senha";
$porta = "3306";
```

4. Inicie o projeto em um servidor PHP:

```bash
php -S localhost:8000
```

5. Acesse:

```text
http://localhost:8000/index.html
```

## Estrutura dos arquivos

| Arquivo | Responsabilidade |
|---|---|
| `index.html` | Menu principal |
| `crud_cada.html` | Formulário de cadastro |
| `cada.php` | Processamento do cadastro |
| `listar.html` | Interface da listagem |
| `listar.php` | API JSON para listar registros |
| `pesquisar.html` | Formulário de pesquisa |
| `pesquisar.php` | Exibição dos resultados |
| `atualizar.html` | Interface de atualização |
| `atualizar.php` | Consulta e atualização |
| `excluir.html` | Interface de exclusão |
| `excluir.php` | Processamento da exclusão |
| `conexao.php` | Conexão PDO com MySQL |
| `JoDa.sql` | Estrutura do banco de dados |

## Observações de segurança

Não publique senhas reais no repositório. Para ambientes diferentes do desenvolvimento local, utilize variáveis de ambiente ou um arquivo de configuração fora do diretório público.
