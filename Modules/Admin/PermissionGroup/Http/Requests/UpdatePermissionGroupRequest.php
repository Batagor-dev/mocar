<?php

namespace Admin\PermissionGroup\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Module\PermissionGroup\Entities\Models\PermissionGroup;

class UpdatePermissionGroupRequest extends FormRequest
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
        $permission = $this->route('permission_group');

        return [
            'name'                  => [
                                            'required',
                                            Rule::unique('permission_groups')->ignore($permission, 'uuid'),
                                        ],
            'permission_group_id'   => ['nullable'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'                 => 'Nama permission group wajib diisi',
            'name.unique'                   => 'Nama permission group sudah ada',
        ];
    }
}
