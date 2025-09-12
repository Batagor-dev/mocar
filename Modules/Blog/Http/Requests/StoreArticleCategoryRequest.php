<?php

namespace Modules\Blog\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreArticleCategoryRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'title' => 'required|unique:article_categories,title|max:50',
            'description' => 'nullable|string',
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

    public function messages()
    {
        return [
            'title.required' => 'Judul kategori wajib diisi.',
            'title.unique'   => 'Judul kategori sudah digunakan, silakan pilih judul lain.',
            'title.max'      => 'Judul kategori tidak boleh lebih dari 50 karakter.',
        ];
    }
}
