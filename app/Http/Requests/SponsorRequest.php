<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SponsorRequest extends FormRequest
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
      
        $rules = [
            'section_id'  => 'nullable|uuid|exists:sections,id',
            'description' => 'required|string',
            'image'       => 'nullable|array',
            'image.*'     => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ];

        if ($this->isMethod('put') || $this->isMethod('patch')) {
            $rules = [
                'description'     => ['sometimes', 'string'],
            ];
        }
        return $rules;
    }

    public function messages(): array
    {
        return [
            'section_id.exists'    => 'Section tidak valid.',
            'description.required' => 'Deskripsi sponsor wajib diisi.',
            'image.image'          => 'File harus berupa gambar.',
            'image.mimes'          => 'Gambar harus berformat JPG, JPEG, PNG, atau WEBP.',
            'image.max'            => 'Ukuran gambar maksimal 2MB.',
        ];
    }
}
