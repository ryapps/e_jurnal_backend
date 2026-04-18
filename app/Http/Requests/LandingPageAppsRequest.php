<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LandingPageAppsRequest extends FormRequest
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
            'lead_in_text'     => 'nullable|string|max:255',
            'application_id'   => 'nullable|array',
            'application_id.*' => 'uuid|exists:applications,id',
        ];
    }

    public function messages(): array
    {
        return [
            'lead_in_text.string'    => 'Lead text harus berupa teks.',
            'lead_in_text.max'       => 'Lead text maksimal 255 karakter.',
            'application_id.array'   => 'Application ID harus berupa array.',
            'application_id.*.uuid'  => 'ID aplikasi tidak valid.',
            'application_id.*.exists'=> 'ID aplikasi tidak ditemukan.',
        ];
    }
}
