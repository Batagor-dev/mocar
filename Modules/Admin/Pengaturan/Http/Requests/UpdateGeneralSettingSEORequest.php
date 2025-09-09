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
            'general.seo_title'        => 'required|string|max:255',
            'general.seo_description'  => 'nullable|string|max:500',
            'general.seo_keywords'     => 'nullable|string|max:255',
            'general.og_site_name'     => 'nullable|string|max:255',
            'general.og_type'          => 'nullable|string|max:50',
            'general.og_image'         => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'general.twitter_card'     => 'nullable|string|max:50',
            'general.twitter_site'     => 'nullable|string|max:255',
            'general.jsonld_type'      => 'nullable|string|max:50',
            'general.jsonld_logo'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'general.seo_title.required'       => 'SEO Title wajib diisi.',
            'general.seo_title.max'            => 'SEO Title maksimal 255 karakter.',
            'general.seo_description.max'      => 'SEO Description maksimal 500 karakter.',
            'general.seo_keywords.max'         => 'SEO Keywords maksimal 255 karakter.',
            'general.og_site_name.max'         => 'OG Site Name maksimal 255 karakter.',
            'general.og_type.max'              => 'OG Type maksimal 50 karakter.',
            'general.og_image.image'           => 'OG Image harus berupa gambar.',
            'general.og_image.mimes'           => 'OG Image format harus jpg, jpeg, png, atau webp.',
            'general.og_image.max'             => 'OG Image maksimal 2MB.',
            'general.twitter_card.max'         => 'Twitter Card maksimal 50 karakter.',
            'general.twitter_site.max'         => 'Twitter Site maksimal 255 karakter.',
            'general.jsonld_type.max'          => 'JSON-LD Type maksimal 50 karakter.',
            'general.jsonld_logo.image'        => 'JSON-LD Logo harus berupa gambar.',
            'general.jsonld_logo.mimes'        => 'JSON-LD Logo format harus jpg, jpeg, png, atau webp.',
            'general.jsonld_logo.max'          => 'JSON-LD Logo maksimal 2MB.',
        ];
    }
}
