<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class HistoryRequest extends FormRequest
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
     */
    public function rules(): array
    {
        return [
            'section_id'                     => 'nullable|uuid|exists:sections,id',
            'history_title'                  => 'nullable|string|max:255',
            'history_description'            => 'nullable|string',
            'presentation_description'       => 'nullable|string',
            'presentation_value'             => 'nullable|integer',
            'commitment_short_description'   => 'nullable|string',
            'commitment_long_description'    => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'section_id.exists'                   => 'Section tidak valid.',
            'history_title.max'                   => 'Judul maksimal 255 karakter.',
            'presentation_value.integer'          => 'Nilai presentasi harus berupa angka.',
        ];
    }
}
