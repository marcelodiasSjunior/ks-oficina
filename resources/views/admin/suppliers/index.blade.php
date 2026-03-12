@extends('layouts.admin')

@section('title', 'Fornecedores - Admin')

@section('content')
<div class="page-header page-header-split">
    <h1>Fornecedores</h1>
    <a href="{{ route('admin.suppliers.create') }}" class="btn btn-primary">+ Novo Fornecedor</a>
</div>

<div class="card crud-card">
    <div class="card-header">
        <h2>Lista de Fornecedores</h2>
    </div>
    
    @if($suppliers->count() > 0)
        <div class="crud-table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>CNPJ</th>
                        <th>Contato</th>
                        <th>Produtos</th>
                        <th>Status</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($suppliers as $supplier)
                        <tr>
                            <td>{{ $supplier->id }}</td>
                            <td>
                                <strong>{{ $supplier->name }}</strong>
                                @if($supplier->contact_person)
                                    <br><small style="color: #999;">{{ $supplier->contact_person }}</small>
                                @endif
                            </td>
                            <td>{{ $supplier->cnpj }}</td>
                            <td>
                                @if($supplier->phone)
                                    📞 {{ $supplier->phone }}<br>
                                @endif
                                @if($supplier->email)
                                    📧 {{ $supplier->email }}
                                @endif
                            </td>
                            <td>{{ $supplier->products_count }} produtos</td>
                            <td>
                                @if($supplier->is_active)
                                    <span class="badge badge-success">Ativo</span>
                                @else
                                    <span class="badge badge-danger">Inativo</span>
                                @endif
                            </td>
                            <td>
                                <div class="btn-group">
                                    <a href="{{ route('admin.suppliers.edit', $supplier->id) }}" class="btn btn-primary btn-sm">Editar</a>
                                    <form action="{{ route('admin.suppliers.destroy', $supplier->id) }}" method="POST" style="display: inline;" data-confirm="Tem certeza que deseja excluir este fornecedor?" data-confirm-ok="Excluir">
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
            {{ $suppliers->links() }}
        </div>
    @else
        <div class="crud-empty">
            Nenhum fornecedor cadastrado.
        </div>
    @endif
</div>
@endsection
