# 🚀 KS OFICINA - Guia Completo de Instalação e Uso

## 📋 Índice
1. [Pré-requisitos](#pré-requisitos)
2. [Instalação](#instalação)
3. [Configuração](#configuração)
4. [Uso do Sistema](#uso-do-sistema)
5. [Estrutura do Projeto](#estrutura-do-projeto)
6. [Comandos Úteis](#comandos-úteis)
7. [Troubleshooting](#troubleshooting)

---

## 🔧 Pré-requisitos

Antes de começar, certifique-se de ter instalado:

- **Docker Desktop** (versão 20.10 ou superior)
- **Docker Compose** (versão 2.0 ou superior)
- **Git** (opcional, para clonar o repositório)

### Verificar instalação:

```powershell
docker --version
docker-compose --version
```

---

## 📦 Instalação

### Passo 1: Clone ou baixe o projeto

Se você tem Git instalado:
```powershell
git clone <repository-url>
cd ks-oficina
```

Ou simplesmente extraia os arquivos do projeto na pasta `C:\temp`

### Passo 2: Execute o script de setup

**No PowerShell (como Administrador):**

```powershell
cd C:\temp
.\setup.ps1
```

O script irá automaticamente:
- ✅ Verificar se o Docker está rodando
- ✅ Criar arquivo de configuração (.env)
- ✅ Construir e iniciar os containers
- ✅ Instalar dependências do PHP
- ✅ Executar migrations do banco de dados
- ✅ Popular banco com dados iniciais
- ✅ Configurar permissões e links

### Passo 3: Aguarde a conclusão

O processo leva cerca de 3-5 minutos na primeira vez. Você verá mensagens de progresso em verde quando cada etapa for concluída.

---

## ⚙️ Configuração

### Configurações Importantes no `.env`:

```env
# URL da aplicação
APP_URL=http://localhost:8080

# Banco de dados (já configurado)
DB_HOST=db
DB_DATABASE=ks_oficina
DB_USERNAME=ks_user
DB_PASSWORD=secret

# WhatsApp para finalização de pedidos
WHATSAPP_NUMBER=5511999999999  # ⚠️ ALTERE PARA SEU NÚMERO
```

### Alterar número do WhatsApp:

1. Abra o arquivo `.env`
2. Localize a linha `WHATSAPP_NUMBER`
3. Altere para seu número com código do país (ex: 5511999999999)
4. Salve o arquivo

---

## 🌐 Uso do Sistema

### Acessos:

| Serviço | URL | Descrição |
|---------|-----|-----------|
| **Site Principal** | http://localhost:8080 | Área pública do site |
| **Painel Admin** | http://localhost:8080/admin | Área administrativa |
| **PHPMyAdmin** | http://localhost:8081 | Gerenciamento do banco |

### Credenciais Padrão:

**Administrador:**
- **Email:** admin@ksoficina.com
- **Senha:** admin123

⚠️ **IMPORTANTE:** Altere a senha padrão após o primeiro login!

---

## 📂 Estrutura do Projeto

```
ks-oficina/
├── app/                        # Código da aplicação
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/         # Controllers do painel admin
│   │   │   └── Frontend/      # Controllers do site público
│   │   └── Middleware/        # Middlewares (autenticação, etc)
│   ├── Models/                # Models Eloquent (Product, Category, etc)
│   ├── Repositories/          # Repositories para acesso a dados
│   └── Services/              # Lógica de negócios
│
├── database/
│   ├── migrations/            # Estrutura do banco de dados
│   └── seeders/               # Dados iniciais
│
├── docker/                    # Configurações Docker
│   ├── nginx/                 # Configuração do Nginx
│   └── php/                   # Configuração do PHP
│
├── public/                    # Arquivos públicos (imagens, CSS)
│
├── resources/
│   └── views/                 # Templates Blade
│       ├── admin/             # Views do painel admin
│       ├── frontend/          # Views do site público
│       └── layouts/           # Layouts base
│
├── routes/
│   └── web.php               # Definição de rotas
│
├── docker-compose.yml        # Orquestração dos containers
└── .env                      # Configurações do ambiente
```

---

## 🎯 Funcionalidades Principais

### 📦 Área Administrativa (/admin)

1. **Dashboard**
   - Visão geral do sistema
   - Produtos com estoque baixo
   - Estatísticas gerais

2. **Gestão de Produtos**
   - ✅ Criar, editar, excluir produtos
   - ✅ Upload de imagens
   - ✅ Controle de estoque
   - ✅ Preços normais e promocionais
   - ✅ Produtos em destaque

3. **Gestão de Categorias**
   - ✅ Organizar produtos por categoria
   - ✅ Ativar/desativar categorias

4. **Gestão de Fornecedores**
   - ✅ Cadastro completo
   - ✅ Dados de contato
   - ✅ Vinculação com produtos

### 🛍️ Área do Cliente (Site Público)

1. **Home**
   - Produtos em destaque
   - Categorias
   - Apresentação da empresa

2. **Produtos**
   - Listagem com filtros
   - Busca por nome/categoria
   - Detalhes do produto

3. **Carrinho**
   - Adicionar/remover produtos
   - Atualizar quantidades
   - Finalização via WhatsApp

4. **Páginas Institucionais**
   - Sobre Nós
   - Serviços

---

## 🔨 Comandos Úteis

### Gerenciamento de Containers:

```powershell
# Iniciar containers
docker-compose up -d

# Parar containers
docker-compose down

# Ver logs em tempo real
docker-compose logs -f app

# Reiniciar containers
docker-compose restart

# Rebuild completo
docker-compose up -d --build
```

### Comandos Laravel (dentro do container):

```powershell
# Acessar o container
docker-compose exec app bash

# Dentro do container:

# Executar migrations
php artisan migrate

# Popular banco de dados
php artisan db:seed

# Limpar cache
php artisan cache:clear
php artisan config:clear
php artisan view:clear

# Criar link simbólico para storage
php artisan storage:link

# Ver rotas diPRoníveis
php artisan route:list
```

### Banco de Dados:

```powershell
# Resetar banco (CUIDADO: apaga todos os dados!)
docker-compose exec app php artisan migrate:fresh --seed

# Backup do banco
docker-compose exec db mysqldump -u ks_user -psecret ks_oficina > backup.sql

# Restaurar backup
docker-compose exec -T db mysql -u ks_user -psecret ks_oficina < backup.sql
```

---

## 🐛 Troubleshooting

### Problema: Docker não inicia

**Solução:**
1. Verifique se Docker Desktop está rodando
2. Reinicie o Docker Desktop
3. Verifique se as portas 8080, 8081 e 3306 não estão em uso

```powershell
# Verificar portas em uso
netstat -ano | findstr :8080
netstat -ano | findstr :3306
```

### Problema: Erro "Permission denied" ao executar migrations

**Solução:**
```powershell
# Dar permissões corretas
docker-compose exec app chmod -R 775 storage bootstrap/cache
docker-compose exec app chown -R www-data:www-data storage bootstrap/cache
```

### Problema: Imagens não aparecem

**Solução:**
```powershell
# Criar link simbólico
docker-compose exec app php artisan storage:link
```

### Problema: Página em branco

**Solução:**
```powershell
# Ver logs de erro
docker-compose logs app

# Limpar cache
docker-compose exec app php artisan optimize:clear
```

### Problema: Não consigo fazer login no admin

**Solução:**
```powershell
# Recriar usuário admin
docker-compose exec app php artisan db:seed --class=UserSeeder
```

---

## 🔒 Segurança

### Para Produção:

1. **Altere todas as senhas padrão**
   ```env
   DB_PASSWORD=sua_senha_forte_aqui
   ```

2. **Gere nova APP_KEY**
   ```powershell
   docker-compose exec app php artisan key:generate
   ```

3. **Desabilite debug**
   ```env
   APP_DEBUG=false
   ```

4. **Configure HTTPS**

5. **Atualize dependências regularmente**
   ```powershell
   docker-compose exec app composer update
   ```

---

## 📱 Customização

### Alterar Cores:

Edite o arquivo `resources/views/layouts/app.blade.php`:

```css
:root {
    --verde-escuro: #2E6B49;  /* Cor principal */
    --branco: #FFFFFF;         /* Cor secundária */
    --cinza: #666666;          /* Cor de texto */
}
```

### Adicionar Logo:

1. Coloque sua logo em `public/images/logo.png`
2. Edite `resources/views/layouts/app.blade.php`
3. Substitua a seção do logo

### Alterar Informações de Contato:

Edite diretamente em:
- Header: `resources/views/layouts/app.blade.php`
- Footer: `resources/views/layouts/app.blade.php`
- Página Sobre: `resources/views/frontend/about.blade.php`

---

## 📞 Suporte

Em caso de dúvidas:
1. Verifique a seção de [Troubleshooting](#troubleshooting)
2. Consulte os logs: `docker-compose logs -f`
3. Revise a documentação do Laravel: https://laravel.com/docs

---

## 📝 Licença

Este projeto está sob a licença MIT.

---

**Desenvolvido para KS Oficina** 🚗⚙️
