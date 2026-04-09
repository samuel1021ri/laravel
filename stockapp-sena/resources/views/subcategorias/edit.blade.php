@extends('layouts.app')

@section('title', 'Editar Subcategoría')

@section('content')
<h2>Editar Subcategoría</h2>

<form action="{{ route('subcategorias.update', $subcategoria) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label class="form-label">Nombre</label>
        <input type="text" name="nombre" class="form-control" 
               value="{{ $subcategoria->nombre }}" required maxlength="100">
        @error('nombre') <div class="text-danger">{{ $message }}</div> @enderror
    </div>
    <div class="mb-3">
        <label class="form-label">Categoría</label>
        <select name="categoria_id" class="form-control" required>
            <option value="">-- Seleccione --</option>
            @foreach($categorias as $categoria)
            <option value="{{ $categoria->id }}" 
                {{ $subcategoria->categoria_id == $categoria->id ? 'selected' : '' }}>
                {{ $categoria->nombre }}
            </option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">Descripción</label>
        <textarea name="descripcion" class="form-control" rows="3">{{ $subcategoria->descripcion }}</textarea>
    </div>
    <button type="submit" class="btn btn-primary">Actualizar</button>
    <a href="{{ route('subcategorias.index') }}" class="btn btn-secondary">Cancelar</a>
</form>
@endsection