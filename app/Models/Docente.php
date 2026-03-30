<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Docente extends Model
{
    use HasFactory;

    protected $table = 'docentes';

    protected $fillable = [
        'nombre',
        'apaterno',
        'amaterno'
    ];

    // Relación: Un Docente imparte muchas Materias
    public function materias()
    {
        return $this->hasMany(Materia::class, 'docente_id');
    }
}