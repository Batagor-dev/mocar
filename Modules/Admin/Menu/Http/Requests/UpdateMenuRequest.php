<?php

namespace Admin\Menu\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateMenuRequest extends FormRequest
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
        $menu = $this->route('menu');

        return [
            'nama'  => [
                        'required',
                        'max:50',
                        'string',
                        'regex:/^[A-Za-z\s]+$/'
            ],
            'route' => [
                        'required',
                        'max:25',
                        'string',
                        'regex:/^[a-zA-Z.-]+$/',
                        Rule::unique('menus')->ignore($menu,'uuid'),
            ],
            'icon'  => [
                        'nullable',
                        'string',
                        'regex:/^[A-Za-z\s]+$/'
            ],
            'permission_group_id'   => [
                        'required',
            ],
            'menu_id'   => [
                        'nullable',
            ],
            'menu_group_id' => [
                        'required',
            ],
            'status'    => [
                        'required',
            ],
            'sort'      => [
                        'required',
                        'numeric'
            ]
        ];
    }

    public function messages()
    {
        return [
            'nama.required' => 'Nama menu wajib diisi.',
            'nama.max'      => 'Nama menu maksimal 50 karakter.',
            'nama.string'   => 'Nama menu harus berupa teks.',
            'nama.regex'    => 'Nama menu hanya boleh mengandung huruf dan spasi.',

            'route.required' => 'Route wajib diisi.',
            'route.max'      => 'Route maksimal 25 karakter.',
            'route.string'   => 'Route harus berupa teks.',
            'route.regex'    => 'Route hanya boleh mengandung huruf dan titik.',
            'route.unique'   => 'Route sudah digunakan, silakan gunakan route lain.',

            'icon.string'  => 'Icon harus berupa teks.',
            'icon.regex'   => 'Icon hanya boleh mengandung huruf dan spasi.',

            'permission_group_id.required' => 'Permission group wajib dipilih.',
            'menu_id.required'             => 'Menu induk wajib dipilih.',
            'menu_group_id.required'       => 'Menu group wajib dipilih.',
            'status.required'              => 'Status wajib dipilih.',

            'sort.required' => 'Urutan Menu wajib diisi',
            'sort.numeric'  => 'Urutan Menu harus angka'
        ];
    }
}
