@extends('layout')

@section('content')
<div class="card shadow-sm border-danger w-50 mx-auto mt-4">
    <div class="card-header bg-danger text-white">
        <h5 class="mb-0">Confirmación de Eliminación</h5>
    </div>
    <div class="card-body text-center">
        <h5 class="text-danger mt-2">¿Estás absolutamente seguro de eliminar "{{ $proyecto['Nombre'] }}"?</h5>
        <p class="text-muted">Esta acción no se puede deshacer.</p>
        <div class="mt-4">
            <button type="button" class="btn btn-danger">Sí, Eliminar de forma Definitiva</button>
            <a href="{{ route('proyectos.index') }}" class="btn btn-secondary">Cancelar y Volver</a>
        </div>
    </div>
</div>
@endsection