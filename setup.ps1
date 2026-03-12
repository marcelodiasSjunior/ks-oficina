# Setup KS Oficina - Windows PowerShell Script

Write-Host "========================================" -ForegroundColor Green
Write-Host "  KS OFICINA - Setup Automático" -ForegroundColor Green
Write-Host "========================================" -ForegroundColor Green
Write-Host ""

# Verificar se Docker está rodando
Write-Host "📋 Verificando Docker..." -ForegroundColor Cyan
docker ps > $null 2>&1
if ($LASTEXITCODE -ne 0) {
    Write-Host "❌ Docker não está rodando. Por favor, inicie o Docker Desktop." -ForegroundColor Red
    exit 1
}
Write-Host "✅ Docker está rodando" -ForegroundColor Green
Write-Host ""

# Copiar arquivo .env se não existir
if (-not (Test-Path ".env")) {
    Write-Host "📄 Copiando arquivo .env..." -ForegroundColor Cyan
    Copy-Item ".env.example" ".env"
    Write-Host "✅ Arquivo .env criado" -ForegroundColor Green
} else {
    Write-Host "ℹ️ Arquivo .env já existe" -ForegroundColor Yellow
}
Write-Host ""

# Construir e iniciar containers
Write-Host "🐳 Construindo e iniciando containers Docker..." -ForegroundColor Cyan
docker-compose up -d --build
if ($LASTEXITCODE -ne 0) {
    Write-Host "❌ Erro ao iniciar containers" -ForegroundColor Red
    exit 1
}
Write-Host "✅ Containers iniciados" -ForegroundColor Green
Write-Host ""

# Aguardar banco de dados estar pronto
Write-Host "⏳ Aguardando banco de dados (15 segundos)..." -ForegroundColor Cyan
Start-Sleep -Seconds 15
Write-Host "✅ Banco de dados pronto" -ForegroundColor Green
Write-Host ""

# Instalar dependências do Composer
Write-Host "📦 Instalando dependências do Composer..." -ForegroundColor Cyan
docker-compose exec -T app composer install --no-interaction
if ($LASTEXITCODE -ne 0) {
    Write-Host "❌ Erro ao instalar dependências" -ForegroundColor Red
    exit 1
}
Write-Host "✅ Dependências instaladas" -ForegroundColor Green
Write-Host ""

# Gerar chave da aplicação
Write-Host "🔑 Gerando chave da aplicação..." -ForegroundColor Cyan
docker-compose exec -T app php artisan key:generate --force
Write-Host "✅ Chave gerada" -ForegroundColor Green
Write-Host ""

# Executar migrations
Write-Host "🗄️ Executando migrations..." -ForegroundColor Cyan
docker-compose exec -T app php artisan migrate --force
if ($LASTEXITCODE -ne 0) {
    Write-Host "❌ Erro ao executar migrations" -ForegroundColor Red
    exit 1
}
Write-Host "✅ Migrations executadas" -ForegroundColor Green
Write-Host ""

# Executar seeders
Write-Host "🌱 Executando seeders..." -ForegroundColor Cyan
docker-compose exec -T app php artisan db:seed --force
Write-Host "✅ Seeders executados" -ForegroundColor Green
Write-Host ""

# Criar link simbólico para storage
Write-Host "🔗 Criando link do storage..." -ForegroundColor Cyan
docker-compose exec -T app php artisan storage:link
Write-Host "✅ Link criado" -ForegroundColor Green
Write-Host ""

# Limpar cache
Write-Host "🧹 Limpando cache..." -ForegroundColor Cyan
docker-compose exec -T app php artisan optimize:clear
Write-Host "✅ Cache limpo" -ForegroundColor Green
Write-Host ""

Write-Host "========================================" -ForegroundColor Green
Write-Host "  ✅ SETUP CONCLUÍDO COM SUCESSO!" -ForegroundColor Green
Write-Host "========================================" -ForegroundColor Green
Write-Host ""
Write-Host "🌐 ACESSOS:" -ForegroundColor Cyan
Write-Host "   - Aplicação: http://localhost:8080" -ForegroundColor White
Write-Host "   - Admin: http://localhost:8080/admin" -ForegroundColor White
Write-Host "   - PHPMyAdmin: http://localhost:8081" -ForegroundColor White
Write-Host ""
Write-Host "🔐 CREDENCIAIS ADMIN:" -ForegroundColor Cyan
Write-Host "   - Email: admin@ksoficina.com" -ForegroundColor White
Write-Host "   - Senha: admin123" -ForegroundColor White
Write-Host ""
Write-Host "📝 COMANDOS ÚTEIS:" -ForegroundColor Cyan
Write-Host "   - Parar containers: docker-compose down" -ForegroundColor White
Write-Host "   - Ver logs: docker-compose logs -f app" -ForegroundColor White
Write-Host "   - Acessar container: docker-compose exec app bash" -ForegroundColor White
Write-Host ""
