@extends('layouts.app')

@section('title', 'Subcategorías')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Subcategorías</h2>
    <a href="{{ route('subcategorias.create') }}" class="btn btn-primary">+ Nueva Subcategoría</a>
</div>

<table class="table table-bordered">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Categoría</th>
            <th>Descripción</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        @forelse($subcategorias as $subcategoria)
        <tr>
            <td>{{ $subcategoria->id }}</td>
            <td>{{ $subcategoria->nombre }}</td>
            <td>{{ $subcategoria->categoria->nombre }}</td>
            <td>{{ $subcategoria->descripcion }}</td>
            <td>
                <a href="{{ route('subcategorias.edit', $subcategoria) }}" class="btn btn-sm btn-warning">Editar</a>
                <form action="{{ route('subcategorias.destroy', $subcategoria) }}" method="POST" style="display:inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger"
                        onclick="return confirm('¿Eliminar esta subcategoría?')">Eliminar</button>
                </form>
            </td>
        </tr>
        @empty
        <tr><td colspan="5">No hay subcategorías registradas.</td></tr>
        @endforelse
    </tbody>
</table>
@endsection