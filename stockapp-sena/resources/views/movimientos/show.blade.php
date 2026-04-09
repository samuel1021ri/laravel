@extends('layouts.app')

@section('title', 'Detalle Movimiento')

@section('content')
<div class="page-header">
    <h2><i class="bi bi-clipboard-check"></i> Detalle de Movimiento #{{ $movimiento->id }}</h2>
    <a href="{{ route('movimientos.index') }}" class="btn btn-secondary">Volver</a>
</div>

<div class="card">
    <div class="card-body">
        <p><strong>Producto:</strong> {{ $movimiento->producto->nombre }}</p>
        <p><strong>Tipo:</strong>
            @if($movimiento->tipo == 'entrada')
                <span class="badge bg-success">ENTRADA</span>
            @else
                <span class="badge bg-danger">SALIDA</span>
            @endif
        </p>
        <p><strong>Cantidad:</strong> {{ $movimiento->cantidad }}</p>
        <p><strong>Stock Antes:</strong> {{ $movimiento->stock_antes }}</p>
        <p><strong>Stock Después:</strong> {{ $movimiento->stock_despues }}</p>
        <p><strong>Referencia:</strong> {{ ucfirst($movimiento->referencia_tipo) }} #{{ $movimiento->referencia_id }}</p>
        <p><strong>Usuario:</strong> {{ $movimiento->user->name }}</p>
        <p><strong>Fecha:</strong> {{ $movimiento->created_at->format('d/m/Y H:i:s') }}</p>
    </div>
</div>
@endsection