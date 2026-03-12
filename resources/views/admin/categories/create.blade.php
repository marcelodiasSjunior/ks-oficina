@extends('layouts.admin')

@section('title', 'Nova Categoria - Admin')

@section('content')
<div class="page-header">
    <h1>Nova Categoria</h1>
</div>

<div class="card crud-card">
    <div class="card-header">
        <h2>Cadastrar Categoria</h2>
    </div>
    
    <form action="{{ route('admin.categories.store') }}" method="POST">
        @csrf
        
        <div class="form-group">
            <label for="name">Nome da Categoria *</label>
            <input type="text" name="name" id="name" class="form-control" value="{{ old('name') }}" required>
        </div>

        <div class="form-group">
            <label for="description">Descrição</label>
            <textarea name="description" id="description" class="form-control">{{ old('description') }}</textarea>
        </div>

        <div class="form-check" style="margin: 20px 0;">
            <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}>
            <label for="is_active">Categoria Ativa</label>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Salvar Categoria</button>
            <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>
</div>
@endsection
