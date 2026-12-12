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
        // Crea la tabla 'mascotas' según el diagrama de clases de PetLab
        Schema::create('mascotas', function (Blueprint $table) {
            $table->id('id_mascota');                 // Clave primaria
            $table->string('nombre', 50);             // Nombre de la mascota
            $table->string('especie', 30);            // Ej.: perro, gato
            $table->string('raza', 50)->nullable();   // Opcional
            $table->string('sexo', 20);               // Macho / Hembra
            $table->date('fecha_nacimiento')->nullable();

            // Clave foránea: el dueño es un registro de la tabla 'users'
            $table->foreignId('id_usuario')
                ->constrained('users')
                ->cascadeOnDelete();                // Si se borra el dueño, se borran sus mascotas

            $table->timestamps();                     // created_at y updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mascotas');
    }
};
