<?php

namespace App\Repositories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Collection;

class CategoryRepository
{
    public function __construct(
        protected Category $model
    ) {}

    public function all(): Collection
    {
        return $this->model->withCount('products')->get();
    }

    public function getActive(): Collection
    {
        return $this->model->active()->withCount('products')->get();
    }

    public function findById(int $id): ?Category
    {
        return $this->model->withCount('products')->find($id);
    }

    public function findBySlug(string $slug): ?Category
    {
        return $this->model->where('slug', $slug)->first();
    }

    public function create(array $data): Category
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data): bool
    {
        $category = $this->findById($id);
        return $category ? $category->update($data) : false;
    }

    public function delete(int $id): bool
    {
        $category = $this->findById($id);
        return $category ? $category->delete() : false;
    }
}
