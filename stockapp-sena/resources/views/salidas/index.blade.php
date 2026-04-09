@extends('layouts.app')

@section('title', 'Salidas')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Salidas de Mercancía</h2>
    <a href="{{ route('salidas.create') }}" class="btn btn-primary">+ Nueva Salida</a>
</div>

<table class="table table-bordered">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Fecha</th>
            <th>Cliente</th>
            <th>Total</th>
            <th>Usuario</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        @forelse($salidas as $salida)
        <tr>
            <td>{{ $salida->id }}</td>
            <td>{{ $salida->fecha }}</td>
            <td>{{ $salida->cliente_nombre }}</td>
            <td>${{ number_format($salida->total, 2) }}</td>
            <td>{{ $salida->user->name }}</td>
            <td>
                <a href="{{ route('salidas.show', $salida) }}" class="btn btn-sm btn-info">Ver</a>
            </td>
        </tr>
        @empty
        <tr><td colspan="6">No hay salidas registradas.</td></tr>
        @endforelse
    </tbody>
</table>
@endsection