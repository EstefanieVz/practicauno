<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UsuarioRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    // public function rules(): array
    // {
    //     return [
    //         //
    //         'nombre' => 'required|string|max:255',
    //         'apellidos' => 'required|string|max:255',
    //         'telefono' => 'required|numeric|digits_between:7,20',
    //         'correo' => 'required|email|max:255',
    //         'edad' => 'required|int|min:0|max:100',
    //     ];
    // }

    public function rules(): array
{
    return [
        'nombre'    => 'required|string|max:255',
        'apellidos' => 'required|string|max:255',
        'edad'      => 'required|numeric|min:1|max:120',
        'telefono'  => 'required|string|max:20|unique:usuarios,telefono',
        'correo'    => 'required|email|unique:usuarios,correo', 
    ];
}
    public function messages(): array
    {
        return [
            'nombre.required' => 'El campo nombre es obligatorio.',
            'apellidos.required' => 'El campo apellidos es obligatorio.',
            'edad.required' => 'El campo edad debe ser un número entero.',
            'telefono.required' => 'El campo teléfono es obligatorio.',
            'correo.required' => 'El campo correo es obligatorio.',
            'correo.unique'   => 'Este correo ya pertenece a un tripulante registrado.',
            'telefono.unique' => 'Este número de contacto ya está en nuestra base de datos.',
            'correo.email'    => 'El formato del correo no es válido para coordenadas estelares.'
        ];
    }
}
