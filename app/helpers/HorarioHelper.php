<?php

namespace App\Helpers;

use App\Models\Horario;

class HorarioHelper
{
    /**
     * Verificar si un horario está dentro del horario escolar
     */
    public static function estaDentroHorarioEscolar($fecha, $horaInicio, $horaFin)
    {
        $diaSemana = date('N', strtotime($fecha));
        $horario = Horario::obtenerHorario($diaSemana);

        if (!$horario || !$horario->activo) {
            return false;
        }

        return $horaInicio >= $horario->hora_apertura && 
               $horaFin <= $horario->hora_cierre &&
               $horaInicio < $horaFin;
    }

    /**
     * Obtener horario actual de la escuela
     */
    public static function obtenerHorarioActual()
    {
        $diaActual = now()->dayOfWeekIso;
        return Horario::obtenerHorario($diaActual);
    }

    /**
     * Verificar si la escuela está abierta ahora
     */
    public static function estaAbiertoAhora()
    {
        return Horario::estaAbierto();
    }

    /**
     * Generar slots de tiempo disponibles
     */
    public static function generarSlotsTiempo($duracionMinutos = 60)
    {
        $slots = [];
        $horaActual = now()->setTime(0, 0);
        
        for ($i = 0; $i < 96; $i++) { // 96 slots de 15 minutos
            $slotInicio = $horaActual->copy()->addMinutes($i * 15);
            $slotFin = $slotInicio->copy()->addMinutes($duracionMinutos);
            
            $slots[] = [
                'inicio' => $slotInicio->format('H:i'),
                'fin' => $slotFin->format('H:i'),
                'label' => $slotInicio->format('H:i') . ' - ' . $slotFin->format('H:i')
            ];
        }

        return $slots;
    }
}