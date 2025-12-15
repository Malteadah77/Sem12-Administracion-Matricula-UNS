<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Matricula extends Model
{
    protected $fillable = [
        'estudiante_id',
        'ciclo',
        'estado'
    ];

    // Una matrícula pertenece a un estudiante
    public function estudiante()
    {
        return $this->belongsTo(Estudiante::class);
    }

    // Una matrícula tiene muchos cursos
    public function cursos()
    {
        return $this->belongsToMany(Curso::class, 'matricula_curso');
    }
}
