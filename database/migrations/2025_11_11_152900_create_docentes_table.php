<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Define la tabla 'docentes'
        Schema::create('docentes', function (Blueprint $table) {
            $table->id(); // ID (clave primaria)

            // 🔑 AÑADIDO: Columna para el nombre completo. No puede ser nula.
            $table->string('nombre_completo', 255)->nullable(false);

            // 🔑 AÑADIDO: Columna para la materia principal (la 'empresa' del formulario)
            $table->string('materia_principal', 100)->nullable();

            // 🔑 AÑADIDO: Columna para el teléfono
            $table->string('telefono', 20)->nullable();

            $table->timestamps(); // created_at y updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('docentes');
    }
};
