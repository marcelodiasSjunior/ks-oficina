<?php

namespace App\Repositories;

use App\Models\Category;
use App\Models\Product;
use App\Models\Service;
use App\Models\Supplier;
use Illuminate\Database\Eloquent\Collection;

class DashboardRepository
{
    public function __construct(
        private Product $product,
        private Category $category,
        private Supplier $supplier,
        private Service $service
    ) {}

    public function getOverviewStats(): array
    {
        return [
            'products_total' => $this->product->count(),
            'categories_total' => $this->category->count(),
            'suppliers_total' => $this->supplier->count(),
            'services_total' => $this->service->count(),
            'services_active' => $this->service->where('is_active', true)->count(),
            'low_stock_total' => $this->product->whereColumn('stock_quantity', '<=', 'min_stock')->count(),
        ];
    }

    public function getLowStockProducts(int $limit = 5): Collection
    {
        return $this->product
            ->with(['category'])
            ->whereColumn('stock_quantity', '<=', 'min_stock')
            ->orderBy('stock_quantity')
            ->limit($limit)
            ->get();
    }
}