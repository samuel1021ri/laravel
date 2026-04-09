@extends('layouts.app')

@section('title', 'Proveedores')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Proveedores</h2>
    <a href="{{ route('proveedores.create') }}" class="btn btn-primary">+ Nuevo Proveedor</a>
</div>

<table class="table table-bordered">
    <thead class="table-dark">
        <tr>
            <th>NIT</th>
            <th>Nombre</th>
            <th>Teléfono</th>
            <th>Ciudad</th>
            <th>Email</th>
            <th>Entradas</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        @forelse($proveedores as $proveedor)
        <tr>
            <td>{{ $proveedor->nit }}</td>
            <td>{{ $proveedor->nombre }}</td>
            <td>{{ $proveedor->telefono }}</td>
            <td>{{ $proveedor->ciudad }}</td>
            <td>{{ $proveedor->email }}</td>
            <td>{{ $proveedor->entradas_count }}</td>
            <td>
                <a href="{{ route('proveedores.edit', $proveedor) }}" class="btn btn-sm btn-warning">Editar</a>
                <form action="{{ route('proveedores.destroy', $proveedor) }}" method="POST" style="display:inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger"
                        onclick="return confirm('¿Eliminar este proveedor?')">Eliminar</button>
                </form>
            </td>
        </tr>
        @empty
        <tr><td colspan="7">No hay proveedores registrados.</td></tr>
        @endforelse
    </tbody>
</table>
@endsection