# CRUD de Clientes em PHP com Arquivo TXT

Aplicação web em **PHP** que implementa autenticação por sessão e cadastro/consulta/exclusão de clientes utilizando **persistência em arquivo de texto (`dados/clientes.txt`)**, ideal para demonstrar manipulação de arquivos e controle de sessão sem necessidade de banco de dados.

## Principais Recursos

- Autenticação via sessão PHP (`login.php`, `logout.php`, `config.php`)
- Proteção das páginas internas pela função `verificaLogin()`
- Listagem de clientes lidos diretamente de `dados/clientes.txt` (`painel.php`)
- Cadastro de novos clientes gravados no arquivo texto (`cliente_novo.php`)
- Visualização detalhada (`mostra_cliente.php`) e exclusão de registros (`cliente_excluir.php`)
- Configuração de fuso horário (`America/Sao_Paulo`)

## Tecnologias Utilizadas

- PHP 8+ (Sessions, manipulação de arquivos)
- HTML5
- Persistência em arquivo delimitado (`;`)

## Credenciais de Demonstração

Para fins didáticos, o login padrão configurado em `login.php` é:
- **Usuário:** `admin`
- **Senha:** `123`

> **Nota:** em ambientes de produção, substitua credenciais fixas por armazenamento em banco de dados com `password_hash` / `password_verify`.

## Como Executar

1. Clone o repositório:
   ```bash
   git clone https://github.com/gabrielkayatt/crud-clientes-php-txt.git
   ```
2. Certifique-se de que o PHP tenha permissão de leitura e escrita na pasta `dados/`.
3. Inicie o servidor embutido do PHP:
   ```bash
   php -S localhost:8000
   ```
4. Acesse `http://localhost:8000` e faça login com as credenciais de demonstração acima.

## Estrutura do Projeto

```text
crud-txt/
├── dados/
│   └── clientes.txt        # Registro de exemplo (formato id;nome;email;fone)
├── cliente_excluir.php     # Exclusão de cliente
├── cliente_novo.php        # Cadastro de novo cliente
├── config.php              # Inicialização de sessão e middleware de login
├── index.php               # Ponto de entrada / redirecionamento
├── login.php               # Tela e validação de login
├── logout.php              # Encerramento de sessão
├── mostra_cliente.php      # Detalhes de um cliente
└── painel.php              # Painel de listagem de clientes
```

## Licença

Projeto desenvolvido para fins de estudo e portfólio.
