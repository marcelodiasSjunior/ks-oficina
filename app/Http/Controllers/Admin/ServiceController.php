<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Services\ServiceService;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function __construct(
        private ServiceService $serviceService
    ) {}

    /**
     * Lista todos os serviços
     */
    public function index()
    {
        $services = $this->serviceService->getAdminServices();
        return view('admin.services.index', compact('services'));
    }

    /**
     * Formulário de criação
     */
    public function create()
    {
        return view('admin.services.create');
    }

    /**
     * Armazena novo serviço
     */
    public function store(Request $request)
    {
        $request->merge([
            'is_active' => $request->boolean('is_active'),
        ]);

        $validated = $request->validate([
            'name' => 'required|max:255',
            'description' => 'nullable|max:500',
            'items' => 'required|array|min:1',
            'items.*' => 'required|string|max:255',
            'icon' => 'nullable|string|max:50',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
            'order' => 'nullable|integer|min:0',
            'is_active' => 'boolean'
        ]);

        $this->serviceService->createService($validated);

        return redirect()
            ->route('admin.services.index')
            ->with('success', 'Serviço criado com sucesso!');
    }

    /**
     * Formulário de edição
     */
    public function edit(Service $service)
    {
        return view('admin.services.edit', compact('service'));
    }

    /**
     * Atualiza serviço
     */
    public function update(Request $request, Service $service)
    {
        $request->merge([
            'is_active' => $request->boolean('is_active'),
        ]);

        $validated = $request->validate([
            'name' => 'required|max:255',
            'description' => 'nullable|max:500',
            'items' => 'required|array|min:1',
            'items.*' => 'required|string|max:255',
            'icon' => 'nullable|string|max:50',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
            'order' => 'nullable|integer|min:0',
            'is_active' => 'boolean'
        ]);

        $this->serviceService->updateService($service, $validated);

        return redirect()
            ->route('admin.services.index')
            ->with('success', 'Serviço atualizado com sucesso!');
    }

    /**
     * Remove serviço
     */
    public function destroy(Service $service)
    {
        $this->serviceService->deleteService($service);

        return redirect()
            ->route('admin.services.index')
            ->with('success', 'Serviço removido com sucesso!');
    }

    /**
     * Atualiza ordem dos serviços (drag & drop)
     */
    public function reorder(Request $request)
    {
        $request->validate([
            'items' => 'required|array',
            'items.*.id' => 'required|exists:services,id',
            'items.*.order' => 'required|integer|min:0'
        ]);

        $normalized = [];

        foreach ($request->items as $item) {
            $normalized[] = [
                'id' => (int) $item['id'],
                'order' => (int) $item['order'],
            ];
        }

        $this->serviceService->reorderServices($normalized);

        return response()->json(['message' => 'Ordem atualizada com sucesso!']);
    }
}