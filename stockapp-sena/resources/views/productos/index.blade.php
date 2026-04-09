@extends('layouts.app')

@section('title', 'Productos')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Productos</h2>
    <a href="{{ route('productos.create') }}" class="btn btn-primary">+ Nuevo Producto</a>
</div>

<table class="table table-bordered">
    <thead class="table-dark">
        <tr>
            <th>Referencia</th>
            <th>Nombre</th>
            <th>Subcategoría</th>
            <th>Stock Actual</th>
            <th>Stock Mínimo</th>
            <th>Precio Compra</th>
            <th>Precio Venta</th>
            <th>Estado</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        @forelse($productos as $producto)
        <tr class="{{ $producto->stock_actual < $producto->stock_minimo ? 'table-danger' : '' }}">
            <td>{{ $producto->referencia }}</td>
            <td>{{ $producto->nombre }}</td>
            <td>{{ $producto->subcategoria->nombre }}</td>
            <td>{{ $producto->stock_actual }}</td>
            <td>{{ $producto->stock_minimo }}</td>
            <td>${{ number_format($producto->precio_compra, 2) }}</td>
            <td>${{ number_format($producto->precio_venta, 2) }}</td>
            <td>{{ $producto->estado ? 'Activo' : 'Inactivo' }}</td>
            <td>
                <a href="{{ route('productos.edit', $producto) }}" class="btn btn-sm btn-warning">Editar</a>
                <form action="{{ route('productos.destroy', $producto) }}" method="POST" style="display:inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger"
                        onclick="return confirm('¿Eliminar este producto?')">Eliminar</button>
                </form>
            </td>
        </tr>
        @empty
        <tr><td colspan="9">No hay productos registrados.</td></tr>
        @endforelse
    </tbody>
</table>
@endsection