<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Bachiller extends Model
{
    use HasFactory;

    protected $table = 'bachillers';

    protected $fillable = [
        'nombre',
        'matricula'
    ];

    // Relación: Un Bachiller tiene muchos Alumnos
    public function alumnos()
    {
        return $this->hasMany(Alumno::class, 'bachiller_id');
    }
}