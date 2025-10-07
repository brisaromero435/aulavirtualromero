<?php

namespace App\Http\Controllers;

use App\Models\Aula;
use App\Models\Horario;
use App\Helpers\HorarioHelper;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DisponibilidadController extends Controller
{
    /**
     * Mostrar disponibilidad de aulas
     */
    public function index(Request $request)
    {
        $fecha = $request->input('fecha', now()->toDateString());
        $aulaId = $request->input('aula_id');

        $aulas = Aula::activas()->get();
        $aulaSeleccionada = null;
        $disponibilidad = [];

        if ($aulaId) {
            $aulaSeleccionada = Aula::find($aulaId);
            if ($aulaSeleccionada) {
                $disponibilidad = $aulaSeleccionada->calcularDisponibilidad($fecha);
            }
        }

        return view('disponibilidad.index', compact(
            'aulas',
            'aulaSeleccionada',
            'disponibilidad',
            'fecha'
        ));
    }

    /**
     * Ver disponibilidad en tiempo real
     */
    public function tiempoReal()
    {
        $aulas = Aula::activas()->get();
        $horarioActual = HorarioHelper::obtenerHorarioActual();
        $estaAbierto = HorarioHelper::estaAbiertoAhora();

        $aulasConEstado = [];
        foreach ($aulas as $aula) {
            $reservaActiva = $aula->reservas()
                ->where('fecha', now()->toDateString())
                ->where('hora_inicio', '<=', now()->format('H:i:s'))
                ->where('hora_fin', '>=', now()->format('H:i:s'))
                ->where('estado', 'activa')
                ->first();

            $aulasConEstado[] = [
                'aula' => $aula,
                'ocupada' => $reservaActiva !== null,
                'reserva_actual' => $reservaActiva
            ];
        }

        return view('disponibilidad.tiempo-real', compact(
            'aulasConEstado',
            'horarioActual',
            'estaAbierto'
        ));
    }

    /**
     * Ver horarios de la escuela
     */
    public function horarios()
    {
        $horarios = Horario::orderBy('dia_semana')->get();
        return view('disponibilidad.horarios', compact('horarios'));
    }

    /**
     * API: Obtener disponibilidad de aula
     */
    public function apiDisponibilidad($aulaId, $fecha)
    {
        $aula = Aula::find($aulaId);
        
        if (!$aula) {
            return response()->json(['error' => 'Aula no encontrada'], 404);
        }

        $disponibilidad = $aula->calcularDisponibilidad($fecha);

        return response()->json([
            'aula' => $aula->nombre,
            'fecha' => $fecha,
            'disponibilidad' => $disponibilidad
        ]);
    }

    /**
     * API: Verificar disponibilidad instantánea
     */
    public function apiVerificarDisponibilidad(Request $request)
    {
        $request->validate([
            'aula_id' => 'required|exists:aulas,id',
            'fecha' => 'required|date',
            'hora_inicio' => 'required|date_format:H:i',
            'hora_fin' => 'required|date_format:H:i|after:hora_inicio'
        ]);

        $aula = Aula::find($request->aula_id);
        $disponible = $aula->estaDisponibleEnHorario(
            $request->fecha,
            $request->hora_inicio,
            $request->hora_fin
        );

        return response()->json([
            'disponible' => $disponible,
            'mensaje' => $disponible ? 'Aula disponible' : 'Aula no disponible'
        ]);
    }
}