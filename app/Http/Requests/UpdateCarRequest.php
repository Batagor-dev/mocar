<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCarRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'name'        => 'required|string|max:50',
            'phone'       => ['required','string','max:15','regex:/^62[0-9]+$/'],
            'merek_id'    => 'required|exists:mereks,id',
            'type_id'     => 'required|exists:types,id',
            'tahun'       => 'required|date_format:Y',
            'price'       => 'required|numeric|min:0',
            'description' => 'required|string', // isi dari quill editor
            'images'      => ['nullable', 'array', 'min:1', 'max:7'], // dropzone upload multiple
            'images.*'    => 'string',
            'keywords'    => 'required|string',
            'excerpt'     => 'required|string|max:160',
        ];
    }

    protected function prepareForValidation()
    {
        // Bersihkan titik ribuan dari input sebelum divalidasi
        if ($this->has('price')) {
            $this->merge([
                'price' => str_replace(['.', ','], ['', '.'], $this->price),
            ]);
        }
    }
}
