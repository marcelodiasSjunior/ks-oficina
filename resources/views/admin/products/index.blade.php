@extends('layouts.admin')

@section('title', 'Produtos - Admin')

@section('content')
<div class="page-header page-header-split">
    <h1>Produtos</h1>
    <a href="{{ route('admin.products.create') }}" class="btn btn-primary">+ Novo Produto</a>
</div>

<div class="card crud-card">
    <div class="card-header">
        <h2>Lista de Produtos</h2>
    </div>
    
    @if($products->count() > 0)
        <div class="crud-table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>Categoria</th>
                        <th>Preço</th>
                        <th>Estoque</th>
                        <th>Status</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($products as $product)
                        <tr>
                            <td>{{ $product->id }}</td>
                            <td>
                                <strong>{{ $product->name }}</strong>
                                @if($product->sku)
                                    <br><small style="color: #999;">SKU: {{ $product->sku }}</small>
                                @endif
                            </td>
                            <td>{{ $product->category->name }}</td>
                            <td>
                                @if($product->hasPromotion())
                                    <small style="text-decoration: line-through; color: #999;">
                                        R$ {{ number_format($product->sale_price, 2, ',', '.') }}
                                    </small><br>
                                @endif
                                <strong>R$ {{ number_format($product->getCurrentPrice(), 2, ',', '.') }}</strong>
                            </td>
                            <td>
                                @if($product->isLowStock())
                                    <span class="badge badge-danger">{{ $product->stock_quantity }}</span>
                                @else
                                    <span class="badge badge-success">{{ $product->stock_quantity }}</span>
                                @endif
                            </td>
                            <td>
                                @if($product->is_active)
                                    <span class="badge badge-success">Ativo</span>
                                @else
                                    <span class="badge badge-danger">Inativo</span>
                                @endif
                            </td>
                            <td>
                                <div class="btn-group">
                                    <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-primary btn-sm">Editar</a>
                                    <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" style="display: inline;" data-confirm="Tem certeza que deseja excluir este produto?" data-confirm-ok="Excluir">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Excluir</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        <div style="padding: 20px;">
            {{ $products->links() }}
        </div>
    @else
        <div class="crud-empty">
            Nenhum produto cadastrado.
        </div>
    @endif
</div>
@endsection
