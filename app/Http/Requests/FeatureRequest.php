<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class FeatureRequest extends FormRequest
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
            'application_id'        => 'required|uuid|exists:applications,id',
            'name'                  => 'required|string|max:255',
            'description'           => 'required|string|max:1000',
            'feature_image'         => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'icon_image'            => 'nullable|image|mimes:jpg,jpeg,png,svg,webp|max:2048',
            'color_gradient_start'  => 'nullable|string|max:50',
            'color_gradient_end'    => 'nullable|string|max:50',
        ];
    }

    public function messages(): array
    {
        return [
            'application_id.required'       => 'Aplikasi harus dipilih.',
            'application_id.uuid'           => 'ID aplikasi tidak valid.',
            'application_id.exists'         => 'Aplikasi yang dipilih tidak ditemukan.',
            'name.required'                 => 'Nama fitur tidak boleh kosong.',
            'name.string'                   => 'Nama fitur harus berupa teks.',
            'name.max'                      => 'Nama fitur maksimal 255 karakter.',
            'description.required'          => 'Deskripsi tidak boleh kosong.',
            'description.string'            => 'Deskripsi harus berupa teks.',
            'description.max'               => 'Deskripsi maksimal 1000 karakter.',
            'feature_image.image'           => 'Gambar fitur harus berupa file gambar.',
            'feature_image.mimes'           => 'Gambar fitur harus berformat JPG, JPEG, PNG, atau WEBP.',
            'feature_image.max'             => 'Ukuran gambar fitur maksimal 4MB.',
            'icon_image.image'              => 'Ikon harus berupa file gambar.',
            'icon_image.mimes'              => 'Ikon harus berformat JPG, JPEG, PNG, SVG, atau WEBP.',
            'icon_image.max'                => 'Ukuran ikon maksimal 2MB.',
            'color_gradient_start.string'   => 'Warna awal harus berupa teks.',
            'color_gradient_start.max'      => 'Warna awal maksimal 50 karakter.',
            'color_gradient_end.string'     => 'Warna akhir harus berupa teks.',
            'color_gradient_end.max'        => 'Warna akhir maksimal 50 karakter.',
        ];
    }
}
