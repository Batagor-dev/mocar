<?php

namespace App\Actions\Fortify;

use Module\User\Entities\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Laravel\Fortify\Contracts\CreatesNewUsers;
use Illuminate\Support\Facades\DB;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules;

    /**
     * Validate and create a newly registered user.
     *
     * @param  array<string, string>  $input
     */
    public function create(array $input): User
    {
        Validator::make($input, [
            'first_name'        => ['required', 'string', 'max:255'],
            'last_name'         => ['required', 'string', 'max:255'],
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
        ], [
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

        ])->validate();

        return DB::transaction(function () use ($input) {
            $user = User::create([
                'username'  => $input['username'],
                'email'     => $input['email'],
                'password'  => Hash::make($input['password']),
            ]);

            $user->profile()->create([
                'first_name' => $input['first_name'],
                'last_name'  => $input['last_name'],
            ]);

            $user->assignRole('User');

            return $user;
        });
    }
}
