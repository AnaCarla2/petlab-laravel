<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Valida los datos para registrar una mascota.
 */
class StoreMascotaRequest extends FormRequest
{
    /**
     * Por ahora la API no exige inicio de sesión para este recurso.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Reglas tomadas del diagrama de clases y de la historia HU04.
     *
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'nombre' => ['required', 'string', 'max:50'],
            'especie' => ['required', 'string', 'max:30'],
            'raza' => ['nullable', 'string', 'max:50'],
            'sexo' => ['required', 'in:Macho,Hembra'],
            // Una mascota no puede haber nacido en el futuro
            'fecha_nacimiento' => ['nullable', 'date', 'before_or_equal:today'],
            'id_usuario' => ['required', 'exists:users,id'],
        ];
    }
}
