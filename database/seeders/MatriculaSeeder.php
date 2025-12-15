<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MatriculaSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('matriculas')->insert([
            'estudiante_id' => '20201234',
            'ciclo' => '2024-2',
            'estado' => 'MATRICULADO'
        ]);
    }
}
