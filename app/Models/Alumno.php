<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Alumno extends Model
{
    use HasFactory;

    protected $table = 'alumnos';

    protected $fillable = [
        'nombre',
        'apaterno',
        'amaterno',
        'bachiller_id' // Llave foránea
    ];

    // Relación: Un Alumno pertenece a un Bachiller
    public function bachiller()
    {
        return $this->belongsTo(Bachiller::class, 'bachiller_id');
    }

    // Relación: Muchos a Muchos con Materia
    public function materias()
    {
        return $this->belongsToMany(Materia::class, 'alumno_materia', 'alumno_id', 'materia_id');
    }
}