<?php

namespace Modules\Blog\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreArticleTagRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'title' => 'required|max:50|unique:article_tags,title',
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
            'title.required' => 'Tag wajib diisi.',
            'title.unique'   => 'Tag sudah digunakan, silakan pilih judul lain.',
            'title.max'      => 'Tag tidak boleh lebih dari 50 karakter.',
        ];
    }
}
