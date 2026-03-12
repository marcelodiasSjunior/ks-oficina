#!/bin/bash

set -euo pipefail

echo "🚀 Iniciando setup do KS Oficina..."

if ! docker info >/dev/null 2>&1; then
    echo "❌ Docker não está acessível. Inicie o Docker Desktop e tente novamente."
    exit 1
fi

if command -v docker-compose >/dev/null 2>&1; then
    COMPOSE_CMD=(docker-compose)
elif docker compose version >/dev/null 2>&1; then
    COMPOSE_CMD=(docker compose)
else
    echo "❌ Docker Compose não encontrado (docker-compose ou docker compose)."
    exit 1
fi

# Copiar .env se não existir
if [ ! -f .env ]; then
    echo "📄 Copiando arquivo .env..."
    cp .env.example .env
fi

# Subir containers
echo "🐳 Iniciando containers Docker..."
"${COMPOSE_CMD[@]}" up -d --build

# Aguardar banco de dados estar pronto
echo "⏳ Aguardando banco de dados..."
DB_READY=0
for i in {1..30}; do
    if "${COMPOSE_CMD[@]}" exec -T db mysqladmin ping -h127.0.0.1 -uroot -proot --silent >/dev/null 2>&1; then
        DB_READY=1
        break
    fi
    sleep 2
done

if [ "$DB_READY" -ne 1 ]; then
    echo "❌ Banco de dados não ficou pronto a tempo."
    exit 1
fi

# Instalar dependências
echo "📦 Instalando dependências do Composer..."
"${COMPOSE_CMD[@]}" exec -T app composer install --no-interaction --prefer-dist

# Gerar chave da aplicação apenas se necessário
if ! grep -q '^APP_KEY=base64:' .env; then
    echo "🔑 Gerando chave da aplicação..."
    "${COMPOSE_CMD[@]}" exec -T app php artisan key:generate --force
else
    echo "🔑 Chave da aplicação já existe."
fi

# Executar migrations
echo "🗄️ Executando migrations..."
"${COMPOSE_CMD[@]}" exec -T app php artisan migrate --force

# Executar seeders
echo "🌱 Executando seeders..."
"${COMPOSE_CMD[@]}" exec -T app php artisan db:seed --force

# Criar link simbólico para storage
if [ -L public/storage ] || [ -e public/storage ]; then
    echo "🔗 Link do storage já existe."
else
    echo "🔗 Criando link do storage..."
    "${COMPOSE_CMD[@]}" exec -T app php artisan storage:link
fi

# Instalar dependências NPM e build assets
if "${COMPOSE_CMD[@]}" exec -T app sh -lc 'command -v npm >/dev/null 2>&1'; then
    echo "📦 Instalando dependências NPM..."
    "${COMPOSE_CMD[@]}" exec -T app npm install

    echo "🎨 Compilando assets..."
    "${COMPOSE_CMD[@]}" exec -T app npm run build
else
    echo "⚠️ npm não encontrado no container app. Pulando instalação/build de assets."
fi

echo ""
echo "✅ Setup concluído com sucesso!"
echo ""
echo "🌐 Acessos:"
echo "   - Aplicação: http://localhost:8080"
echo "   - Admin: http://localhost:8080/admin"
echo "   - PHPMyAdmin: http://localhost:8081"
echo ""
echo "🔐 Credenciais Admin:"
echo "   - Email: admin@ksoficina.com"
echo "   - Senha: admin123"
echo ""
