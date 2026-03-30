<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Tutoria extends Model
{
    use HasFactory;

    protected $table = 'tutorias';

    protected $fillable = [
        'alumno_id',
        'docente_id', 
        'observaciones',
        'fecha'
    ];

    // Relación: La tutoría pertenece a un Alumno
    public function alumno()
    {
        return $this->belongsTo(Alumno::class, 'alumno_id');
    }

    // Relación: La tutoría es impartida por un Docente
    public function tutor()
    {
        return $this->belongsTo(Docente::class, 'docente_id');
    }
}