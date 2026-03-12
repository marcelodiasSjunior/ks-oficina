@extends('layouts.admin')

@section('title', 'Categorias - Admin')

@section('content')
<div class="page-header page-header-split">
    <h1>Categorias</h1>
    <a href="{{ route('admin.categories.create') }}" class="btn btn-primary">+ Nova Categoria</a>
</div>

<div class="card crud-card">
    <div class="card-header">
        <h2>Lista de Categorias</h2>
    </div>
    
    @if($categories->count() > 0)
        <div class="crud-table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>Slug</th>
                        <th>Produtos</th>
                        <th>Status</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($categories as $category)
                        <tr>
                            <td>{{ $category->id }}</td>
                            <td><strong>{{ $category->name }}</strong></td>
                            <td>{{ $category->slug }}</td>
                            <td>{{ $category->products_count }} produtos</td>
                            <td>
                                @if($category->is_active)
                                    <span class="badge badge-success">Ativa</span>
                                @else
                                    <span class="badge badge-danger">Inativa</span>
                                @endif
                            </td>
                            <td>
                                <div class="btn-group">
                                    <a href="{{ route('admin.categories.edit', $category->id) }}" class="btn btn-primary btn-sm">Editar</a>
                                    <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" style="display: inline;" data-confirm="Tem certeza? Isso também excluirá todos os produtos desta categoria!" data-confirm-ok="Excluir">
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
    @else
        <div class="crud-empty">
            Nenhuma categoria cadastrada.
        </div>
    @endif
</div>
@endsection
