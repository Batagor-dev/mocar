<?php

namespace Admin\MenuGroup\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMenuGroupRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'name'                  => [
                                            'required',
                                            Rule::unique('menu_groups'),
                                        ],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'                 => 'Nama menu group wajib diisi',
            'name.unique'                   => 'Nama menu group sudah ada',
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
