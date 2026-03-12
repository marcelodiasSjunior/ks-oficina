<?php

namespace App\Repositories;

use App\Models\Supplier;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class SupplierRepository
{
    public function __construct(
        protected Supplier $model
    ) {}

    public function all(): Collection
    {
        return $this->model->withCount('products')->get();
    }

    public function paginate(int $perPage = 15): LengthAwarePaginator
    {
        return $this->model->withCount('products')
            ->orderBy('name')
            ->paginate($perPage);
    }

    public function getActive(): Collection
    {
        return $this->model->active()->orderBy('name')->get();
    }

    public function findById(int $id): ?Supplier
    {
        return $this->model->withCount('products')->find($id);
    }

    public function create(array $data): Supplier
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data): bool
    {
        $supplier = $this->findById($id);
        return $supplier ? $supplier->update($data) : false;
    }

    public function delete(int $id): bool
    {
        $supplier = $this->findById($id);
        return $supplier ? $supplier->delete() : false;
    }
}
