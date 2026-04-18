<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class YearHistoryRequest extends FormRequest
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
            'histories' => ['required', 'array', 'min:1'],
            'histories.*.year' => ['required', 'integer', 'digits:4'],
            'histories.*.description' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'histories.required' => 'Data riwayat tidak boleh kosong.',
            'histories.array' => 'Data riwayat harus berupa array.',
            'histories.min' => 'Minimal harus ada satu data riwayat.',
            'histories.*.year.required' => 'Tahun wajib diisi.',
            'histories.*.year.integer' => 'Tahun harus berupa angka.',
            'histories.*.year.digits' => 'Tahun harus 4 digit (contoh: 2024).',
            'histories.*.description.string' => 'Deskripsi harus berupa teks.',
            'histories.*.description.max' => 'Deskripsi maksimal 1000 karakter.',
        ];
    }
}
