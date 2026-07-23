@extends('layout')

@section('content')
<div class="card shadow-sm w-50 mx-auto mt-4">
    <div class="card-header bg-info text-white">
        <h5 class="mb-0">Detalle del Proyecto: {{ $proyecto['Nombre'] }}</h5>
    </div>
    <div class="card-body">
        <ul class="list-group list-group-flush mb-3">
            <li class="list-group-item"><strong>ID:</strong> {{ $proyecto['Id'] }}</li>
            <li class="list-group-item"><strong>Estado:</strong> {{ $proyecto['Estado'] }}</li>
            <li class="list-group-item"><strong>Fecha de Inicio:</strong> {{ $proyecto['Fecha_Inicio'] }}</li>
            <li class="list-group-item"><strong>Responsable:</strong> {{ $proyecto['Responsable'] }}</li>
            <li class="list-group-item"><strong>Monto:</strong> ${{ number_format($proyecto['Monto'], 0, ',', '.') }}</li>
        </ul>
        <a href="{{ route('proyectos.index') }}" class="btn btn-primary">Volver al Listado</a>
    </div>
</div>
@endsection