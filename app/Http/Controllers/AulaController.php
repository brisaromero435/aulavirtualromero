<?php

namespace App\Http\Controllers;

use App\Models\Aula;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AulaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $aulas = Aula::orderBy('nombre')->get();
            return view('aulas.index', compact('aulas'));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error al cargar la lista de aulas: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $tipos = [
            Aula::TIPO_REGULAR => 'Regular',
            Aula::TIPO_LABORATORIO => 'Laboratorio',
            Aula::TIPO_AUDITORIO => 'Auditorio',
            Aula::TYPE_SMART => 'Inteligente'
        ];

        $estados = [
            Aula::ESTADO_DISPONIBLE => 'Disponible',
            Aula::ESTADO_OCUPADA => 'Ocupada',
            Aula::ESTADO_MANTENIMIENTO => 'Mantenimiento',
            Aula::ESTADO_INACTIVA => 'Inactiva'
        ];

        return view('aulas.create', compact('tipos', 'estados'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nombre' => 'required|string|max:100',
            'codigo' => 'required|string|max:50|unique:aulas,codigo',
            'capacidad' => 'required|integer|min:1',
            'ubicacion' => 'required|string|max:200',
            'tipo' => 'required|in:regular,laboratorio,auditorio,inteligente',
            'estado' => 'required|in:disponible,ocupada,mantenimiento,inactiva',
            'descripcion' => 'nullable|string',
            'caracteristicas' => 'nullable|array'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            Aula::create($request->all());
            return redirect()->route('aulas.index')
                ->with('success', 'Aula creada exitosamente.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error al crear el aula: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        try {
            $aula = Aula::findOrFail($id);
            return view('aulas.show', compact('aula'));
        } catch (\Exception $e) {
            return redirect()->route('aulas.index')
                ->with('error', 'Aula no encontrada.');
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        try {
            $aula = Aula::findOrFail($id);
            
            $tipos = [
                Aula::TIPO_REGULAR => 'Regular',
                Aula::TIPO_LABORATORIO => 'Laboratorio',
                Aula::TIPO_AUDITORIO => 'Auditorio',
                Aula::TYPE_SMART => 'Inteligente'
            ];

            $estados = [
                Aula::ESTADO_DISPONIBLE => 'Disponible',
                Aula::ESTADO_OCUPADA => 'Ocupada',
                Aula::ESTADO_MANTENIMIENTO => 'Mantenimiento',
                Aula::ESTADO_INACTIVA => 'Inactiva'
            ];

            return view('aulas.edit', compact('aula', 'tipos', 'estados'));
        } catch (\Exception $e) {
            return redirect()->route('aulas.index')
                ->with('error', 'Aula no encontrada.');
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        try {
            $aula = Aula::findOrFail($id);
            
            $validator = Validator::make($request->all(), [
                'nombre' => 'required|string|max:100',
                'codigo' => 'required|string|max:50|unique:aulas,codigo,' . $id,
                'capacidad' => 'required|integer|min:1',
                'ubicacion' => 'required|string|max:200',
                'tipo' => 'required|in:regular,laboratorio,auditorio,inteligente',
                'estado' => 'required|in:disponible,ocupada,mantenimiento,inactiva',
                'descripcion' => 'nullable|string',
                'caracteristicas' => 'nullable|array'
            ]);

            if ($validator->fails()) {
                return redirect()->back()
                    ->withErrors($validator)
                    ->withInput();
            }

            $aula->update($request->all());
            
            return redirect()->route('aulas.index')
                ->with('success', 'Aula actualizada exitosamente.');
                
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error al actualizar el aula: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            $aula = Aula::findOrFail($id);
            $aula->delete();
            
            return redirect()->route('aulas.index')
                ->with('success', 'Aula eliminada exitosamente.');
                
        } catch (\Exception $e) {
            return redirect()->route('aulas.index')
                ->with('error', 'Error al eliminar el aula: ' . $e->getMessage());
        }
    }

    /**
     * Cambiar estado del aula
     */
    public function cambiarEstado($id, $estado)
    {
        try {
            $aula = Aula::findOrFail($id);
            
            if (!in_array($estado, [
                Aula::ESTADO_DISPONIBLE,
                Aula::ESTADO_OCUPADA,
                Aula::ESTADO_MANTENIMIENTO,
                Aula::ESTADO_INACTIVA
            ])) {
                return redirect()->back()
                    ->with('error', 'Estado no válido.');
            }

            $aula->estado = $estado;
            $aula->save();
            
            return redirect()->back()
                ->with('success', 'Estado del aula actualizado.');
                
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error al cambiar el estado: ' . $e->getMessage());
        }
    }

    /**
     * Mostrar aulas disponibles
     */
    public function disponibles()
    {
        try {
            $aulas = Aula::disponibles()->orderBy('nombre')->get();
            return view('aulas.disponibles', compact('aulas'));
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error al cargar aulas disponibles: ' . $e->getMessage());
        }
    }

    /**
     * Ocupar aula
     */
    public function ocupar($id)
    {
        try {
            $aula = Aula::findOrFail($id);
            
            if (!$aula->estaDisponible()) {
                return redirect()->back()
                    ->with('error', 'El aula no está disponible.');
            }

            $aula->ocupar();
            
            return redirect()->back()
                ->with('success', 'Aula ocupada exitosamente.');
                
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error al ocupar el aula: ' . $e->getMessage());
        }
    }

    /**
     * Liberar aula
     */
    public function liberar($id)
    {
        try {
            $aula = Aula::findOrFail($id);
            $aula->liberar();
            
            return redirect()->back()
                ->with('success', 'Aula liberada exitosamente.');
                
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error al liberar el aula: ' . $e->getMessage());
        }
    }
}