@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
@php
    $totalProductos = \App\Models\Producto::count();
    $stockCritico = \App\Models\Producto::stockCritico()->count();
    $totalEntradas = \App\Models\Entrada::count();
    $totalSalidas = \App\Models\Salida::count();
    $ultimosMov = \App\Models\Movimiento::with(['producto','user'])
                  ->orderByDesc('created_at')->take(5)->get();
@endphp

<h2 class="mb-4"><i class="bi bi-speedometer2"></i> Dashboard — StockApp SENA</h2>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card p-3" style="border-left: 4px solid #1B5E20">
            <h3 class="mb-0">{{ $totalProductos }}</h3>
            <p class="mb-0 text-muted">Productos registrados</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3" style="border-left: 4px solid {{ $stockCritico > 0 ? '#B71C1C' : '#0D47A1' }}; background: {{ $stockCritico > 0 ? '#fff5f5' : '#f0f8ff' }}">
            <h3 class="mb-0">{{ $stockCritico }}</h3>
            <p class="mb-0 text-muted">Productos en stock crítico</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3" style="border-left: 4px solid #E65100">
            <h3 class="mb-0">{{ $totalEntradas }}</h3>
            <p class="mb-0 text-muted">Entradas registradas</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3" style="border-left: 4px solid #4A148C">
            <h3 class="mb-0">{{ $totalSalidas }}</h3>
            <p class="mb-0 text-muted">Salidas registradas</p>
        </div>
    </div>
</div>

@if($stockCritico > 0)
<div class="card mb-4">
    <div class="card-header bg-danger text-white">
        <i class="bi bi-exclamation-triangle"></i> Productos con Stock Crítico
    </div>
    <div class="card-body p-0">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th>Producto</th>
                    <th>Stock Actual</th>
                    <th>Stock Mínimo</th>
                    <th>Acción</th>
                </tr>
            </thead>
            <tbody>
                @foreach(\App\Models\Producto::stockCritico()->get() as $p)
                <tr>
                    <td>{{ $p->nombre }}</td>
                    <td><span class="badge bg-danger">{{ $p->stock_actual }}</span></td>
                    <td>{{ $p->stock_minimo }}</td>
                    <td><a href="{{ route('entradas.create') }}" class="btn btn-sm btn-primary">Registrar Entrada</a></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif

<div class="card">
    <div class="card-header"><i class="bi bi-clock-history"></i> Últimos 5 movimientos</div>
    <div class="card-body p-0">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th>Hace</th>
                    <th>Tipo</th>
                    <th>Producto</th>
                    <th>Cantidad</th>
                    <th>Usuario</th>
                </tr>
            </thead>
            <tbody>
                @foreach($ultimosMov as $mov)
                <tr>
                    <td>{{ $mov->created_at->diffForHumans() }}</td>
                    <td>
                        @if($mov->tipo == 'entrada')
                            <span class="badge bg-success">ENTRADA</span>
                        @else
                            <span class="badge bg-danger">SALIDA</span>
                        @endif
                    </td>
                    <td>{{ $mov->producto->nombre }}</td>
                    <td>{{ $mov->cantidad }}</td>
                    <td>{{ $mov->user->name }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection