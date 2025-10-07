<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Aula extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'codigo',
        'capacidad',
        'ubicacion',
        'tipo',
        'estado',
        'descripcion'
    ];

    protected $table = 'aulas';

    // Estados posibles del aula
    const ESTADO_DISPONIBLE = 'disponible';
    const ESTADO_OCUPADA = 'ocupada';
    const ESTADO_MANTENIMIENTO = 'mantenimiento';
    const ESTADO_INACTIVA = 'inactiva';

    // Tipos de aula
    const TIPO_REGULAR = 'regular';
    const TIPO_LABORATORIO = 'laboratorio';
    const TIPO_AUDITORIO = 'auditorio';
    const TYPE_SMART = 'inteligente';

    /**
     * Scope para aulas disponibles
     */
    public function scopeDisponibles($query)
    {
        return $query->where('estado', self::ESTADO_DISPONIBLE);
    }

    /**
     * Scope para aulas activas
     */
    public function scopeActivas($query)
    {
        return $query->where('estado', '!=', self::ESTADO_INACTIVA);
    }

    /**
     * Verificar si el aula está disponible
     */
    public function estaDisponible()
    {
        return $this->estado === self::ESTADO_DISPONIBLE;
    }

    /**
     * Ocupar el aula
     */
    public function ocupar()
    {
        $this->estado = self::ESTADO_OCUPADA;
        return $this->save();
    }

    /**
     * Liberar el aula
     */
    public function liberar()
    {
        $this->estado = self::ESTADO_DISPONIBLE;
        return $this->save();
    }

    /**
     * Poner en mantenimiento
     */
    public function ponerEnMantenimiento()
    {
        $this->estado = self::ESTADO_MANTENIMIENTO;
        return $this->save();
    }

    /**
     * Relación con reservas (un aula puede tener muchas reservas)
     */
    public function reservas()
    {
        return $this->hasMany(Reserva::class);
    }

    /**
     * Obtener reservas activas
     */
    public function reservasActivas()
    {
        return $this->reservas()->where('estado', Reserva::ESTADO_ACTIVA);
    }
}