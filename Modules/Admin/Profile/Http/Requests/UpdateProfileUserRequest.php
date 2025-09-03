<?php

namespace Admin\Profile\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Admin\User\Entities\Models\User;

class UpdateProfileUserRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $user = $this->route('user') ?? auth()->user()->uuid;
        return [
            'username'   => [
                                'required',
                                'string',
                                'max:20',
                                'min:4',
                                'regex:/^[a-zA-Z0-9]+$/',
                                Rule::unique(User::class)->ignore($user,'uuid'),
                            ],
            'email'      => [
                                'required',
                                'string',
                                'email',
                                'max:255',
                                Rule::unique(User::class)->ignore($user,'uuid'),
                            ],
            'pob'       => ['nullable','string'],
            'dob'       => ['nullable','date_format:Y-m-d'],
            'bio'       => ['nullable'],
            'first_name'=> ['nullable'],
            'last_name' => ['nullable'],
            'phone'     => ['nullable'],
        ];
    }

    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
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
}
