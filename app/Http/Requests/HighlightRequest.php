<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class HighlightRequest extends FormRequest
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
            'section_id'        => 'required|uuid|exists:sections,id',
            'is_main'           => 'boolean',
            'title'             => 'nullable|string|max:255',
            'description'       => 'nullable|string',
            'icon'              => 'nullable|image|mimes:jpeg,png,jpg,svg|max:2048',
            'point_title'       => 'nullable|string|max:255',
            'point_description' => 'nullable|string',
            'is_active'         => 'boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'section_id.required' => 'Bagian section wajib diisi.',
            'section_id.uuid' => 'ID section tidak valid.',
            'section_id.exists' => 'Section yang dipilih tidak ditemukan.',
            'is_main.boolean' => 'Tipe data header utama harus berupa true atau false.',
            'title.string' => 'Judul harus berupa teks.',
            'title.max' => 'Judul maksimal 255 karakter.',
            'description.string' => 'Deskripsi harus berupa teks.',
            'icon.image' => 'Ikon harus berupa file gambar.',
            'icon.mimes' => 'Ikon harus berformat jpeg, png, jpg, atau svg.',
            'icon.max' => 'Ukuran ikon maksimal 2MB.',
            'point_title.string' => 'Judul poin harus berupa teks.',
            'point_title.max' => 'Judul poin maksimal 255 karakter.',
            'point_description.string' => 'Deskripsi poin harus berupa teks.',
            'is_active.boolean' => 'Status aktif harus berupa true atau false.',
        ];
    }
}
