@extends('layouts.admin')

@section('title', 'Novo Fornecedor - Admin')

@section('content')
<div class="page-header">
    <h1>Novo Fornecedor</h1>
</div>

<div class="card crud-card">
    <div class="card-header">
        <h2>Cadastrar Fornecedor</h2>
    </div>
    
    <form action="{{ route('admin.suppliers.store') }}" method="POST">
        @csrf
        
        <div class="form-grid cols-2-1">
            <div class="form-group">
                <label for="name">Nome do Fornecedor *</label>
                <input type="text" name="name" id="name" class="form-control" value="{{ old('name') }}" required>
            </div>

            <div class="form-group">
                <label for="cnpj">CNPJ</label>
                <input type="text" name="cnpj" id="cnpj" class="form-control" value="{{ old('cnpj') }}">
            </div>
        </div>

        <div class="form-grid cols-3">
            <div class="form-group">
                <label for="contact_person">Pessoa de Contato</label>
                <input type="text" name="contact_person" id="contact_person" class="form-control" value="{{ old('contact_person') }}">
            </div>

            <div class="form-group">
                <label for="phone">Telefone</label>
                <input type="text" name="phone" id="phone" class="form-control" value="{{ old('phone') }}">
            </div>

            <div class="form-group">
                <label for="email">E-mail</label>
                <input type="email" name="email" id="email" class="form-control" value="{{ old('email') }}">
            </div>
        </div>

        <div class="form-group">
            <label for="address">Endereço</label>
            <input type="text" name="address" id="address" class="form-control" value="{{ old('address') }}">
        </div>

        <div class="form-grid cols-2-1-1">
            <div class="form-group">
                <label for="city">Cidade</label>
                <input type="text" name="city" id="city" class="form-control" value="{{ old('city') }}">
            </div>

            <div class="form-group">
                <label for="state">Estado (UF)</label>
                <input type="text" name="state" id="state" class="form-control" maxlength="2" value="{{ old('state') }}">
            </div>

            <div class="form-group">
                <label for="zip_code">CEP</label>
                <input type="text" name="zip_code" id="zip_code" class="form-control" value="{{ old('zip_code') }}">
            </div>
        </div>

        <div class="form-group">
            <label for="notes">Observações</label>
            <textarea name="notes" id="notes" class="form-control">{{ old('notes') }}</textarea>
        </div>

        <div class="form-check" style="margin: 20px 0;">
            <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}>
            <label for="is_active">Fornecedor Ativo</label>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Salvar Fornecedor</button>
            <a href="{{ route('admin.suppliers.index') }}" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>
</div>
@endsection
