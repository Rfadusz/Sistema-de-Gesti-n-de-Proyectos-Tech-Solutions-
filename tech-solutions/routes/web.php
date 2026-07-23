<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProyectoController;

Route::get('/', function () {
    return view('welcome');
});

// 1. Listar todos los proyectos
Route::get('/proyectos', [ProyectoController::class, 'index'])->name('proyectos.index');

// 2. Vista para crear un proyecto
Route::get('/proyectos/crear/nuevo', [ProyectoController::class, 'create'])->name('proyectos.create');

// 3. Obtener un proyecto por su id
Route::get('/proyectos/{id}', [ProyectoController::class, 'show'])->name('proyectos.show');

// 4. Vista para actualizar un proyecto por id
Route::get('/proyectos/{id}/editar', [ProyectoController::class, 'edit'])->name('proyectos.edit');

// 5. Vista para eliminar un proyecto por id
Route::get('/proyectos/{id}/eliminar', [ProyectoController::class, 'delete'])->name('proyectos.delete');