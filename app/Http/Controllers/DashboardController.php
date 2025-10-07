<?php

namespace App\Http\Controllers;

class DashboardController extends Controller
{
    public function home()
    {
        //$user = auth()->user();
        //if ($user->role === 'administrador') {
            return redirect()->route('admin.index');
       // }
        
        abort(403, 'Rol no reconocido');
    }

    public function admin()
    {
        $user = auth()->user();
        if ($user->role !== 'administrador') {
            // No es admin → lo mando a su panel con mensaje
            return redirect()->route('profesor.index')
                ->with('error', 'No estás autorizada para ver el panel de administrador.');
        }
        return view('admin.index');
    }

    public function profesor()
    {
        $user = auth()->user();
        // Si querés, dejamos que admin también vea el panel de profesor:
        if (!in_array($user->role, ['profesor', 'administrador'])) {
            abort(403, 'No autorizado');
        }
        return view('profesor.index');
    }
}