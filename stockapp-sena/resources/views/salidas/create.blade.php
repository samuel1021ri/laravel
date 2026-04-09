@extends('layouts.app')

@section('title', 'Registrar Salida')

@section('content')
<h2>Registrar Salida de Mercancía</h2>

<form action="{{ route('salidas.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label class="form-label">Fecha</label>
        <input type="date" name="fecha" class="form-control" value="{{ date('Y-m-d') }}" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Nombre del Cliente</label>
        <input type="text" name="cliente_nombre" class="form-control" required maxlength="150">
        @error('cliente_nombre') <div class="text-danger">{{ $message }}</div> @enderror
    </div>
    <div class="mb-3">
        <label class="form-label">Documento del Cliente</label>
        <input type="text" name="cliente_documento" class="form-control" maxlength="20">
    </div>
    <div class="mb-3">
        <label class="form-label">Observaciones</label>
        <textarea name="observaciones" class="form-control" rows="2"></textarea>
    </div>

    <h4>Productos</h4>
    <table class="table table-bordered" id="tabla-productos">
        <thead class="table-dark">
            <tr>
                <th>Producto</th>
                <th>Cantidad</th>
                <th>Precio Unitario</th>
                <th></th>
            </tr>
        </thead>
        <tbody id="filas-productos"></tbody>
    </table>

    <button type="button" class="btn btn-secondary mb-3" onclick="agregarFila()">+ Agregar Producto</button>
    <br>
    <button type="submit" class="btn btn-primary">Guardar Salida</button>
    <a href="{{ route('salidas.index') }}" class="btn btn-danger">Cancelar</a>
</form>

<script>
    const productos = @json($productos);
    let contador = 0;

    function agregarFila() {
        const i = contador++;
        const opciones = productos.map(p =>
            `<option value="${p.id}">${p.nombre} (${p.referencia}) - Stock: ${p.stock_actual}</option>`
        ).join('');

        const fila = `
        <tr id="fila-${i}">
            <td>
                <select name="productos[${i}][id]" class="form-control" required>
                    <option value="">-- Seleccione --</option>
                    ${opciones}
                </select>
            </td>
            <td><input type="number" name="productos[${i}][cantidad]" class="form-control" min="1" value="1" required style="width:80px"></td>
            <td><input type="number" name="productos[${i}][precio]" class="form-control" min="0" step="0.01" required style="width:120px"></td>
            <td><button type="button" class="btn btn-danger btn-sm" onclick="document.getElementById('fila-${i}').remove()">✕</button></td>
        </tr>`;

        document.getElementById('filas-productos').insertAdjacentHTML('beforeend', fila);
    }

    agregarFila();
</script>
@endsection