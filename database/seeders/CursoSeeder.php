<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CursoSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('cursos')->insert([
            [
                'codigo' => 'IS101',
                'nombre' => 'Algoritmos',
                'cupos' => 30,
                'horario' => 'LUN-08',
                'prerrequisito' => null
            ],
            [
                'codigo' => 'IS203',
                'nombre' => 'Base de Datos',
                'cupos' => 25,
                'horario' => 'LUN-08', // choque intencional
                'prerrequisito' => 'IS101'
            ],
            [
                'codigo' => 'IS301',
                'nombre' => 'Ingeniería de Software',
                'cupos' => 20,
                'horario' => 'MAR-10',
                'prerrequisito' => 'IS203'
            ]
        ]);
    }
}
