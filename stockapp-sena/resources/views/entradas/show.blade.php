@extends('layouts.app')

@section('title', 'Detalle Entrada')

@section('content')
<h2>Detalle de Entrada #{{ $entrada->id }}</h2>

<div class="card mb-3">
    <div class="card-body">
        <p><strong>Proveedor:</strong> {{ $entrada->proveedor->nombre }}</p>
        <p><strong>Fecha:</strong> {{ $entrada->fecha }}</p>
        <p><strong>Usuario:</strong> {{ $entrada->user->name }}</p>
        <p><strong>Observaciones:</strong> {{ $entrada->observaciones }}</p>
        <p><strong>Total:</strong> ${{ number_format($entrada->total, 2) }}</p>
    </div>
</div>

<h4>Productos</h4>
<table class="table table-bordered">
    <thead class="table-dark">
        <tr>
            <th>Producto</th>
            <th>Cantidad</th>
            <th>Precio Unitario</th>
            <th>Subtotal</th>
        </tr>
    </thead>
    <tbody>
        @foreach($entrada->productos as $producto)
        <tr>
            <td>{{ $producto->nombre }}</td>
            <td>{{ $producto->pivot->cantidad }}</td>
            <td>${{ number_format($producto->pivot->precio_unitario, 2) }}</td>
            <td>${{ number_format($producto->pivot->cantidad * $producto->pivot->precio_unitario, 2) }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

<a href="{{ route('entradas.index') }}" class="btn btn-secondary">Volver</a>
@endsection