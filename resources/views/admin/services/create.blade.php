@extends('layouts.admin')

@section('title', 'Novo Serviço')

@section('content')
<div class="container-fluid">
    <div class="page-header page-header-split mb-4">
        <h1>Novo Serviço</h1>
        <a href="{{ route('admin.services.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left"></i> Voltar
        </a>
    </div>

    <div class="card crud-card">
        <div class="card-body">
            <form action="{{ route('admin.services.store') }}" method="POST" enctype="multipart/form-data" id="serviceForm">
                @csrf

                <div class="row">
                    <div class="col-md-8">
                        {{-- Nome --}}
                        <div class="mb-3">
                            <label for="name" class="form-label">Nome do Serviço *</label>
                            <input type="text" 
                                   class="form-control @error('name') is-invalid @enderror" 
                                   id="name" 
                                   name="name" 
                                   value="{{ old('name') }}" 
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
                                      rows="3">{{ old('description') }}</textarea>
                            <div class="form-text">Breve descrição do serviço (máx. 500 caracteres)</div>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Itens do Serviço --}}
                        <div class="mb-3">
                            <label class="form-label">Itens do Serviço *</label>
                            <div id="items-container">
                                @if(old('items'))
                                    @foreach(old('items') as $index => $item)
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
                                @else
                                    <div class="input-group mb-2 item-row">
                                        <input type="text" 
                                               class="form-control" 
                                               name="items[]" 
                                               placeholder="Ex: Troca de óleo e filtros" 
                                               required>
                                        <button class="btn btn-outline-danger remove-item" 
                                                type="button"
                                                aria-label="Remover item" 
                                                disabled>
                                            &times;
                                        </button>
                                    </div>
                                @endif
                            </div>
                            <button type="button" class="btn btn-sm btn-success mt-2" id="add-item">
                                <i class="fas fa-plus"></i> Adicionar Item
                            </button>
                            @error('items')
                                <div class="text-danger mt-2">{{ $message }}</div>
                            @enderror
                            @error('items.*')
                                <div class="text-danger mt-2">Cada item deve ser preenchido corretamente</div>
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
                                <option value="brakes" {{ old('icon') == 'brakes' ? 'selected' : '' }}>Freios</option>
                                <option value="suspension" {{ old('icon') == 'suspension' ? 'selected' : '' }}>Suspensão</option>
                                <option value="engine" {{ old('icon') == 'engine' ? 'selected' : '' }}>Motor</option>
                                <option value="transmission" {{ old('icon') == 'transmission' ? 'selected' : '' }}>Transmissão</option>
                                <option value="electrical" {{ old('icon') == 'electrical' ? 'selected' : '' }}>Elétrica</option>
                                <option value="maintenance" {{ old('icon') == 'maintenance' ? 'selected' : '' }}>Manutenção</option>
                                <option value="diagnostic" {{ old('icon') == 'diagnostic' ? 'selected' : '' }}>Diagnóstico</option>
                                <option value="preventive" {{ old('icon') == 'preventive' ? 'selected' : '' }}>Preventiva</option>
                                <option value="remap" {{ old('icon') == 'remap' ? 'selected' : '' }}>Remap</option>
                            </select>
                            <div class="form-text">Ícone que será exibido no card do serviço</div>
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
                            <div class="form-text">Opcional. Formatos JPG, PNG ou WEBP (máx. 3MB).</div>
                            @error('image')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Ordem --}}
                        <div class="mb-3">
                            <label for="order" class="form-label">Ordem de Exibição</label>
                            <input type="number" 
                                   class="form-control @error('order') is-invalid @enderror" 
                                   id="order" 
                                   name="order" 
                                   value="{{ old('order', 0) }}" 
                                   min="0">
                            <div class="form-text">Número menor aparece primeiro</div>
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
                                       {{ old('is_active', true) ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_active">
                                    Serviço Ativo
                                </label>
                            </div>
                            <div class="form-text">Desative para ocultar o serviço da home</div>
                        </div>

                        {{-- Preview do Ícone --}}
                        <div class="mb-3">
                            <label class="form-label">Preview do Ícone</label>
                            <div class="border rounded p-3 text-center bg-light">
                                <div class="category-icon-preview" style="width: 64px; height: 64px; margin: 0 auto; display: flex; align-items: center; justify-content: center;">
                                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                        <path d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6v2z"/>
                                    </svg>
                                </div>
                                <div class="mt-2 text-muted small" id="icon-preview-name">
                                    Ícone padrão
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end mt-4">
                    <button type="button" class="btn btn-outline-secondary me-2" onclick="window.history.back()">
                        Cancelar
                    </button>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-save"></i> Salvar Serviço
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
                
                // Não permite remover se for o último item
                if (container.children.length > 1) {
                    row.remove();
                }
            });
        }

        // Attach handlers aos botões existentes
        document.querySelectorAll('.remove-item').forEach(btn => {
            attachRemoveHandler(btn);
        });

        // Preview do ícone ao selecionar
        const iconSelect = document.getElementById('icon');
        const previewName = document.getElementById('icon-preview-name');
        
        iconSelect.addEventListener('change', function() {
            const selected = this.options[this.selectedIndex];
            previewName.textContent = selected.text || 'Ícone padrão';
            
            // Aqui você pode atualizar o SVG do preview se quiser
            // Por simplicidade, mantemos o mesmo SVG
        });
    });
</script>
@endsection