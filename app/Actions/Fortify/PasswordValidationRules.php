<?php

namespace App\Actions\Fortify;

use Illuminate\Validation\Rules\Password;

trait PasswordValidationRules
{
    /**
     * Get the validation rules used to validate passwords.
     *
     * @return array<int, \Illuminate\Contracts\Validation\Rule|array<mixed>|string>
     */
    protected function passwordRules(): array
    {
        return [
                    'required',
                    'string',
                    Password::min(8) // minimal 8 karakter
                    ->mixedCase() // harus ada huruf besar & kecil
                    ->letters()   // harus ada huruf
                    ->numbers()   // harus ada angka
                    ->symbols()   // harus ada simbol
                    ->uncompromised(), // cek jangan sampai ada di data breach
                    'confirmed'
                ];
    }
}
