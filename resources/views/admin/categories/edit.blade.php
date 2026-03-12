@extends('layouts.admin')

@section('title', 'Editar Categoria - Admin')

@section('content')
<div class="page-header">
    <h1>Editar Categoria</h1>
</div>

<div class="card crud-card">
    <div class="card-header">
        <h2>Editar: {{ $category->name }}</h2>
    </div>
    
    <form action="{{ route('admin.categories.update', $category->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="form-group">
            <label for="name">Nome da Categoria *</label>
            <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $category->name) }}" required>
        </div>

        <div class="form-group">
            <label for="description">Descrição</label>
            <textarea name="description" id="description" class="form-control">{{ old('description', $category->description) }}</textarea>
        </div>

        <div class="form-check" style="margin: 20px 0;">
            <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $category->is_active) ? 'checked' : '' }}>
            <label for="is_active">Categoria Ativa</label>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Atualizar Categoria</button>
            <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>
</div>
@endsection
