<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UpdateProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $userId = $this->user()->id;

        return [
            'firstname' => ['required', 'string', 'max:100'],
            'lastname'  => ['required', 'string', 'max:100'],
            'username'  => ['required', 'string', 'max:100', 'alpha_dash', Rule::unique('users', 'username')->ignore($userId)],
            // Check uniqueness except for this user's own record. Without ignore, saving your own profile would fail because "email already exists" (it's yours).
            'email'     => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($userId)],
            'phone'     => ['nullable', 'string', 'max:30'],
            'bio'       => ['nullable', 'string', 'max:1000'],
            'avatar'    => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp',
            // max:2048 — Caps file size at 2048 KB (2 MB)
            'max:2048'],
            'password'  => ['nullable', 'confirmed', Password::min(8)->mixedCase()->numbers()],
        ];
    }
}
