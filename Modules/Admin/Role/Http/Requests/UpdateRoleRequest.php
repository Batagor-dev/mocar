<?php

namespace Admin\Role\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateRoleRequest extends FormRequest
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
        $role = $this->route('role');
        return [
            'name' => [
                        'required',
                        Rule::unique('roles')->ignore($role, 'uuid'),
                    ]
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'                 => 'Nama peran wajib diisi',
            'name.unique'                   => 'Nama peran sudah ada',
        ];
    }
}
