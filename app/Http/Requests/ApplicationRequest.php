<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ApplicationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'section_id'            => 'nullable|uuid|exists:sections,id',
            'lead_in_text'          => 'nullable|string|max:255',
            'name'                  => 'required|string|max:255',
            'description'           => 'nullable|string',
            'image'                 => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'button_text'           => 'nullable|string|max:255',
            'button_link'           => 'nullable|string|max:255',
            'text_color'            => 'nullable|string|max:50',
            'is_active'             => 'boolean',
            'color_gradient_start'  => 'nullable|string',
            'color_gradient_end'    => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'               => 'Nama aplikasi wajib diisi',
            'name.max'                    => 'Nama aplikasi tidak boleh lebih dari 255 karakter',
            'section_id.uuid'             => 'Format section tidak valid',
            'section_id.exists'           => 'Section tidak ditemukan',
            'image.image'                 => 'File harus berupa gambar',
            'image.mimes'                 => 'Format gambar harus jpg, jpeg, png, atau webp',
            'image.max'                   => 'Ukuran gambar maksimal 2MB',
            'color_gradient_start.string' => 'Warna gradient awal harus berupa teks.',
            'color_gradient_end.string'   => 'Warna gradient akhir harus berupa teks.',
        ];
    }
}
