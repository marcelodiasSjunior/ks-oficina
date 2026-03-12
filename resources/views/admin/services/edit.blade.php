@extends('layouts.admin')

@section('title', 'Editar Serviço - ' . $service->name)

@section('content')
<div class="container-fluid">
    <div class="page-header page-header-split mb-4">
        <h1>Editar Serviço</h1>
        <a href="{{ route('admin.services.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left"></i> Voltar
        </a>
    </div>

    <div class="card crud-card">
        <div class="card-body">
            <form action="{{ route('admin.services.update', $service) }}" method="POST" enctype="multipart/form-data" id="serviceForm">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-md-8">
                        {{-- Nome --}}
                        <div class="mb-3">
                            <label for="name" class="form-label">Nome do Serviço *</label>
                            <input type="text" 
                                   class="form-control @error('name') is-invalid @enderror" 
                                   id="name" 
                                   name="name" 
                                   value="{{ old('name', $service->name) }}" 
                                   required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Descrição --}}
                        <div class="mb-3">
                            <label for="description" class="form-label">Descrição</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                      id="description" 
                                      name="description" 
                                      rows="3">{{ old('description', $service->description) }}</textarea>
                            <div class="form-text">Breve descrição do serviço (máx. 500 caracteres)</div>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Itens do Serviço --}}
                        <div class="mb-3">
                            <label class="form-label">Itens do Serviço *</label>
                            <div id="items-container">
                                @if(old('items', $service->items))
                                    @foreach(old('items', $service->items) as $index => $item)
                                        <div class="input-group mb-2 item-row">
                                            <input type="text" 
                                                   class="form-control" 
                                                   name="items[]" 
                                                   value="{{ $item }}" 
                                                   placeholder="Ex: Troca de óleo e filtros" 
                                                   required>
                                            <button class="btn btn-outline-danger remove-item" 
                                                    type="button"
                                                    aria-label="Remover item"
                                                    {{ $loop->first ? 'disabled' : '' }}>
                                                &times;
                                            </button>
                                        </div>
                                    @endforeach
                                @endif
                            </div>
                            <button type="button" class="btn btn-sm btn-success mt-2" id="add-item">
                                <i class="fas fa-plus"></i> Adicionar Item
                            </button>
                            @error('items')
                                <div class="text-danger mt-2">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-4">
                        {{-- Ícone --}}
                        <div class="mb-3">
                            <label for="icon" class="form-label">Ícone</label>
                            <select class="form-select @error('icon') is-invalid @enderror" 
                                    id="icon" 
                                    name="icon">
                                <option value="">Ícone padrão</option>
                                <option value="brakes" {{ old('icon', $service->icon) == 'brakes' ? 'selected' : '' }}>Freios</option>
                                <option value="suspension" {{ old('icon', $service->icon) == 'suspension' ? 'selected' : '' }}>Suspensão</option>
                                <option value="engine" {{ old('icon', $service->icon) == 'engine' ? 'selected' : '' }}>Motor</option>
                                <option value="transmission" {{ old('icon', $service->icon) == 'transmission' ? 'selected' : '' }}>Transmissão</option>
                                <option value="electrical" {{ old('icon', $service->icon) == 'electrical' ? 'selected' : '' }}>Elétrica</option>
                                <option value="maintenance" {{ old('icon', $service->icon) == 'maintenance' ? 'selected' : '' }}>Manutenção</option>
                                <option value="diagnostic" {{ old('icon', $service->icon) == 'diagnostic' ? 'selected' : '' }}>Diagnóstico</option>
                                <option value="preventive" {{ old('icon', $service->icon) == 'preventive' ? 'selected' : '' }}>Preventiva</option>
                                <option value="remap" {{ old('icon', $service->icon) == 'remap' ? 'selected' : '' }}>Remap</option>
                            </select>
                            @error('icon')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="image" class="form-label">Foto do Serviço</label>
                            <input type="file"
                                   class="form-control @error('image') is-invalid @enderror"
                                   id="image"
                                   name="image"
                                   accept=".jpg,.jpeg,.png,.webp">
                            <div class="form-text">Opcional. Envie nova imagem para substituir a atual.</div>
                            @error('image')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        @if($service->image_path)
                            <div class="mb-3">
                                <label class="form-label">Imagem atual</label>
                                <div class="border rounded p-2 bg-light">
                                    <img src="{{ $service->image_url }}"
                                         alt="Imagem atual do serviço"
                                         style="width: 100%; max-height: 180px; object-fit: cover; border-radius: 8px;">
                                </div>
                            </div>
                        @endif

                        {{-- Ordem --}}
                        <div class="mb-3">
                            <label for="order" class="form-label">Ordem de Exibição</label>
                            <input type="number" 
                                   class="form-control @error('order') is-invalid @enderror" 
                                   id="order" 
                                   name="order" 
                                   value="{{ old('order', $service->order) }}" 
                                   min="0">
                            @error('order')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Status --}}
                        <div class="mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" 
                                       type="checkbox" 
                                       id="is_active" 
                                       name="is_active" 
                                       value="1"
                                       {{ old('is_active', $service->is_active) ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_active">
                                    Serviço Ativo
                                </label>
                            </div>
                        </div>

                        {{-- Slug (somente leitura) --}}
                        <div class="mb-3">
                            <label class="form-label">Slug</label>
                            <input type="text" class="form-control bg-light" value="{{ $service->slug }}" readonly disabled>
                            <div class="form-text">Gerado automaticamente a partir do nome</div>
                        </div>

                        {{-- Datas --}}
                        <div class="mb-3">
                            <div class="small text-muted">
                                <div>Criado: {{ $service->created_at->format('d/m/Y H:i') }}</div>
                                <div>Atualizado: {{ $service->updated_at->format('d/m/Y H:i') }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end mt-4">
                    <button type="button" class="btn btn-outline-secondary me-2" onclick="window.history.back()">
                        Cancelar
                    </button>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-save"></i> Atualizar Serviço
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
@parent
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Adicionar item
        document.getElementById('add-item').addEventListener('click', function() {
            const container = document.getElementById('items-container');
            const newRow = document.createElement('div');
            newRow.className = 'input-group mb-2 item-row';
            newRow.innerHTML = `
                <input type="text" class="form-control" name="items[]" placeholder="Ex: Troca de óleo e filtros" required>
                <button class="btn btn-outline-danger remove-item" type="button">
                    &times;
                </button>
            `;
            container.appendChild(newRow);
            attachRemoveHandler(newRow.querySelector('.remove-item'));
        });

        // Remover item
        function attachRemoveHandler(btn) {
            btn.addEventListener('click', function() {
                const row = this.closest('.item-row');
                const container = document.getElementById('items-container');
                
                if (container.children.length > 1) {
                    row.remove();
                }
            });
        }

        document.querySelectorAll('.remove-item').forEach(btn => {
            attachRemoveHandler(btn);
        });
    });
</script>
@endsection