@extends('layouts.admin')

@section('title', 'Editar Fornecedor - Admin')

@section('content')
<div class="page-header">
    <h1>Editar Fornecedor</h1>
</div>

<div class="card crud-card">
    <div class="card-header">
        <h2>Editar: {{ $supplier->name }}</h2>
    </div>
    
    <form action="{{ route('admin.suppliers.update', $supplier->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="form-grid cols-2-1">
            <div class="form-group">
                <label for="name">Nome do Fornecedor *</label>
                <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $supplier->name) }}" required>
            </div>

            <div class="form-group">
                <label for="cnpj">CNPJ</label>
                <input type="text" name="cnpj" id="cnpj" class="form-control" value="{{ old('cnpj', $supplier->cnpj) }}">
            </div>
        </div>

        <div class="form-grid cols-3">
            <div class="form-group">
                <label for="contact_person">Pessoa de Contato</label>
                <input type="text" name="contact_person" id="contact_person" class="form-control" value="{{ old('contact_person', $supplier->contact_person) }}">
            </div>

            <div class="form-group">
                <label for="phone">Telefone</label>
                <input type="text" name="phone" id="phone" class="form-control" value="{{ old('phone', $supplier->phone) }}">
            </div>

            <div class="form-group">
                <label for="email">E-mail</label>
                <input type="email" name="email" id="email" class="form-control" value="{{ old('email', $supplier->email) }}">
            </div>
        </div>

        <div class="form-group">
            <label for="address">Endereço</label>
            <input type="text" name="address" id="address" class="form-control" value="{{ old('address', $supplier->address) }}">
        </div>

        <div class="form-grid cols-2-1-1">
            <div class="form-group">
                <label for="city">Cidade</label>
                <input type="text" name="city" id="city" class="form-control" value="{{ old('city', $supplier->city) }}">
            </div>

            <div class="form-group">
                <label for="state">Estado (UF)</label>
                <input type="text" name="state" id="state" class="form-control" maxlength="2" value="{{ old('state', $supplier->state) }}">
            </div>

            <div class="form-group">
                <label for="zip_code">CEP</label>
                <input type="text" name="zip_code" id="zip_code" class="form-control" value="{{ old('zip_code', $supplier->zip_code) }}">
            </div>
        </div>

        <div class="form-group">
            <label for="notes">Observações</label>
            <textarea name="notes" id="notes" class="form-control">{{ old('notes', $supplier->notes) }}</textarea>
        </div>

        <div class="form-check" style="margin: 20px 0;">
            <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $supplier->is_active) ? 'checked' : '' }}>
            <label for="is_active">Fornecedor Ativo</label>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Atualizar Fornecedor</button>
            <a href="{{ route('admin.suppliers.index') }}" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>
</div>
@endsection
