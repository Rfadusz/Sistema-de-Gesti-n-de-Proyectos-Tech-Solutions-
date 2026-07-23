@extends('layout')

@section('content')
<div class="card shadow-sm w-50 mx-auto mt-4">
    <div class="card-header bg-warning text-dark">
        <h5 class="mb-0">Editar Proyecto: {{ $proyecto['Nombre'] }}</h5>
    </div>
    <div class="card-body">
        <form>
            <div class="mb-3"><label>Nombre</label><input type="text" class="form-control" value="{{ $proyecto['Nombre'] }}"></div>
            <div class="mb-3"><label>Responsable</label><input type="text" class="form-control" value="{{ $proyecto['Responsable'] }}"></div>
            <div class="mb-3"><label>Estado</label>
                <select class="form-control">
                    <option selected>{{ $proyecto['Estado'] }}</option>
                    <option>Completado</option>
                </select>
            </div>
            <button type="button" class="btn btn-warning">Actualizar Simulación</button>
            <a href="{{ route('proyectos.index') }}" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>
@endsection