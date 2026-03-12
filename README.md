# 🚗 KS OFICINA - Sistema de Gestão

<div align="center">
  <h3>Sistema completo de gestão para oficina mecânica com e-commerce</h3>
  <p>Desenvolvido com Laravel 10, PHP 8.2 e Docker</p>
</div>

---

## 🚀 Início Rápido (Windows)

### Instalação Automática com PowerShell:

```powershell
cd C:\temp
.\setup.ps1
```

**Pronto!** O sistema estará diPRonível em http://localhost:8080

### Credenciais de Acesso:
- **Admin:** admin@ksoficina.com / admin123
- **PHPMyAdmin:** http://localhost:8081 (root/root)

---

## 🎯 Funcionalidades Principais

### 📦 Painel Administrativo
- ✅ **Dashboard** com métricas e alertas de estoque
- ✅ **CRUD Completo de Produtos** com upload de imagens
- ✅ **Gestão de Categorias** para organização
- ✅ **Cadastro de Fornecedores** com dados completos
- ✅ **Controle de Estoque** com alertas automáticos
- ✅ **Preços Promocionais** e produtos em destaque
- ✅ **Sistema de Autenticação** seguro

### 🛍️ Loja Virtual (Frontend)
- ✅ **Home Page** com produtos em destaque
- ✅ **Catálogo de Produtos** com filtros e busca
- ✅ **Páginas Institucionais** (Sobre, Serviços)
- ✅ **Carrinho de Compras** funcional
- ✅ **Finalização via WhatsApp** automática
- ✅ **Design RePRonsivo** para todos os diPRositivos
- ✅ **Sem necessidade de cadastro** para clientes

---

## 🛠️ Tecnologias Utilizadas

| Tecnologia | Versão | Descrição |
|------------|--------|-----------|
| **PHP** | 8.2 | Linguagem de programação |
| **Laravel** | 10.x | Framework PHP |
| **MySQL** | 8.0 | Banco de dados |
| **Nginx** | Alpine | Servidor web |
| **Docker** | Latest | Containerização |
| **Docker Compose** | Latest | Orquestração |

---

## 📋 Pré-requisitos

- ✅ **Docker Desktop** instalado e rodando
- ✅ **PowerShell** (vem com Windows)
- ✅ Portas livres: 8080, 8081, 3306

### Verificar instalação:
```powershell
docker --version
docker-compose --version
```

---

## 🎨 Identidade Visual

```css
Cores Principais:
  - Verde Escuro: #2E6B49
  - Branco: #FFFFFF
  - Cinza: #666666

Tipografia:
  - Títulos: Impact (Regular)
  - Textos: Prompt (Semibold)
```

---

## 📂 Estrutura do Projeto (Arquitetura Limpa)

```
ks-oficina/
│
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/          # Área administrativa
│   │   │   │   ├── DashboardController.php
│   │   │   │   ├── ProductController.php
│   │   │   │   ├── CategoryController.php
│   │   │   │   └── SupplierController.php
│   │   │   │
│   │   │   └── Frontend/       # Área pública
│   │   │       ├── HomeController.php
│   │   │       ├── ProductController.php
│   │   │       └── CartController.php
│   │   │
│   │   └── Middleware/
│   │       └── AdminMiddleware.php      # Proteção do admin
│   │
│   ├── Models/                 # Eloquent Models
│   │   ├── Product.php
│   │   ├── Category.php
│   │   ├── Supplier.php
│   │   └── User.php
│   │
│   ├── Repositories/           # Repository Pattern
│   │   ├── ProductRepository.php
│   │   ├── CategoryRepository.php
│   │   └── SupplierRepository.php
│   │
│   └── Services/               # Business Logic
│       ├── ProductService.php
│       ├── CategoryService.php
│       ├── SupplierService.php
│       └── CartService.php
│
├── database/
│   ├── migrations/             # Estrutura do banco
│   └── seeders/                # Dados iniciais
│
├── docker/
│   ├── nginx/                  # Configuração Nginx
│   └── php/                    # Configuração PHP
│
├── resources/
│   └── views/
│       ├── layouts/            # Templates base
│       ├── admin/              # Views do admin
│       └── frontend/           # Views públicas
│
└── routes/
    └── web.php                 # Rotas da aplicação
```

---

## 🌐 Acessos ao Sistema

| Serviço | URL | Descrição |
|---------|-----|-----------|
| 🏠 **Site** | http://localhost:8080 | Loja virtual |
| 🔐 **Admin** | http://localhost:8080/admin | Painel administrativo |
| 🗄️ **PHPMyAdmin** | http://localhost:8081 | Gestão do banco |

---

## ⚡ Comandos Úteis

### Gerenciamento do Sistema:

```powershell
# Iniciar sistema
docker-compose up -d

# Parar sistema
docker-compose down

# Ver logs em tempo real
docker-compose logs -f app

# Reiniciar aplicação
docker-compose restart app

# Acessar terminal do container
docker-compose exec app bash
```

### Comandos Laravel (dentro do container):

```bash
# Limpar todos os caches
php artisan optimize:clear

# Executar migrations
php artisan migrate

# Popular banco de dados
php artisan db:seed

# Criar link para storage (uploads)
php artisan storage:link

# Ver todas as rotas
php artisan route:list
```

### Banco de Dados:

```powershell
# Resetar banco (ATENÇÃO: apaga tudo!)
docker-compose exec app php artisan migrate:fresh --seed

# Backup do banco
docker-compose exec db mysqldump -u ks_user -psecret ks_oficina > backup_$(Get-Date -Format 'yyyyMMdd_HHmmss').sql

# Restaurar backup
Get-Content backup.sql | docker-compose exec -T db mysql -u ks_user -psecret ks_oficina
```

---

## 🔧 Configuração

### Personalizar número do WhatsApp:

Edite o arquivo `.env`:
```env
WHATSAPP_NUMBER=5511999999999  # Seu número com DDI + DDD
```

### Outras configurações importantes:

```env
# URL da aplicação
APP_URL=http://localhost:8080

# Configurações do banco
DB_HOST=db
DB_DATABASE=ks_oficina
DB_USERNAME=ks_user
DB_PASSWORD=secret
```

---

## 🐛 Troubleshooting

### Erro: "Port already in use"
```powershell
# Verificar o que está usando a porta
netstat -ano | findstr :8080

# Parar processo (substitua PID pelo número retornado)
taskkill /PID <PID> /F
```

### Erro: "Permission denied"
```powershell
docker-compose exec app chmod -R 775 storage bootstrap/cache
```

### Imagens não aparecem
```powershell
docker-compose exec app php artisan storage:link
```

### Página em branco
```powershell
docker-compose logs app
docker-compose exec app php artisan optimize:clear
```

---

## 📚 Documentação Adicional

- 📖 [Guia Completo de Instalação](GUIA_INSTALACAO.md)
- 🔗 [Documentação Laravel](https://laravel.com/docs)
- 🐳 [Documentação Docker](https://docs.docker.com)

---

## 🔒 Segurança

⚠️ **IMPORTANTE antes de colocar em produção:**

1. Altere TODAS as senhas padrão
2. Configure `APP_DEBUG=false` no `.env`
3. Gere nova `APP_KEY`: `php artisan key:generate`
4. Configure HTTPS/SSL
5. Atualize dependências: `composer update`

---

## 📦 Dados Iniciais (Seeders)

O sistema vem com dados de exemplo:

- ✅ 1 Usuário administrador
- ✅ 6 Categorias de produtos
- ✅ 3 Fornecedores
- ✅ 6 Produtos de exemplo

Para resetar: `docker-compose exec app php artisan migrate:fresh --seed`

---

## 🎓 Arquitetura

Este projeto segue princípios de:

- ✅ **Clean Architecture** - Separação clara de rePRonsabilidades
- ✅ **Repository Pattern** - Abstração de acesso a dados
- ✅ **Service Layer** - Lógica de negócios isolada
- ✅ **MVC** - Model-View-Controller
- ✅ **SOLID** - Princípios de design orientado a objetos

---

## 📝 Licença

Este projeto está sob a licença MIT.

---

<div align="center">
  <p>Desenvolvido para <strong>KS OFICINA</strong></p>
  <p>🚗 ⚙️ 🔧</p>
</div>
