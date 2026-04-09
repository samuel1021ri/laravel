@extends('layouts.app')

@section('title', 'Nuevo Proveedor')

@section('content')
<h2>Nuevo Proveedor</h2>

<form action="{{ route('proveedores.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label class="form-label">Nombre</label>
        <input type="text" name="nombre" class="form-control" required maxlength="150">
        @error('nombre') <div class="text-danger">{{ $message }}</div> @enderror
    </div>
    <div class="mb-3">
        <label class="form-label">NIT</label>
        <input type="text" name="nit" class="form-control" required maxlength="20">
        @error('nit') <div class="text-danger">{{ $message }}</div> @enderror
    </div>
    <div class="mb-3">
        <label class="form-label">Teléfono</label>
        <input type="text" name="telefono" class="form-control" maxlength="20">
    </div>
    <div class="mb-3">
        <label class="form-label">Ciudad</label>
        <input type="text" name="ciudad" class="form-control" maxlength="80">
    </div>
    <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" maxlength="100">
    </div>
    <button type="submit" class="btn btn-primary">Guardar</button>
    <a href="{{ route('proveedores.index') }}" class="btn btn-secondary">Cancelar</a>
</form>
@endsection