<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Materia extends Model
{
    use HasFactory;

    protected $table = 'materias';

    protected $fillable = [
        'nombre',
        'docente_id' // Impartida por un docente
    ];

    // Relación: Muchos a Muchos con Alumnos
    public function alumnos()
    {
        return $this->belongsToMany(Alumno::class, 'alumno_materia', 'materia_id', 'alumno_id');
    }

    // Relación: Pertenece a un Docente
    public function docente()
    {
        return $this->belongsTo(Docente::class, 'docente_id');
    }
}