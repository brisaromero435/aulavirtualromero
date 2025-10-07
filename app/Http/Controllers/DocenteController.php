<?php

namespace App\Http\Controllers;

use App\Models\Docente;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class DocenteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $docentes = Docente::orderBy('nombre')->get();
            return view('docentes.index', compact('docentes'));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error al cargar la lista de docentes: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('docentes.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nombre' => 'required|string|max:100',
            'apellido' => 'required|string|max:100',
            'email' => 'required|email|unique:docentes,email',
            'especialidad' => 'required|string|max:150',
            'telefono' => 'nullable|string|max:20',
            'dni' => 'required|string|max:15|unique:docentes,dni'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            Docente::create($request->all());
            return redirect()->route('docentes.index')
                ->with('success', 'Docente creado exitosamente.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error al crear el docente: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        try {
            $docente = Docente::findOrFail($id);
            return view('docentes.show', compact('docente'));
        } catch (\Exception $e) {
            return redirect()->route('docentes.index')
                ->with('error', 'Docente no encontrado.');
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        try {
            $docente = Docente::findOrFail($id);
            return view('docentes.edit', compact('docente'));
        } catch (\Exception $e) {
            return redirect()->route('docentes.index')
                ->with('error', 'Docente no encontrado.');
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        try {
            $docente = Docente::findOrFail($id);
            
            $validator = Validator::make($request->all(), [
                'nombre' => 'required|string|max:100',
                'apellido' => 'required|string|max:100',
                'email' => 'required|email|unique:docentes,email,' . $id,
                'especialidad' => 'required|string|max:150',
                'telefono' => 'nullable|string|max:20',
                'dni' => 'required|string|max:15|unique:docentes,dni,' . $id
            ]);

            if ($validator->fails()) {
                return redirect()->back()
                    ->withErrors($validator)
                    ->withInput();
            }

            $docente->update($request->all());
            
            return redirect()->route('docentes.index')
                ->with('success', 'Docente actualizado exitosamente.');
                
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error al actualizar el docente: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            $docente = Docente::findOrFail($id);
            $docente->delete();
            
            return redirect()->route('docentes.index')
                ->with('success', 'Docente eliminado exitosamente.');
                
        } catch (\Exception $e) {
            return redirect()->route('docentes.index')
                ->with('error', 'Error al eliminar el docente: ' . $e->getMessage());
        }
    }

    /**
     * Cambiar estado del docente
     */
    public function cambiarEstado($id)
    {
        try {
            $docente = Docente::findOrFail($id);
            $docente->estado = $docente->estado == 'activo' ? 'inactivo' : 'activo';
            $docente->save();
            
            return redirect()->back()
                ->with('success', 'Estado del docente actualizado.');
                
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error al cambiar el estado: ' . $e->getMessage());
        }
    }
}