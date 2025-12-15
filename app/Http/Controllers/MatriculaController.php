<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Curso;
use App\Models\Matricula;

class MatriculaController extends Controller
{
    // Mostrar formulario de matrícula
    public function index()
    {
        // Seguridad mínima por sesión
        if (!session('estudiante_id')) {
            return redirect('/login');
        }

        $cursos = Curso::all();
        return view('matricula', compact('cursos'));
    }

    // Procesar matrícula
    public function store(Request $request)
    {
        $estudianteId = session('estudiante_id');
        $cursosSeleccionados = $request->cursos ?? [];

        // Crear matrícula
        $matricula = Matricula::create([
            'estudiante_id' => $estudianteId,
            'ciclo' => '2024-2',
            'estado' => 'MATRICULADO'
        ]);

        $horarios = [];

        foreach ($cursosSeleccionados as $codigo) {

            $curso = Curso::where('codigo', $codigo)->first();

            // ❌ Validar cupos
            if ($curso->cupos <= 0) {
                return back()->with('error', [
                    'curso' => $curso->nombre,
                    'mensaje' => 'No cumple prerrequisito'
                ]);
            }

            // ❌ Validar prerrequisito
            if ($curso->prerrequisito) {
                $aprobado = Matricula::where('estudiante_id', $estudianteId)
                    ->whereHas('cursos', function ($q) use ($curso) {
                        $q->where('codigo', $curso->prerrequisito);
                    })->exists();

                if (!$aprobado) {
                    return back()->with('error', [
                        'curso' => $curso->nombre,
                        'mensaje' => 'No cumple prerrequisito'
                    ]);
                }
            }

            // ❌ Validar choque de horario
            if (in_array($curso->horario, $horarios)) {
                return back()->with('error', [
                    'curso' => $curso->nombre,
                    'mensaje' => 'No cumple prerrequisito'
                ]);
            }

            $horarios[] = $curso->horario;

            // Registrar curso
            $matricula->cursos()->attach($curso->id);

            // Reducir cupo
            $curso->decrement('cupos');
        }

        return redirect('/dashboard')->with('success', 'Matrícula registrada correctamente');
    }

    // Mostrar historial académico
    public function historial()
    {
        if (!session('estudiante_id')) {
            return redirect('/login');
        }

        $matriculas = Matricula::with('cursos')
            ->where('estudiante_id', session('estudiante_id'))
            ->get();

        return view('historial', compact('matriculas'));
    }

    // Descargar constancia de matrícula
    public function constancia()
    {
        if (!session('estudiante_id')) {
            return redirect('/login');
        }

        $matricula = Matricula::with('cursos')
            ->where('estudiante_id', session('estudiante_id'))
            ->latest()
            ->first();

        return response()->view('constancia', compact('matricula'))
            ->header('Content-Type', 'text/html')
            ->header('Content-Disposition', 'attachment; filename=constancia_matricula.html');
    }
}
