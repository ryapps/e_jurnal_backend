<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class NewsRequest extends FormRequest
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
            'category_id'  => 'nullable|uuid|exists:categories,id',
            'title'        => 'required|string|max:255',
            'thumbnail'    => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'hashtags'     => 'nullable|string|max:255',
            'content'      => 'required|string',
            'is_published' => 'required|boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'category_id.uuid'      => 'Format category ID tidak valid.',
            'category_id.exists'    => 'Kategori tidak ditemukan.',
            'title.required'        => 'Judul wajib diisi.',
            'title.max'             => 'Judul maksimal 255 karakter.',
            'thumbnail.image'       => 'File thumbnail harus berupa gambar.',
            'thumbnail.mimes'       => 'Format gambar harus jpg, jpeg, png, atau webp.',
            'thumbnail.max'         => 'Ukuran gambar maksimal 2MB.',
            'hashtags.string'       => 'Hashtags harus berupa teks.',
            'hashtags.max'          => 'Hashtags maksimal 255 karakter.',
            'content.required'      => 'Konten wajib diisi.',
            'is_published.required' => 'Status publikasi wajib diisi.',
            'is_published.boolean'  => 'Status publikasi harus berupa boolean.',
        ];
    }
}
