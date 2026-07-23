@extends('layout')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
        <h4 class="mb-0">Listado de Proyectos</h4>
        <a href="{{ route('proyectos.create') }}" class="btn btn-light btn-sm">Agregar Proyecto</a>
    </div>
    <div class="card-body">
        <table class="table table-bordered table-striped text-center align-middle">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Fecha Inicio</th>
                    <th>Estado</th>
                    <th>Responsable</th>
                    <th>Monto</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($proyectos as $proyecto)
                <tr>
                    <td>{{ $proyecto['Id'] }}</td>
                    <td>{{ $proyecto['Nombre'] }}</td>
                    <td>{{ $proyecto['Fecha_Inicio'] }}</td>
                    <td>
                        <span class="badge bg-secondary">{{ $proyecto['Estado'] }}</span>
                    </td>
                    <td>{{ $proyecto['Responsable'] }}</td>
                    <td>${{ number_format($proyecto['Monto'], 0, ',', '.') }}</td>
                    <td>
                        <!-- Botones hacia las otras rutas exigidas -->
                        <a href="{{ route('proyectos.show', $proyecto['Id']) }}" class="btn btn-info btn-sm">Ver</a>
                        <a href="{{ route('proyectos.edit', $proyecto['Id']) }}" class="btn btn-warning btn-sm">Editar</a>
                        <a href="{{ route('proyectos.delete', $proyecto['Id']) }}" class="btn btn-danger btn-sm">Eliminar</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection