@extends('layouts.app')

@section('title', 'Nuevo Producto')

@section('content')
<h2>Nuevo Producto</h2>

<form action="{{ route('productos.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label class="form-label">Nombre</label>
        <input type="text" name="nombre" class="form-control" required maxlength="150">
        @error('nombre') <div class="text-danger">{{ $message }}</div> @enderror
    </div>
    <div class="mb-3">
        <label class="form-label">Referencia</label>
        <input type="text" name="referencia" class="form-control" required maxlength="50">
        @error('referencia') <div class="text-danger">{{ $message }}</div> @enderror
    </div>
    <div class="mb-3">
        <label class="form-label">Subcategoría</label>
        <select name="subcategoria_id" class="form-control" required>
            <option value="">-- Seleccione --</option>
            @foreach($subcategorias as $sub)
            <option value="{{ $sub->id }}">{{ $sub->categoria->nombre }} → {{ $sub->nombre }}</option>
            @endforeach
        </select>
        @error('subcategoria_id') <div class="text-danger">{{ $message }}</div> @enderror
    </div>
    <div class="mb-3">
        <label class="form-label">Stock Mínimo</label>
        <input type="number" name="stock_minimo" class="form-control" required min="0" value="5">
    </div>
    <div class="mb-3">
        <label class="form-label">Precio Compra</label>
        <input type="number" name="precio_compra" class="form-control" required min="0" step="0.01">
    </div>
    <div class="mb-3">
        <label class="form-label">Precio Venta</label>
        <input type="number" name="precio_venta" class="form-control" required min="0" step="0.01">
    </div>
    <button type="submit" class="btn btn-primary">Guardar</button>
    <a href="{{ route('productos.index') }}" class="btn btn-secondary">Cancelar</a>
</form>
@endsection