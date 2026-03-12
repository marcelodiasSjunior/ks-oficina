<?php

namespace App\Services;

use App\Repositories\ProductRepository;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ProductService
{
    public function __construct(
        protected ProductRepository $repository
    ) {}

    public function getAllProducts()
    {
        return $this->repository->all();
    }

    public function getPaginatedProducts(int $perPage = 15)
    {
        return $this->repository->paginate($perPage);
    }

    public function getProduct(int $id)
    {
        return $this->repository->findById($id);
    }

    public function getProductBySlug(string $slug)
    {
        return $this->repository->findBySlug($slug);
    }

    public function createProduct(array $data)
    {
        $data['slug'] = Str::slug($data['name']);

        if (isset($data['image'])) {
            $data['image'] = $this->uploadImage($data['image']);
        }

        return $this->repository->create($data);
    }

    public function updateProduct(int $id, array $data)
    {
        if (isset($data['name'])) {
            $data['slug'] = Str::slug($data['name']);
        }

        if (isset($data['image']) && $data['image']) {
            $product = $this->repository->findById($id);
            if ($product && $product->image) {
                $this->deleteImage($product->image);
            }
            $data['image'] = $this->uploadImage($data['image']);
        }

        return $this->repository->update($id, $data);
    }

    public function deleteProduct(int $id)
    {
        $product = $this->repository->findById($id);

        if ($product && $product->image) {
            $this->deleteImage($product->image);
        }

        return $this->repository->delete($id);
    }

    public function getActiveProducts(int $perPage = 12)
    {
        return $this->repository->getActiveProducts($perPage);
    }

    public function getFeaturedProducts(int $limit = 6)
    {
        return $this->repository->getFeaturedProducts($limit);
    }

    public function getProductsByCategory(int $categoryId, int $perPage = 12)
    {
        return $this->repository->getProductsByCategory($categoryId, $perPage);
    }

    public function searchProducts(string $search, int $perPage = 12)
    {
        return $this->repository->searchProducts($search, $perPage);
    }

    public function getLowStockProducts()
    {
        return $this->repository->getLowStockProducts();
    }

    protected function uploadImage($image): string
    {
        return $image->store('products', 'public');
    }

    protected function deleteImage(string $path): void
    {
        if (Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }

    // Adicione no ProductService
    public function getProductForCart(int $id)
    {
        return $this->repository->findForCart($id);
    }
}
