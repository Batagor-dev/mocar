<?php

namespace Admin\User\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ChangeRoleUserRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'roles' => 'required|array|min:1'
        ];
    }

    public function messages(): array
    {
        return [
            'roles.required' => 'Role wajib dipilih',
            'roles.array'    => 'Role tidak ada daftarnya',
            'roles.min'      => 'Role dipilih minimal 1'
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
}
