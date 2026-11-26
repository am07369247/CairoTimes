<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        // why use FormRequest instead of validating in the controller?
        // 1. Cleaner controller code (separation of concerns)
        // 2. Reusable validation logic (can be used in multiple controllers web,api)
        //3. follow laravel best practices
        
        return [
            'firstname' => ['required', 'string', 'max:100'],
            'lastname'  => ['required', 'string', 'max:100'],
            // alpha_dash -> allows letters, numbers, dashes and underscores only!
            'username'  => ['required', 'string', 'max:100', 'alpha_dash', 'unique:users,username'],
            'email'     => ['required', 'email', 'max:255', 'unique:users,email'],
            // confirmed -> auto-requires password_confirmation field.
            'password'  => ['required', 'confirmed', Password::min(8)->mixedCase()->numbers()],
            'phone'     => ['nullable', 'string', 'max:30'],
        ];
    }
}
