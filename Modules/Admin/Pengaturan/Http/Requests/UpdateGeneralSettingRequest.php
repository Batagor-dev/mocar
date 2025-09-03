<?php

namespace Admin\Pengaturan\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateGeneralSettingRequest extends FormRequest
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
            'app_name' => 'required|string',
            'app_url' => 'required|url',
            'app_locale' => 'required|string',
            'app_timezone' => 'required|string',
            'mail_from_address' => 'required|email',
        ];
    }
}
