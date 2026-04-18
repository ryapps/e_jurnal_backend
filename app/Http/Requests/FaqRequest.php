<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class FaqRequest extends FormRequest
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
            'title'           => 'nullable|string|max:255',
            'question'        => 'required|string|max:255',
            'answer'          => 'required|string',
            'cta_title'       => 'nullable|string|max:255',
            'cta_description' => 'nullable|string',
        ];

        if ($this->isMethod('put') || $this->isMethod('patch')) {
            $rules = [
                'title' => ['sometimes', 'string', 'max:255'],
                'question' => ['sometimes', 'string', 'max:255'],
                'answer' => ['sometimes', 'string'],
                'cta_title' => ['sometimes', 'string','max:255'],
                'cta_description' => ['sometimes', 'string','max:255'],
            ];
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'section_id.uuid'        => 'ID section tidak valid.',
            'section_id.exists'      => 'Section yang dipilih tidak ditemukan.',
            'title.string'           => 'Judul harus berupa teks.',
            'title.max'              => 'Judul maksimal 255 karakter.',
            'question.required'      => 'Pertanyaan wajib diisi.',
            'question.string'        => 'Pertanyaan harus berupa teks.',
            'answer.required'        => 'Jawaban wajib diisi.',
            'answer.string'          => 'Jawaban harus berupa teks.',
            'cta_title.string'       => 'Judul CTA harus berupa teks.',
            'cta_title.max'          => 'Judul CTA maksimal 255 karakter.',
            'cta_description.string' => 'Deskripsi CTA harus berupa teks.',
        ];
    }
}
