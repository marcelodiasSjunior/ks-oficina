<?php

namespace App\Repositories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class ProductRepository
{
    public function __construct(
        protected Product $model
    ) {}

    public function all(): Collection
    {
        return $this->model->with(['category', 'supplier'])->get();
    }

    public function paginate(int $perPage = 15): LengthAwarePaginator
    {
        return $this->model->with(['category', 'supplier'])
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }

    public function findById(int $id): ?Product
    {
        return $this->model->with(['category', 'supplier'])->find($id);
    }

    public function findBySlug(string $slug): ?Product
    {
        return $this->model->with(['category', 'supplier'])
            ->where('slug', $slug)
            ->first();
    }

    public function create(array $data): Product
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data): bool
    {
        $product = $this->findById($id);
        return $product ? $product->update($data) : false;
    }

    public function delete(int $id): bool
    {
        $product = $this->findById($id);
        return $product ? $product->delete() : false;
    }

    public function getActiveProducts(int $perPage = 12): LengthAwarePaginator
    {
        return $this->model->with(['category', 'supplier'])
            ->active()
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }

    public function getFeaturedProducts(int $limit = 6): Collection
    {
        return $this->model->with(['category', 'supplier'])
            ->active()
            ->featured()
            ->limit($limit)
            ->get();
    }

    public function getProductsByCategory(int $categoryId, int $perPage = 12): LengthAwarePaginator
    {
        return $this->model->with(['category', 'supplier'])
            ->active()
            ->where('category_id', $categoryId)
            ->paginate($perPage);
    }

    public function searchProducts(string $search, int $perPage = 12): LengthAwarePaginator
    {
        return $this->model->with(['category', 'supplier'])
            ->active()
            ->where(function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('sku', 'like', "%{$search}%");
            })
            ->paginate($perPage);
    }

    public function getLowStockProducts(): Collection
    {
        return $this->model->with(['category', 'supplier'])
            ->whereColumn('stock_quantity', '<=', 'min_stock')
            ->get();
    }

    /**
     * Método SUPER OTIMIZADO para o carrinho
     * Carrega APENAS os campos necessários, SEM relações
     */
    // Em ProductRepository.php, adicione cache para produtos do carrinho
    public function findForCart(int $id): ?Product
    {
        static $cache = [];

        if (!isset($cache[$id])) {
            $cache[$id] = $this->model
                ->select([
                    'id',
                    'name',
                    'sale_price',
                    'promotional_price',
                    'stock_quantity',
                    'is_active'
                ])
                ->where('id', $id)
                ->where('is_active', true)
                ->first();
        }

        return $cache[$id];
    }

    /**
     * Método otimizado para lista de produtos (index)
     * Carrega apenas o necessário da categoria
     */
    public function getActiveProductsOptimized(int $perPage = 12): LengthAwarePaginator
    {
        return $this->model
            ->select([
                'products.id',
                'products.name',
                'products.slug',
                'products.sale_price',
                'products.promotional_price',
                'products.stock_quantity',
                'products.image',
                'products.category_id'
            ])
            ->with(['category' => function ($query) {
                $query->select(['id', 'name']); // ✅ Apenas id e nome da categoria
            }])
            ->active()
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }
}
