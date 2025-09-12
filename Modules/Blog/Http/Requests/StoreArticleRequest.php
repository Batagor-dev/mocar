<?php

namespace Modules\Blog\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreArticleRequest extends FormRequest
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

            'title'        => ['required', 'string', 'max:50'],

            'published_at' => ['required', 'date'],

            'summary'      => ['required', 'string', 'max:160'],

            'tags'         => ['required', 'array', 'min:1'],
            'tags.*'       => ['string', 'exists:article_tags,uuid'],

            '_thumbnail'   => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],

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
            '_thumbnail.required' => 'Thumbnail wajib diunggah.',
            'content.required'    => 'Deskripsi artikel wajib diisi.',
        ];
    }
}
