<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EstudianteSeeder extends Seeder
{
    public function run(): void
    {
        // IMPORTANTE: desactivar claves foráneas en SQLite
        DB::statement('PRAGMA foreign_keys = OFF');

        // Limpiar tablas relacionadas
        DB::table('matricula_curso')->delete();
        DB::table('matriculas')->delete();
        DB::table('estudiantes')->delete();

        // Volver a activar claves foráneas
        DB::statement('PRAGMA foreign_keys = ON');

        // Insertar estudiantes UNS
        DB::table('estudiantes')->insert([
            [
                'id' => '0202314040',
                'nombre' => 'Kenneth Murriel',
                'email' => 'kenneth.murriel@uns.edu.pe',
            ],
            [
                'id' => '0202314058',
                'nombre' => 'Luis Vasquez',
                'email' => 'luis.vasquez@uns.edu.pe',
            ]
        ]);
    }
}
