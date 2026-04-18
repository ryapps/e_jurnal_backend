<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PremiumPackageRequest extends FormRequest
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
            'name'           => 'required|string|max:255',
            'price'          => 'required|numeric',
            'duration_value' => 'required|integer|min:1',
            'description'    => 'nullable|string',
            'benefits'       => 'nullable|string',
            'package_type'   => 'required|in:private,student,school',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'           => 'Nama paket wajib diisi.',
            'price.required'          => 'Harga wajib diisi.',
            'price.numeric'           => 'Harga harus berupa angka.',
            'duration_value.required' => 'Durasi paket wajib diisi.',
            'duration_value.integer'  => 'Durasi harus berupa angka.',
            'package_type.required'   => 'Tipe paket wajib diisi.',
            'package_type.in'         => 'Tipe paket harus salah satu dari: private, student, school',
        ];
    }
}
