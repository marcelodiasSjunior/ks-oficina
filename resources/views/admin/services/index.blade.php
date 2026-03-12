@extends('layouts.admin')

@section('title', 'Gerenciar Serviços')

@section('styles')
<style>
    .actions-cell {
        white-space: nowrap;
    }

    .actions-cell .btn-group {
        justify-content: flex-start;
    }

    .actions-cell .btn {
        min-width: 78px;
        text-align: center;
    }

    .actions-cell form {
        margin: 0;
    }
</style>
@endsection

@section('content')
<div class="container-fluid">
    <div class="page-header page-header-split mb-4">
        <h1>Serviços</h1>
        <a href="{{ route('admin.services.create') }}" class="btn btn-success">
            <i class="fas fa-plus"></i> Novo Serviço
        </a>
    </div>

    <div class="card crud-card">
        <div class="card-body">
            <div class="crud-table-wrap table-responsive">
                <table class="table table-hover" id="services-table">
                    <thead>
                        <tr>
                            <th style="width: 50px">#</th>
                            <th>Ordem</th>
                            <th>Nome</th>
                            <th>Foto</th>
                            <th>Ícone</th>
                            <th>Itens</th>
                            <th>Status</th>
                            <th style="width: 150px">Ações</th>
                        </tr>
                    </thead>
                    <tbody id="sortable">
                        @foreach($services as $service)
                            <tr data-id="{{ $service->id }}" data-order="{{ $service->order }}">
                                <td>{{ $service->id }}</td>
                                <td>
                                    <span class="drag-handle" style="cursor: move">
                                        <i class="fas fa-grip-vertical"></i>
                                    </span>
                                    <span class="order-badge badge bg-secondary">{{ $service->order }}</span>
                                </td>
                                <td>{{ $service->name }}</td>
                                <td>
                                    @if($service->image_path)
                                        <img src="{{ $service->image_url }}"
                                             alt="Foto do serviço {{ $service->name }}"
                                             style="width: 56px; height: 42px; object-fit: cover; border-radius: 6px; border: 1px solid #ddd;">
                                    @else
                                        <span class="badge bg-light text-muted">sem foto</span>
                                    @endif
                                </td>
                                <td>
                                    @if($service->icon)
                                        <span class="badge bg-info">{{ $service->icon }}</span>
                                    @else
                                        <span class="badge bg-secondary">padrão</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-primary">{{ count($service->items) }} itens</span>
                                </td>
                                <td>
                                    @if($service->is_active)
                                        <span class="badge bg-success">Ativo</span>
                                    @else
                                        <span class="badge bg-danger">Inativo</span>
                                    @endif
                                </td>
                                <td class="actions-cell">
                                    <div class="btn-group">
                                        <a href="{{ route('admin.services.edit', $service) }}" 
                                           class="btn btn-sm btn-primary">Editar</a>
                                        <form action="{{ route('admin.services.destroy', $service) }}" 
                                              method="POST"
                                                data-confirm="Tem certeza que deseja remover este serviço?"
                                                data-confirm-ok="Excluir">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">Excluir</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-end mt-3">
                {{ $services->links() }}
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
@parent
<script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const el = document.getElementById('sortable');
        if (el) {
            new Sortable(el, {
                handle: '.drag-handle',
                animation: 150,
                onEnd: function() {
                    const items = [];
                    document.querySelectorAll('#sortable tr').forEach((row, index) => {
                        items.push({
                            id: row.dataset.id,
                            order: index
                        });
                        
                        // Atualiza badge de ordem visualmente
                        const orderBadge = row.querySelector('.order-badge');
                        if (orderBadge) {
                            orderBadge.textContent = index;
                        }
                    });

                    // Envia nova ordem para o servidor
                    fetch('{{ route("admin.services.reorder") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({ items })
                    });
                }
            });
        }
    });
</script>
@endsection