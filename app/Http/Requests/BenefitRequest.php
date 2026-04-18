<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BenefitRequest extends FormRequest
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
            'section_id'  => 'nullable|uuid|exists:sections,id',
            'title'       => 'nullable|string|unique:benefits,title,' . $this->id,
            'description' => 'nullable|string',
            'benefit'     => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'section_id.uuid'     => 'Section ID harus berupa UUID yang valid.',
            'section_id.exists'   => 'Section ID tidak ditemukan di tabel sections.',
            'title.unique'        => 'Judul benefit sudah digunakan.',
            'title.string'        => 'Judul benefit harus berupa teks.',
            'description.string'  => 'Deskripsi benefit harus berupa teks.',
            'benefit.string'      => 'Benefit harus berupa teks.',
        ];
    }
}
