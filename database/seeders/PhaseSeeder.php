<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PhaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $phases = [
            ['name' => 'Fase 1: Inicio del Proyecto', 'description' => 'Acta de Constitución, Listado de Asistencias y Minutas'],
            ['name' => 'Fase 2: Planificación del Proyecto', 'description' => 'Plan de Gestión de Riesgos'],
            ['name' => 'Fase 3: Ejecución y Desarrollo', 'description' => 'Informe de requerimientos y Documento Técnico'],
            ['name' => 'Fase 4: Despliegue e Implementación', 'description' => 'Control de Cambios y Ficha Técnica'],
            ['name' => 'Fase 5: Cierre del Proyecto', 'description' => 'Acta de Aceptación, Acta de Cierre y Lecciones Aprendidas'],
        ];

        foreach ($phases as $phase) {
            \App\Models\Phase::create($phase);
        }
    }
}
