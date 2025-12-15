<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Curso extends Model
{
    protected $fillable = [
        'codigo',
        'nombre',
        'cupos',
        'horario',
        'prerrequisito'
    ];

    // Relación muchos a muchos con matrículas
    public function matriculas()
    {
        return $this->belongsToMany(Matricula::class, 'matricula_curso');
    }
}
