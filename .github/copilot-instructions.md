
# KS Oficina – AI Agent Instructions

## Project Summary
KS Oficina is a Laravel 10 e-commerce and workshop management system for auto repair shops, containerized with Docker (PHP 8.2, MySQL 8.0, Nginx). It features an admin panel (inventory, suppliers) and a customer-facing shop. All business logic follows a strict Service–Repository–Model pattern.

## Architecture & Patterns
- **Models** ([app/Models/]): Define relationships, scopes (e.g., `Product::active()`)
- **Repositories** ([app/Repositories/]): Centralize DB queries, eager loading, pagination
- **Services** ([app/Services/]): Orchestrate business logic, file uploads, integrations; never query DB directly
- **Controllers** ([app/Http/Controllers/Admin/], [app/Http/Controllers/Frontend/]): Thin, inject services

**Data flow example:**
Controller → ProductService → ProductRepository → Product (with relations)

**Key models:**
- Product: belongs to Category & Supplier; has `active()`, `featured()` scopes
- Category: has many Products
- Supplier: has many Products
- User: admin authentication only
- Product pricing: use `$product->getCurrentPrice()` (checks promotion first)

## Developer Workflows
- **Setup:** Run `./setup.ps1` (Windows) to build containers, install dependencies, migrate, seed, and link storage
- **Access:**
	- App: http://localhost:8080
	- Admin: http://localhost:8080/admin (admin@ksoficina.com / admin123)
	- PHPMyAdmin: http://localhost:8081 (root/root)
- **Docker commands:**
	- Migrate: `docker-compose exec -T app php artisan migrate`
	- Seed: `docker-compose exec -T app php artisan db:seed --class=ProductSeeder`
	- Tinker: `docker-compose exec -T app php artisan tinker`
	- Composer: `docker-compose exec -T app composer require <package>`
- **Frontend build:**
	- Dev: `npm run dev` (Vite, auto-rebuild)
	- Prod: `npm run build`

## Implementation Conventions
- **Service–Repository–Model:** All business logic flows through this pattern. Never query DB in controllers or services directly.
- **Repositories:** Always eager load relations (e.g., `with(['category', 'supplier'])`).
- **File uploads:** Use `ProductService` and Storage facade. Images in `storage/app/public/products/`; link with `php artisan storage:link`.
- **Admin resources:**
	1. Make model: `php artisan make:model YourModel -m`
	2. Make repository: [app/Repositories/YourRepository.php]
	3. Make service: [app/Services/YourService.php]
	4. Make controller: `php artisan make:controller Admin/YourController --resource`
	5. Add routes in [routes/web.php] under admin middleware
- **Product price logic:**
	- `$product->getCurrentPrice()` returns `promotional_price` if set, else `sale_price`
	- `$product->hasPromotion()`, `$product->isLowStock()`

## Data & Views
- **Seeding order:** See [database/seeders/DatabaseSeeder.php] (User, Category, Supplier, Product)
- **Schema:** [schema.sql]
- **Blade views:**
	- Layouts: [resources/views/layouts/]
	- Admin: [resources/views/admin/]
	- Frontend: [resources/views/frontend/]
	- Assets: [resources/css/app.css], [resources/js/]

## Testing & Quality
- **Tests:** `docker-compose exec -T app php artisan test`
- **Code style:** `docker-compose exec -T app php vendor/bin/pint`

## Common Pitfalls
1. Never query DB in controllers/services—always use repositories
2. Always eager load relations in repositories
3. Use Storage/asset() helpers for file paths
4. Edit files locally (Docker volumes sync)
5. Cart is session-based and not persistent (by design)

## Quick Reference
| Purpose | File/Dir |
|---------|----------|
| Routes | routes/web.php |
| Migrations | database/migrations/ |
| Models | app/Models/ |
| Services | app/Services/ |
| Repositories | app/Repositories/ |
| Admin Controllers | app/Http/Controllers/Admin/ |
| Frontend Controllers | app/Http/Controllers/Frontend/ |
| Blade Views | resources/views/ |
| DB Config | config/database.php |
| Setup Script | setup.ps1 |

## UI/UX
* Always apply premium UI/UX principles
* Favor readability, hierarchy, and maintainability
* Work incrementally and preserve existing behavior
