@extends('layouts.app')

@section('title', 'Editar Producto')

@section('content')
<h2>Editar Producto</h2>

<form action="{{ route('productos.update', $producto) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label class="form-label">Nombre</label>
        <input type="text" name="nombre" class="form-control" 
               value="{{ $producto->nombre }}" required maxlength="150">
        @error('nombre') <div class="text-danger">{{ $message }}</div> @enderror
    </div>
    <div class="mb-3">
        <label class="form-label">Referencia</label>
        <input type="text" name="referencia" class="form-control" 
               value="{{ $producto->referencia }}" required maxlength="50">
        @error('referencia') <div class="text-danger">{{ $message }}</div> @enderror
    </div>
    <div class="mb-3">
        <label class="form-label">Subcategoría</label>
        <select name="subcategoria_id" class="form-control" required>
            <option value="">-- Seleccione --</option>
            @foreach($subcategorias as $sub)
            <option value="{{ $sub->id }}" 
                {{ $producto->subcategoria_id == $sub->id ? 'selected' : '' }}>
                {{ $sub->categoria->nombre }} → {{ $sub->nombre }}
            </option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">Stock Mínimo</label>
        <input type="number" name="stock_minimo" class="form-control" 
               value="{{ $producto->stock_minimo }}" required min="0">
    </div>
    <div class="mb-3">
        <label class="form-label">Precio Compra</label>
        <input type="number" name="precio_compra" class="form-control" 
               value="{{ $producto->precio_compra }}" required min="0" step="0.01">
    </div>
    <div class="mb-3">
        <label class="form-label">Precio Venta</label>
        <input type="number" name="precio_venta" class="form-control" 
               value="{{ $producto->precio_venta }}" required min="0" step="0.01">
    </div>
    <div class="mb-3">
        <label class="form-label">Estado</label>
        <select name="estado" class="form-control">
            <option value="1" {{ $producto->estado ? 'selected' : '' }}>Activo</option>
            <option value="0" {{ !$producto->estado ? 'selected' : '' }}>Inactivo</option>
        </select>
    </div>
    <button type="submit" class="btn btn-primary">Actualizar</button>
    <a href="{{ route('productos.index') }}" class="btn btn-secondary">Cancelar</a>
</form>
@endsection