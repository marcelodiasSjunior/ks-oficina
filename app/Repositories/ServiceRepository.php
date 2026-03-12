<?php

namespace App\Repositories;

use App\Models\Service;

class ServiceRepository
{
    public function __construct(
        private Service $model
    ) {}

    /**
     * Retorna todos os serviços ativos para a home
     */
    public function getActiveServices()
    {
        return $this->model
            ->active()
            ->get();
    }

    /**
     * Retorna serviço por slug
     */
    public function findBySlug(string $slug): ?Service
    {
        return $this->model
            ->where('slug', $slug)
            ->first();
    }

    /**
     * Retorna serviços paginados para o admin
     */
    public function paginate(int $perPage = 15)
    {
        return $this->model
            ->orderBy('order')
            ->paginate($perPage);
    }

    /**
     * Cria ou atualiza serviço
     */
    public function save(Service $service, array $data): Service
    {
        $service->fill($data);
        $service->save();
        
        return $service;
    }

    /**
     * Remove serviço
     */
    public function delete(Service $service): bool
    {
        return $service->delete();
    }

    /**
     * Atualiza ordem dos serviços
     */
    public function updateOrder(array $items): void
    {
        foreach ($items as $item) {
            $this->model->where('id', $item['id'])->update(['order' => $item['order']]);
        }
    }
}