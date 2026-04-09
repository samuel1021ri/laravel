@extends('layouts.app')

@section('title', 'Auditoría')

@section('content')
<div class="page-header">
    <h2><i class="bi bi-clipboard-data"></i> Auditoría de Movimientos</h2>
</div>

<div class="card p-3 mb-3">
    <form method="GET" action="{{ route('movimientos.index') }}" class="row g-2">
        <div class="col-md-2">
            <select name="tipo" class="form-control">
                <option value="">Todos los tipos</option>
                <option value="entrada" {{ request('tipo')=='entrada' ? 'selected' : '' }}>Entradas</option>
                <option value="salida" {{ request('tipo')=='salida' ? 'selected' : '' }}>Salidas</option>
            </select>
        </div>
        <div class="col-md-3">
            <select name="producto_id" class="form-control">
                <option value="">Todos los productos</option>
                @foreach($productos as $prod)
                <option value="{{ $prod->id }}" {{ request('producto_id')==$prod->id ? 'selected' : '' }}>
                    {{ $prod->nombre }}
                </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <input type="date" name="desde" class="form-control" value="{{ request('desde') }}" placeholder="Desde">
        </div>
        <div class="col-md-2">
            <input type="date" name="hasta" class="form-control" value="{{ request('hasta') }}" placeholder="Hasta">
        </div>
        <div class="col-md-3">
            <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i> Filtrar</button>
            <a href="{{ route('movimientos.index') }}" class="btn btn-warning"><i class="bi bi-x"></i> Limpiar</a>
        </div>
    </form>
</div>

<div class="card">
    <div class="card-body p-0">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th>Fecha y Hora</th>
                    <th>Tipo</th>
                    <th>Producto</th>
                    <th>Cantidad</th>
                    <th>Stock Antes</th>
                    <th>Stock Después</th>
                    <th>Referencia</th>
                    <th>Usuario</th>
                </tr>
            </thead>
            <tbody>
                @forelse($movimientos as $mov)
                <tr style="background: {{ $mov->tipo=='entrada' ? '#f0fff4' : '#fff5f5' }}">
                    <td>{{ $mov->created_at->format('d/m/Y H:i') }}</td>
                    <td>
                        @if($mov->tipo == 'entrada')
                            <span class="badge bg-success">ENTRADA</span>
                        @else
                            <span class="badge bg-danger">SALIDA</span>
                        @endif
                    </td>
                    <td>{{ $mov->producto->nombre }}</td>
                    <td>{{ $mov->tipo == 'entrada' ? '+' : '-' }}{{ $mov->cantidad }}</td>
                    <td>{{ $mov->stock_antes }}</td>
                    <td><strong>{{ $mov->stock_despues }}</strong></td>
                    <td>{{ ucfirst($mov->referencia_tipo) }} #{{ $mov->referencia_id }}</td>
                    <td>{{ $mov->user->name }}</td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center">No hay movimientos con los filtros aplicados.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $movimientos->withQueryString()->links() }}
</div>
@endsection