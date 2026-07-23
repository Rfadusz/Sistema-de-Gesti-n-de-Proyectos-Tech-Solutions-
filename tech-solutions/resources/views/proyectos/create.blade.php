@extends('layout')

@section('content')
<div class="card shadow-sm w-50 mx-auto mt-4">
    <div class="card-header bg-success text-white">
        <h5 class="mb-0">Crear Nuevo Proyecto</h5>
    </div>
    <div class="card-body">
        <form>
            <div class="mb-3"><label>Nombre del Proyecto</label><input type="text" class="form-control"></div>
            <div class="mb-3"><label>Responsable</label><input type="text" class="form-control"></div>
            <div class="mb-3"><label>Monto</label><input type="number" class="form-control"></div>
            <button type="button" class="btn btn-success">Guardar Simulación</button>
            <a href="{{ route('proyectos.index') }}" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>
@endsection