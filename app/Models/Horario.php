<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Horario extends Model
{
    use HasFactory;

    protected $fillable = [
        'dia_semana',
        'hora_apertura',
        'hora_cierre',
        'activo'
    ];

    protected $table = 'horarios';

    // Días de la semana
    const LUNES = 1;
    const MARTES = 2;
    const MIERCOLES = 3;
    const JUEVES = 4;
    const VIERNES = 5;
    const SABADO = 6;
    const DOMINGO = 7;

    /**
     * Obtener horario para un día específico
     */
    public static function obtenerHorario($diaSemana)
    {
        return static::where('dia_semana', $diaSemana)
                    ->where('activo', true)
                    ->first();
    }

    /**
     * Verificar si la escuela está abierta en este momento
     */
    public static function estaAbierto()
    {
        $diaActual = now()->dayOfWeekIso; // 1 (Lunes) to 7 (Domingo)
        $horaActual = now()->format('H:i:s');
        
        $horario = static::obtenerHorario($diaActual);
        
        if (!$horario) {
            return false;
        }

        return $horaActual >= $horario->hora_apertura && 
               $horaActual <= $horario->hora_cierre;
    }

    /**
     * Obtener minutos hasta la apertura/cierre
     */
    public static function tiempoParaAperturaCierre()
    {
        $diaActual = now()->dayOfWeekIso;
        $horaActual = now();
        
        $horario = static::obtenerHorario($diaActual);
        
        if (!$horario) {
            return null;
        }

        $apertura = today()->setTimeFromTimeString($horario->hora_apertura);
        $cierre = today()->setTimeFromTimeString($horario->hora_cierre);

        if ($horaActual < $apertura) {
            return [
                'tipo' => 'apertura',
                'minutos' => $horaActual->diffInMinutes($apertura)
            ];
        } elseif ($horaActual > $cierre) {
            return [
                'tipo' => 'cierre',
                'minutos' => $horaActual->diffInMinutes($cierre)
            ];
        }

        return [
            'tipo' => 'abierto',
            'minutos' => $horaActual->diffInMinutes($cierre)
        ];
    }
}