<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Representa una mascota registrada en PetLab (tabla 'mascotas').
 */
class Mascota extends Model
{
    /** Nombre de la tabla y de su clave primaria, según el modelo lógico. */
    protected $table = 'mascotas';

    protected $primaryKey = 'id_mascota';

    /** Campos que se pueden asignar con create() y update(). */
    protected $fillable = [
        'nombre',
        'especie',
        'raza',
        'sexo',
        'fecha_nacimiento',
        'id_usuario',
    ];

    /**
     * Una mascota pertenece a un usuario, su propietario (N:1).
     */
    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_usuario');
    }
}
