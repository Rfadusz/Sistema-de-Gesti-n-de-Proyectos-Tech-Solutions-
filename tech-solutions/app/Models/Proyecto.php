<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Proyecto extends Model
{
    // Método estático para simular la base de datos según los requerimientos
    public static function getProyectosEstaticos()
    {
        return collect([
            [
                'Id' => 1, 
                'Nombre' => 'Sistema ERP', 
                'Fecha_Inicio' => '2026-08-01', 
                'Estado' => 'Activo', 
                'Responsable' => 'Ricky', 
                'Monto' => 5000000
            ],
            [
                'Id' => 2, 
                'Nombre' => 'Migración Cloud', 
                'Fecha_Inicio' => '2026-09-15', 
                'Estado' => 'Planificación', 
                'Responsable' => 'Fadu', 
                'Monto' => 3500000
            ],
            [
                'Id' => 3, 
                'Nombre' => 'App Móvil Fintech', 
                'Fecha_Inicio' => '2026-10-20', 
                'Estado' => 'Pausado', 
                'Responsable' => 'Tech Solutions', 
                'Monto' => 8000000
            ]
        ]);
    }
}