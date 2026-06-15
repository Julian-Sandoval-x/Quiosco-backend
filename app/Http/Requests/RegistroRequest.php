<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password as PasswordRules;

class RegistroRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'email' => [ 'required', 'email', 'unique:users,email' ],
            'password' => [
                'required',
                'confirmed',
                PasswordRules::min(8)->letters()->numbers()->symbols()
                ],
        ];
    }

    public function messages() {
        return [
            'name' => "El nombre es obligatorio",
            'email.required' => "El email es obligatorio",
            'email.email' => "El email debe ser una dirección de correo electrónico válida",
            'email.unique' => "El email ya está registrado",
            'password' => "El password debe contener al menos 8 caracteres, una letra, un número y un símbolo",
            'password.confirmed' => "Las contraseñas no coinciden"

        ];
    }
}
