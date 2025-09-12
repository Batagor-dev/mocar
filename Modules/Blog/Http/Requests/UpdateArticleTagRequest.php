<?php

namespace Modules\Blog\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateArticleTagRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $id = $this->route('article_tag');

        return [
            'title' => [
                'required',
                'max:50',
                Rule::unique('article_tags', 'title')->ignore($id,'slug'),
            ],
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
