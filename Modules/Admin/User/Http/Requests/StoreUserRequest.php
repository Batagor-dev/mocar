<?php

namespace Admin\User\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Admin\User\Entities\Models\User;

class StoreUserRequest extends FormRequest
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
    public function rules(): array
    {
        return [
            // 'first_name'        => ['required', 'string', 'max:255'],
            // 'last_name'         => ['required', 'string', 'max:255'],
            'username'          => [
                                        'required',
                                        'string',
                                        'max:20',
                                        'min:4',
                                        'regex:/^[a-zA-Z0-9]+$/',
                                        Rule::unique(User::class),
                                    ],
            'email'             => [
                                        'required',
                                        'string',
                                        'email',
                                        'max:255',
                                        Rule::unique(User::class),
                                    ],
            'password'          => $this->passwordRules(),
        ];
    }

    public function messages(): array
    {
        return [
            // First name
            'first_name.required'   => 'Nama depan wajib diisi.',
            'first_name.string'     => 'Nama depan harus berupa teks.',
            'first_name.max'        => 'Nama depan maksimal 255 karakter.',

            // Last name
            'last_name.required'    => 'Nama belakang wajib diisi.',
            'last_name.string'      => 'Nama belakang harus berupa teks.',
            'last_name.max'         => 'Nama belakang maksimal 255 karakter.',

            // Username
            'username.required'     => 'Username wajib diisi.',
            'username.string'       => 'Username harus berupa teks.',
            'username.max'          => 'Username maksimal 20 karakter.',
            'username.min'          => 'Username minimal 4 karakter.',
            'username.regex'        => 'Username hanya boleh huruf dan angka tanpa spasi atau simbol.',

            // Email
            'email.required'        => 'Email wajib diisi.',
            'email.string'          => 'Email harus berupa teks.',
            'email.email'           => 'Format email tidak valid.',
            'email.max'             => 'Email maksimal 255 karakter.',
            'email.unique'          => 'Email ini sudah terdaftar.',

            // Password
            'password.required'     => 'Kata sandi wajib diisi.',
            'password.string'       => 'Kata sandi harus berupa teks.',
            'password.confirmed'    => 'Konfirmasi kata sandi tidak cocok.',
            'password.min'          => 'Kata sandi minimal harus 8 karakter.',
            'password.mixedCase'    => 'Kata sandi harus mengandung huruf besar dan kecil.',
            'password.numbers'      => 'Kata sandi harus mengandung angka.',
            'password.symbols'      => 'Kata sandi harus mengandung simbol.',
        ];
    }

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
