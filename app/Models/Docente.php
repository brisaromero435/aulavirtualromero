<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Docente extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'apellido', 
        'email',
        'especialidad',
        'telefono',
        'dni',
        'estado'
    ];

    protected $table = 'docentes';

    // Método para nombre completo
    public function getNombreCompletoAttribute()
    {
        return "{$this->nombre} {$this->apellido}";
    }

    // Scope para docentes activos
    public function scopeActivos($query)
    {
        return $query->where('estado', 'activo');
    }
}