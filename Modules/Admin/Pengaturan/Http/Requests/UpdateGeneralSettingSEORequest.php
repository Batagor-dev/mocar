<?php

namespace Admin\Pengaturan\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateGeneralSettingSEORequest extends FormRequest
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
        return [
            'seo_title'        => 'required|string|max:255',
            'seo_description'  => 'nullable|string|max:500',
            'seo_keywords'     => 'nullable|string|max:255',
            'og_site_name'     => 'nullable|string|max:255',
            'og_type'          => 'nullable|string|max:50',
            'og_image'         => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'twitter_card'     => 'nullable|string|max:50',
            'twitter_site'     => 'nullable|string|max:255',
            'jsonld_type'      => 'nullable|string|max:50',
            'jsonld_logo'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'seo_title.required'       => 'SEO Title wajib diisi.',
            'seo_title.max'            => 'SEO Title maksimal 255 karakter.',
            'seo_description.max'      => 'SEO Description maksimal 500 karakter.',
            'seo_keywords.max'         => 'SEO Keywords maksimal 255 karakter.',
            'og_site_name.max'         => 'OG Site Name maksimal 255 karakter.',
            'og_type.max'              => 'OG Type maksimal 50 karakter.',
            'og_image.image'           => 'OG Image harus berupa gambar.',
            'og_image.mimes'           => 'OG Image format harus jpg, jpeg, png, atau webp.',
            'og_image.max'             => 'OG Image maksimal 2MB.',
            'twitter_card.max'         => 'Twitter Card maksimal 50 karakter.',
            'twitter_site.max'         => 'Twitter Site maksimal 255 karakter.',
            'jsonld_type.max'          => 'JSON-LD Type maksimal 50 karakter.',
            'jsonld_logo.image'        => 'JSON-LD Logo harus berupa gambar.',
            'jsonld_logo.mimes'        => 'JSON-LD Logo format harus jpg, jpeg, png, atau webp.',
            'jsonld_logo.max'          => 'JSON-LD Logo maksimal 2MB.',
        ];
    }
}
