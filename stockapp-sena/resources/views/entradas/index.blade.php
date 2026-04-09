@extends('layouts.app')

@section('title', 'Entradas')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Entradas de Mercancía</h2>
    <a href="{{ route('entradas.create') }}" class="btn btn-primary">+ Nueva Entrada</a>
</div>

<table class="table table-bordered">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Fecha</th>
            <th>Proveedor</th>
            <th>Total</th>
            <th>Usuario</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        @forelse($entradas as $entrada)
        <tr>
            <td>{{ $entrada->id }}</td>
            <td>{{ $entrada->fecha }}</td>
            <td>{{ $entrada->proveedor->nombre }}</td>
            <td>${{ number_format($entrada->total, 2) }}</td>
            <td>{{ $entrada->user->name }}</td>
            <td>
                <a href="{{ route('entradas.show', $entrada) }}" class="btn btn-sm btn-info">Ver</a>
            </td>
        </tr>
        @empty
        <tr><td colspan="6">No hay entradas registradas.</td></tr>
        @endforelse
    </tbody>
</table>
@endsection