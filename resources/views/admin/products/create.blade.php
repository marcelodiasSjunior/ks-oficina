@extends('layouts.admin')

@section('title', 'Novo Produto - Admin')

@section('content')
<div class="page-header">
    <h1>Novo Produto</h1>
</div>

<div class="card crud-card">
    <div class="card-header">
        <h2>Cadastrar Produto</h2>
    </div>
    
    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <div class="form-grid cols-2">
            <div class="form-group">
                <label for="name">Nome do Produto *</label>
                <input type="text" name="name" id="name" class="form-control" value="{{ old('name') }}" required>
            </div>

            <div class="form-group">
                <label for="sku">SKU</label>
                <input type="text" name="sku" id="sku" class="form-control" value="{{ old('sku') }}">
            </div>
        </div>

        <div class="form-grid cols-2">
            <div class="form-group">
                <label for="category_id">Categoria *</label>
                <select name="category_id" id="category_id" class="form-control" required>
                    <option value="">Selecione uma categoria</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="supplier_id">Fornecedor</label>
                <select name="supplier_id" id="supplier_id" class="form-control">
                    <option value="">Selecione um fornecedor</option>
                    @foreach($suppliers as $supplier)
                        <option value="{{ $supplier->id }}" {{ old('supplier_id') == $supplier->id ? 'selected' : '' }}>
                            {{ $supplier->name }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="form-group">
            <label for="description">Descrição</label>
            <textarea name="description" id="description" class="form-control">{{ old('description') }}</textarea>
        </div>

        <div class="form-grid cols-3">
            <div class="form-group">
                <label for="cost_price">Preço de Custo *</label>
                <input type="number" step="0.01" name="cost_price" id="cost_price" class="form-control" value="{{ old('cost_price', '0.00') }}" required>
            </div>

            <div class="form-group">
                <label for="sale_price">Preço de Venda *</label>
                <input type="number" step="0.01" name="sale_price" id="sale_price" class="form-control" value="{{ old('sale_price') }}" required>
            </div>

            <div class="form-group">
                <label for="promotional_price">Preço Promocional</label>
                <input type="number" step="0.01" name="promotional_price" id="promotional_price" class="form-control" value="{{ old('promotional_price') }}">
            </div>
        </div>

        <div class="form-grid cols-2">
            <div class="form-group">
                <label for="stock_quantity">Quantidade em Estoque *</label>
                <input type="number" name="stock_quantity" id="stock_quantity" class="form-control" value="{{ old('stock_quantity', '0') }}" required>
            </div>

            <div class="form-group">
                <label for="min_stock">Estoque Mínimo *</label>
                <input type="number" name="min_stock" id="min_stock" class="form-control" value="{{ old('min_stock', '0') }}" required>
            </div>
        </div>

        <div class="form-group">
            <label for="image">Imagem do Produto</label>
            <input type="file" name="image" id="image" class="form-control" accept="image/*">
        </div>

        <div class="form-check-inline-group">
            <div class="form-check">
                <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}>
                <label for="is_active">Produto Ativo</label>
            </div>

            <div class="form-check">
                <input type="checkbox" name="is_featured" id="is_featured" value="1" {{ old('is_featured') ? 'checked' : '' }}>
                <label for="is_featured">Produto em Destaque</label>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Salvar Produto</button>
            <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>
</div>
@endsection
