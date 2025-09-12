<?php

namespace Modules\Blog\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateArticleRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'categories'   => ['required', 'array', 'min:1'],
            'categories.*' => ['string', 'exists:article_categories,uuid'],

            'title'        => ['required', 'string', 'max:255'],

            'published_at' => ['required', 'date'],

            'summary'      => ['required', 'string', 'max:500'],

            'tags'         => ['required', 'array', 'min:1'],
            'tags.*'       => ['string', 'exists:article_tags,uuid'],

            '_thumbnail'   => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],

            'content'      => ['required', 'string'],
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

    public function messages(): array
    {
        return [
            'categories.required' => 'Kategori artikel wajib dipilih.',
            'title.required'      => 'Judul artikel wajib diisi.',
            'published_at.required' => 'Tanggal publish wajib diisi.',
            'summary.required'    => 'Ringkasan wajib diisi.',
            'tags.required'       => 'Tag artikel wajib dipilih.',
            'content.required'    => 'Deskripsi artikel wajib diisi.',
        ];
    }
}
