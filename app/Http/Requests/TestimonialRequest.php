<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TestimonialRequest extends FormRequest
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
            // 'section_id'   => 'nullable|uuid|exists:sections,id',
            'name'         => 'required|string|max:255',
            'lead_in_text'  => 'nullable|string|max:500',
            'comment'      => 'required|string',
            'application'  => 'nullable|string|max:255',
            'photo'        => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'rating'       => 'nullable|integer|min:1|max:5',
        ];
    }

    public function messages(): array
    {
        return [
            'section_id.uuid'       => 'ID section tidak valid.',
            'section_id.exists'     => 'Section yang dipilih tidak ditemukan.',
            'name.required'         => 'Nama tidak boleh kosong.',
            'name.string'           => 'Nama harus berupa teks.',
            'name.max'              => 'Nama maksimal 255 karakter.',
            'comment.required'      => 'Komentar wajib diisi.',
            'comment.string'        => 'Komentar harus berupa teks.',
            'application.string'    => 'Nama aplikasi harus berupa teks.',
            'application.max'       => 'Nama aplikasi maksimal 255 karakter.',
            'photo.image'           => 'Foto harus berupa gambar.',
            'photo.mimes'           => 'Foto harus berformat JPG, JPEG, atau PNG.',
            'photo.max'             => 'Ukuran foto maksimal 2MB.',
            'rating.integer'        => 'Rating harus berupa angka.',
            'rating.min'            => 'Rating minimal adalah 1.',
            'rating.max'            => 'Rating maksimal adalah 5.',
        ];
    }
}
