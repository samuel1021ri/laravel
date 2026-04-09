@extends('layouts.app')

@section('title', 'Detalle Salida')

@section('content')
<h2>Detalle de Salida #{{ $salida->id }}</h2>

<div class="card mb-3">
    <div class="card-body">
        <p><strong>Cliente:</strong> {{ $salida->cliente_nombre }}</p>
        <p><strong>Documento:</strong> {{ $salida->cliente_documento }}</p>
        <p><strong>Fecha:</strong> {{ $salida->fecha }}</p>
        <p><strong>Usuario:</strong> {{ $salida->user->name }}</p>
        <p><strong>Observaciones:</strong> {{ $salida->observaciones }}</p>
        <p><strong>Total:</strong> ${{ number_format($salida->total, 2) }}</p>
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
        @foreach($salida->productos as $producto)
        <tr>
            <td>{{ $producto->nombre }}</td>
            <td>{{ $producto->pivot->cantidad }}</td>
            <td>${{ number_format($producto->pivot->precio_unitario, 2) }}</td>
            <td>${{ number_format($producto->pivot->cantidad * $producto->pivot->precio_unitario, 2) }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

<a href="{{ route('salidas.index') }}" class="btn btn-secondary">Volver</a>
@endsection