<?php

namespace App\Services;

use App\Models\Service;
use App\Repositories\ServiceRepository;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class ServiceService
{
    public function __construct(
        private ServiceRepository $serviceRepository
    ) {}

    /**
     * Retorna serviços para exibição na home
     */
    public function getHomeServices()
    {
        return $this->serviceRepository->getActiveServices();
    }

    /**
     * Retorna serviços paginados para admin
     */
    public function getAdminServices(int $perPage = 15)
    {
        return $this->serviceRepository->paginate($perPage);
    }

    /**
     * Cria serviço
     */
    public function createService(array $data): Service
    {
        $payload = $this->preparePayload($data);

        if (isset($data['image']) && $data['image'] instanceof UploadedFile) {
            $payload['image_path'] = $this->storeImage($data['image']);
        }

        $service = new Service();
        return $this->serviceRepository->save($service, $payload);
    }

    /**
     * Atualiza serviço
     */
    public function updateService(Service $service, array $data): Service
    {
        $payload = $this->preparePayload($data);

        if (isset($data['image']) && $data['image'] instanceof UploadedFile) {
            if (!empty($service->image_path)) {
                Storage::disk('public')->delete($service->image_path);
            }

            $payload['image_path'] = $this->storeImage($data['image']);
        }

        return $this->serviceRepository->save($service, $payload);
    }

    /**
     * Remove serviço e imagem relacionada
     */
    public function deleteService(Service $service): bool
    {
        if (!empty($service->image_path)) {
            Storage::disk('public')->delete($service->image_path);
        }

        return $this->serviceRepository->delete($service);
    }

    /**
     * Atualiza ordem dos serviços
     */
    public function reorderServices(array $items): void
    {
        $this->serviceRepository->updateOrder($items);
    }

    private function preparePayload(array $data): array
    {
        return [
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'items' => $data['items'],
            'icon' => $data['icon'] ?? null,
            'order' => $data['order'] ?? 0,
            'is_active' => (bool)($data['is_active'] ?? false),
        ];
    }

    private function storeImage(UploadedFile $image): string
    {
        return $image->store('services', 'public');
    }
}