<?php

namespace App\Services;

use App\Repositories\CategoryRepository;
use Illuminate\Support\Str;

class CategoryService
{
    public function __construct(
        protected CategoryRepository $repository
    ) {}

    public function getAllCategories()
    {
        return $this->repository->all();
    }

    public function getActiveCategories()
    {
        return $this->repository->getActive();
    }

    public function getCategory(int $id)
    {
        return $this->repository->findById($id);
    }

    public function getCategoryBySlug(string $slug)
    {
        return $this->repository->findBySlug($slug);
    }

    public function createCategory(array $data)
    {
        $data['slug'] = Str::slug($data['name']);
        return $this->repository->create($data);
    }

    public function updateCategory(int $id, array $data)
    {
        if (isset($data['name'])) {
            $data['slug'] = Str::slug($data['name']);
        }
        return $this->repository->update($id, $data);
    }

    public function deleteCategory(int $id)
    {
        return $this->repository->delete($id);
    }
}
