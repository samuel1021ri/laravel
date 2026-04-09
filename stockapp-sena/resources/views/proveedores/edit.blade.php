@extends('layouts.app')

@section('title', 'Editar Proveedor')

@section('content')
<h2>Editar Proveedor</h2>

<form action="{{ route('proveedores.update', $proveedor) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label class="form-label">Nombre</label>
        <input type="text" name="nombre" class="form-control" 
               value="{{ $proveedor->nombre }}" required maxlength="150">
        @error('nombre') <div class="text-danger">{{ $message }}</div> @enderror
    </div>
    <div class="mb-3">
        <label class="form-label">NIT</label>
        <input type="text" name="nit" class="form-control" 
               value="{{ $proveedor->nit }}" required maxlength="20">
        @error('nit') <div class="text-danger">{{ $message }}</div> @enderror
    </div>
    <div class="mb-3">
        <label class="form-label">Teléfono</label>
        <input type="text" name="telefono" class="form-control" 
               value="{{ $proveedor->telefono }}" maxlength="20">
    </div>
    <div class="mb-3">
        <label class="form-label">Ciudad</label>
        <input type="text" name="ciudad" class="form-control" 
               value="{{ $proveedor->ciudad }}" maxlength="80">
    </div>
    <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" 
               value="{{ $proveedor->email }}" maxlength="100">
    </div>
    <button type="submit" class="btn btn-primary">Actualizar</button>
    <a href="{{ route('proveedores.index') }}" class="btn btn-secondary">Cancelar</a>
</form>
@endsection