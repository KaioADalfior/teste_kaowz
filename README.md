# teste_kaowz

ERP Kaowz: do pedido pago ao envio, num sistema só. Laravel 13 + MySQL/MariaDB, rodando localmente no XAMPP.

## Rodar no XAMPP (Windows)

Pré-requisitos: XAMPP com **PHP 8.4.1 ou mais novo** instalado em `C:\xampp` e internet na primeira instalação.

1. Abra o **XAMPP Control Panel** e clique em **Start** no **MySQL**. O Apache não é necessário.
2. Dê dois cliques em `xampp\instalar.bat`. O script:
   - confere a versão do PHP e as extensões. Se faltar `zip`, `gd` ou `intl`, ele pergunta se pode ativá-las no `php.ini` do XAMPP e faz um backup antes;
   - baixa o Composer para `xampp\composer.phar` e instala as dependências;
   - cria o `.env`, a chave da aplicação e o banco `erp_kaowz`;
   - roda as migrations e cria o usuário inicial.
3. Dê dois cliques em `xampp\iniciar.bat`. O sistema abre em http://127.0.0.1:8000.

**Login inicial:** usuário `desenvolvedor`, senha `desenvolvedor`. O usuário só é criado fora de produção (`APP_ENV` diferente de `production`).

Se o XAMPP estiver em outra pasta, rode `set XAMPP_DIR=D:\xampp` no mesmo terminal antes de chamar os scripts.

## Scripts

| Script | O que faz |
| --- | --- |
| `xampp\instalar.bat` | Primeira instalação. Pode ser rodado de novo sem perder dados. |
| `xampp\iniciar.bat` | Confere o MySQL, aplica migrations novas e sobe o servidor na porta 8000. |
| `xampp\testar.bat` | Roda os testes automáticos. Aceita filtros: `xampp\testar.bat --filter=LoginTest`. |
| `xampp\resetar-banco.bat` | Apaga e recria o banco local, com o usuário inicial e o catálogo inicial da Kaowz. Pede confirmação. |
| `xampp\remover-papelaria.bat` | Apaga os arquivos que sobraram do sistema da papelaria. Lista tudo e pede confirmação. |

## Como o sistema está organizado

- **Menu** (`config/kaowz.php`): todos os módulos da Lista de requisitos e das Melhorias, na ordem do caminho do pedido. Cada item aponta para a tela pronta ou, enquanto ela não existe, para uma janela com a fase do plano e os requisitos.
- **Janelas**: toda tela abre numa janela sobre o painel (`public/js/kaowz-janelas.js`), que dá para arrastar, maximizar, minimizar e manter várias abertas. As telas usam `layouts/janela.blade.php`; o painel e o menu, `layouts/app.blade.php`.
- **Estilo**: `public/css/kaowz.css`.
- **Pronto na Fase 1**: catálogo (modelos, aços, acabamentos, empunhaduras, bainhas, cores de bainha, caixas) e clientes (pessoa física e marca parceira).

O catálogo inicial (`CatalogoKaowzSeeder`) traz os itens citados nos documentos da Kaowz. Só PDC, SVK, SW e G10 são códigos reais (do exemplo de SKU); os demais são fictícios, para demonstração, e devem ser trocados na tela do catálogo. Com o catálogo já carregado, o seeder apenas preenche códigos que estejam vazios, sem alterar o que foi editado. Itens sem código aparecem como "A confirmar".

## Testes

Os testes usam SQLite em memória (`phpunit.xml`) e não tocam no banco do XAMPP. Ficam em `tests/`:

- `tests/Feature/Auth/LoginTest.php`: login, bloqueio após 3 tentativas, logout e usuário inicial.
- `tests/Feature/CatalogoTest.php`: cadastros do catálogo, código do SKU, inativação.
- `tests/Feature/ClienteTest.php`: CPF/CNPJ válidos e únicos, marca parceira, busca.
- `tests/Feature/ShellTest.php`: menu, janelas dos módulos, busca e ausência das rotas da papelaria.
- `tests/Unit/DocumentoTest.php`: dígitos verificadores de CPF e CNPJ.

## Banco de dados

Configuração no `.env` (padrão do XAMPP: `root` sem senha):

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=erp_kaowz
DB_USERNAME=root
DB_PASSWORD=
```

O phpMyAdmin do XAMPP fica em http://localhost/phpmyadmin (precisa do Apache ligado).

## Servidor (EasyPanel)

O deploy usa o `Dockerfile` da raiz (PHP 8.4 + Apache). A cada deploy, o `docker-entrypoint.sh` espera o banco, roda as migrations e cria o administrador inicial (`UsuarioInicialSeeder`).

Variáveis de ambiente do app no EasyPanel:

```
APP_NAME="ERP Kaowz"
APP_ENV=production
APP_DEBUG=false
APP_KEY=base64:...            # gere com: php artisan key:generate --show
APP_URL=https://seu-dominio
APP_LOCALE=pt_BR
APP_TIMEZONE=America/Sao_Paulo

DB_CONNECTION=mysql
DB_HOST=<host interno do MySQL no EasyPanel>
DB_PORT=3306
DB_DATABASE=erp_kaowz
DB_USERNAME=<usuário do MySQL>
DB_PASSWORD=<senha do MySQL>

SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=database
LOG_CHANNEL=stderr
LOG_LEVEL=error

ADMIN_NAME="Seu nome"
ADMIN_USERNAME=seu.usuario
ADMIN_EMAIL=seu@email
ADMIN_PASSWORD=<senha forte>
```

- O administrador só é criado no primeiro deploy; depois, troque a senha em "Meu perfil".
- O catálogo inicial da Kaowz é carregado no primeiro deploy (só com o catálogo vazio).
- Com `APP_ENV` diferente de `production` (ex.: `staging`), o deploy também cria `desenvolvedor` / `desenvolvedor`. Use isso só em ambiente de teste.
- Crie um volume (Mounts) para `/var/www/html/storage/app/public`, onde ficam os arquivos enviados.

`docker/nginx/docker-compose.yml` sobe app + MySQL + phpMyAdmin fora do EasyPanel, se precisar.
