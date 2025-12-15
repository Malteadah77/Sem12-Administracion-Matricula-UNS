<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Estudiante;

class AuthController extends Controller
{
    // Muestra el formulario de login
    public function showLogin()
    {
        return view('login');
    }

    // Procesa el login (simulado)
    public function login(Request $request)
    {
        // Buscamos al estudiante por su código
        $estudiante = Estudiante::find($request->codigo);

        // Si no existe, regresamos con error
        if (!$estudiante) {
            return back()->with('error', 'Código de estudiante no válido');
        }

        // Guardamos al estudiante en sesión
        session([
            'estudiante_id' => $estudiante->id,
            'estudiante_nombre' => $estudiante->nombre
        ]);

        // Redirigimos al dashboard
        return redirect('/dashboard');
    }

    // Cerrar sesión
    public function logout()
    {
        session()->flush();
        return redirect('/login');
    }
}
