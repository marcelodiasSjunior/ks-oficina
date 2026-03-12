<?php

namespace App\Services;

use App\Repositories\SupplierRepository;

class SupplierService
{
    public function __construct(
        protected SupplierRepository $repository
    ) {}

    public function getAllSuppliers()
    {
        return $this->repository->all();
    }

    public function getPaginatedSuppliers(int $perPage = 15)
    {
        return $this->repository->paginate($perPage);
    }

    public function getActiveSuppliers()
    {
        return $this->repository->getActive();
    }

    public function getSupplier(int $id)
    {
        return $this->repository->findById($id);
    }

    public function createSupplier(array $data)
    {
        return $this->repository->create($data);
    }

    public function updateSupplier(int $id, array $data)
    {
        return $this->repository->update($id, $data);
    }

    public function deleteSupplier(int $id)
    {
        return $this->repository->delete($id);
    }
}
