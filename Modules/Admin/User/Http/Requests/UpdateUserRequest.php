<?php

namespace Admin\User\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Admin\User\Entities\Models\User;

class UpdateUserRequest extends FormRequest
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
        $user = $this->route('user'); // asumsi route model binding

        return [
            // 'first_name' => ['required', 'string', 'max:255'],
            // 'last_name'  => ['required', 'string', 'max:255'],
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
            'password'   => $this->passwordRules(),
        ];
    }

    public function messages(): array
    {
        // sama seperti StoreUserRequest
        return (new StoreUserRequest)->messages();
    }

    protected function passwordRules(): array
    {
        return [
                    'nullable',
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
