<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

abstract class ApiFormRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function messages(): array
    {
        return [
            'required' => 'El campo :attribute es obligatorio.',
            'string' => 'El campo :attribute debe ser texto.',
            'numeric' => 'El campo :attribute debe ser un número.',
            'integer' => 'El campo :attribute debe ser un número entero.',
            'boolean' => 'El campo :attribute debe ser verdadero o falso.',
            'email' => 'El campo :attribute debe ser un correo válido.',
            'unique' => 'El :attribute ya está registrado.',
            'url' => 'El campo :attribute debe ser una URL válida.',
            'exists' => 'El :attribute seleccionado no existe.',
            'in' => 'El valor de :attribute no es válido. Opciones: :values.',
            'min' => [
                'numeric' => 'El campo :attribute no puede ser menor que :min.',
                'string' => 'El campo :attribute debe tener al menos :min caracteres.',
            ],
            'max' => [
                'numeric' => 'El campo :attribute no puede ser mayor que :max.',
                'string' => 'El campo :attribute no puede superar los :max caracteres.',
            ],
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'nombre',
            'email' => 'correo',
            'password' => 'contraseña',
            'title' => 'título',
            'category' => 'categoría',
            'description' => 'descripción',
            'price' => 'precio',
            'duration' => 'duración',
            'lessons' => 'clases',
            'image' => 'imagen',
            'is_active' => 'activo',
            'course_id' => 'curso',
            'user_id' => 'estudiante',
            'type' => 'tipo',
            'file_url' => 'enlace del archivo',
            'status' => 'estado',
        ];
    }
}
