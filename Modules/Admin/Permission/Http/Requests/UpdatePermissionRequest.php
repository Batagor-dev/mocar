<?php

namespace Admin\Permission\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePermissionRequest extends FormRequest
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
        $permission = $this->route('permission');
        return [
            'name'                  => [
                                            'required',
                                            Rule::unique('permissions')->ignore($permission, 'uuid'),
                                        ],
            'permission_group_id'   => ['required'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'                 => 'Nama permission wajib diisi',
            'name.unique'                   => 'Nama permission sudah ada',
            'permission_group_id.required'  => 'Group Hak Akses wajib dipilih'
        ];
    }
}
