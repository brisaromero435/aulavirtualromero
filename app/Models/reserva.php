<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reserva extends Model
{
    use HasFactory;

    protected $fillable = [
        'aula_id',
        'docente_id',
        'materia',
        'fecha',
        'hora_inicio',
        'hora_fin',
        'estado',
        'descripcion'
    ];

    protected $table = 'reservas';

    // Estados de reserva
    const ESTADO_ACTIVA = 'activa';
    const ESTADO_COMPLETADA = 'completada';
    const ESTADO_CANCELADA = 'cancelada';

    /**
     * Relación con el aula
     */
    public function aula()
    {
        return $this->belongsTo(Aula::class);
    }

    /**
     * Relación con el docente
     */
    public function docente()
    {
        return $this->belongsTo(Docente::class);
    }

    /**
     * Verificar si hay conflicto de horarios
     */
    public static function tieneConflicto($aulaId, $fecha, $horaInicio, $horaFin, $excluirReservaId = null)
    {
        $query = static::where('aula_id', $aulaId)
            ->where('fecha', $fecha)
            ->where('estado', self::ESTADO_ACTIVA)
            ->where(function($q) use ($horaInicio, $horaFin) {
                $q->whereBetween('hora_inicio', [$horaInicio, $horaFin])
                  ->orWhereBetween('hora_fin', [$horaInicio, $horaFin])
                  ->orWhere(function($q2) use ($horaInicio, $horaFin) {
                      $q2->where('hora_inicio', '<=', $horaInicio)
                         ->where('hora_fin', '>=', $horaFin);
                  });
            });

        if ($excluirReservaId) {
            $query->where('id', '!=', $excluirReservaId);
        }

        return $query->exists();
    }

    /**
     * Verificar si la reserva está activa ahora
     */
    public function estaActivaAhora()
    {
        $now = now();
        $fechaActual = $now->toDateString();
        $horaActual = $now->format('H:i:s');

        return $this->fecha == $fechaActual &&
               $this->hora_inicio <= $horaActual &&
               $this->hora_fin >= $horaActual &&
               $this->estado == self::ESTADO_ACTIVA;
    }

    /**
     * Obtener reservas activas para un aula
     */
    public static function reservasActivasAula($aulaId)
    {
        return static::where('aula_id', $aulaId)
            ->where('estado', self::ESTADO_ACTIVA)
            ->where('fecha', '>=', now()->toDateString())
            ->orderBy('fecha')
            ->orderBy('hora_inicio')
            ->get();
    }
}