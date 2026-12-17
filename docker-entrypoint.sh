#!/bin/sh
set -e

echo "==> Iniciando container..."

# O .env NÃO existe dentro da imagem (está no .dockerignore, e está certo
# que esteja). Por isso, nunca tentamos escrever nele em runtime.
if [ -z "$APP_KEY" ]; then
    echo "AVISO: variável de ambiente APP_KEY não definida."
    echo "Gerando uma chave temporária em memória. Configure APP_KEY no Easypanel para não perder sessões a cada deploy."
    export APP_KEY=$(php artisan key:generate --show)
fi

php artisan storage:link || true

# Confirma de verdade que o link ficou criado e aponta pro lugar certo —
# se cair aqui, uploads de imagem vão parecer "funcionar" no navegador
# (o preview é local, via FileReader) mas sumir depois do reload, porque
# a URL pública não encontra o arquivo de verdade.
if [ -L /var/www/html/public/storage ]; then
    echo "==> storage:link OK -> $(readlink -f /var/www/html/public/storage)"
else
    echo "AVISO: /var/www/html/public/storage não é um link simbólico válido."
    echo "Uploads de imagem provavelmente vão retornar 404. Verifique se"
    echo "'public/storage' não existe como pasta real no deploy."
fi

php artisan config:cache
php artisan route:cache
php artisan view:cache

echo "==> Verificando conexão com o banco (host: ${DB_HOST:-nao definido}, porta: ${DB_PORT:-nao definida}, banco: ${DB_DATABASE:-nao definido}, usuario: ${DB_USERNAME:-nao definido})..."

# Teste de conexão via PDO puro — não usa Artisan nem nenhuma extensão
# além do pdo_mysql, então não é afetado por dependências indiretas
# (como a extensão "intl" que o comando "db:show" do Artisan exige).
cat > /tmp/wait-db.php << 'PHP'
<?php
try {
    new PDO(
        sprintf('mysql:host=%s;port=%s;dbname=%s', getenv('DB_HOST'), getenv('DB_PORT'), getenv('DB_DATABASE')),
        getenv('DB_USERNAME'),
        getenv('DB_PASSWORD')
    );
    exit(0);
} catch (Throwable $e) {
    fwrite(STDERR, $e->getMessage().PHP_EOL);
    exit(1);
}
PHP

MAX_TRIES=30
i=0
until php /tmp/wait-db.php > /tmp/db_check.log 2>&1; do
    i=$((i + 1))

    if [ "$i" -ge "$MAX_TRIES" ]; then
        echo "ERRO: não foi possível conectar ao banco após $MAX_TRIES tentativas. Último erro:"
        cat /tmp/db_check.log
        exit 1
    fi

    if [ $((i % 5)) -eq 0 ]; then
        echo "Ainda sem conexão na tentativa $i/$MAX_TRIES. Último erro:"
        cat /tmp/db_check.log
    else
        echo "Banco indisponível, tentando novamente em 2s... ($i/$MAX_TRIES)"
    fi

    sleep 2
done

echo "==> Banco conectado."

php artisan migrate --force

# Administrador inicial: criado uma única vez, a partir das variáveis
# ADMIN_USERNAME / ADMIN_PASSWORD / ADMIN_NAME / ADMIN_EMAIL do EasyPanel.
# Se o usuário já existe, a senha dele nunca é alterada aqui.
php artisan db:seed --class=UsuarioInicialSeeder --force

# Catálogo inicial da Kaowz (valores dos documentos). Só carrega com o
# catálogo vazio; depois, vale o que for editado na tela.
php artisan db:seed --class=CatalogoKaowzSeeder --force

# Fora de produção (APP_ENV diferente de "production"), carrega também o
# usuário desenvolvedor/desenvolvedor, para testes.
if [ "${APP_ENV:-production}" != "production" ]; then
    echo "==> APP_ENV=${APP_ENV}: carregando usuário de teste."
    php artisan db:seed --force
fi

echo "==> Subindo Apache..."
exec "$@"