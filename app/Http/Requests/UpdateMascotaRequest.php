<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Valida los datos para actualizar una mascota.
 * Usa las mismas reglas que el registro, con 'sometimes' para permitir cambios parciales.
 */
class UpdateMascotaRequest extends FormRequest
{
    /**
     * Por ahora la API no exige inicio de sesión para este recurso.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'nombre' => ['sometimes', 'required', 'string', 'max:50'],
            'especie' => ['sometimes', 'required', 'string', 'max:30'],
            'raza' => ['nullable', 'string', 'max:50'],
            'sexo' => ['sometimes', 'required', 'in:Macho,Hembra'],
            'fecha_nacimiento' => ['nullable', 'date', 'before_or_equal:today'],
            'id_usuario' => ['sometimes', 'required', 'exists:users,id'],
        ];
    }
}
