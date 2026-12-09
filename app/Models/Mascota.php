<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Mascota extends Model
{
    // Nombre de la tabla y de su clave primaria (según el diseño de PetLab)
    protected $table = 'mascotas';
    protected $primaryKey = 'id_mascota';

    // Campos que se pueden guardar desde los formularios
    protected $fillable = [
        'nombre',
        'especie',
        'raza',
        'sexo',
        'fecha_nacimiento',
        'id_usuario',
    ];

    // Relación: cada mascota pertenece a un usuario (su dueño)
    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_usuario');
    }
}