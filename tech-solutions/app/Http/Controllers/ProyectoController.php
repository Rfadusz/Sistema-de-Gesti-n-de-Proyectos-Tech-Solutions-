<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Proyecto;
use Illuminate\Support\Facades\Http;

class ProyectoController extends Controller
{
    /**
     * Componente reutilizable para obtener el valor de la UF del día.
     */
    private function obtenerUF()
    {
        try {
            // Usamos withoutVerifying() temporalmente para evitar bloqueos de certificados locales en XAMPP
            $response = Http::withoutVerifying()->get('https://mindicador.cl/api/uf');
            if ($response->successful()) {
                return $response->json()['serie'][0]['valor'];
            }
            return 'No disponible';
        } catch (\Exception $e) {
            return 'Error de conexión';
        }
    }

    // 1. Controlador para obtener (listar) los proyectos
    public function index()
    {
        $proyectos = Proyecto::getProyectosEstaticos();
        $uf = $this->obtenerUF();
        return view('proyectos.index', compact('proyectos', 'uf'));
    }

    // 2. Controlador para crear un proyecto (Muestra la vista)
    public function create()
    {
        $uf = $this->obtenerUF();
        return view('proyectos.create', compact('uf'));
    }

    // 3. Controlador para obtener un proyecto por id
    public function show($id)
    {
        $proyectos = Proyecto::getProyectosEstaticos();
        $proyecto = $proyectos->firstWhere('Id', $id);
        $uf = $this->obtenerUF();
        
        return view('proyectos.show', compact('proyecto', 'uf'));
    }

    // 4. Controlador para actualizar un proyecto por id (Muestra la vista de edición)
    public function edit($id)
    {
        $proyectos = Proyecto::getProyectosEstaticos();
        $proyecto = $proyectos->firstWhere('Id', $id);
        $uf = $this->obtenerUF();
        
        return view('proyectos.edit', compact('proyecto', 'uf'));
    }

    // 5. Controlador para eliminar un proyecto por id (Muestra confirmación)
    public function delete($id)
    {
        $proyectos = Proyecto::getProyectosEstaticos();
        $proyecto = $proyectos->firstWhere('Id', $id);
        $uf = $this->obtenerUF();
        
        return view('proyectos.delete', compact('proyecto', 'uf'));
    }
}