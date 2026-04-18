<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AboutRequest extends FormRequest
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
            'section_id'              => 'nullable|uuid|exists:sections,id',
            'description_about_us'    => 'required|string',
            'image_about_us'          => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'description_story_us'    => 'required|string',
            'image_story_us'          => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'description_achievement' => 'required|string',
        ];
    }

    /**
     * Pesan kustom untuk validasi.
     */
    public function messages(): array
    {
        return [
            'section_id.exists'               => 'Section tidak valid.',
            'description_about_us.required'   => 'Deskripsi About Us wajib diisi.',
            'description_story_us.required'   => 'Deskripsi Story Us wajib diisi.',
            'description_achievement.required'=> 'Deskripsi Achievement wajib diisi.',
            'image_about_us.image'            => 'Gambar About Us harus berupa file gambar.',
            'image_story_us.image'            => 'Gambar Story Us harus berupa file gambar.',
            'image_about_us.mimes'            => 'Format gambar About Us harus JPG, JPEG, atau PNG.',
            'image_story_us.mimes'            => 'Format gambar Story Us harus JPG, JPEG, atau PNG.',
            'image_about_us.max'              => 'Ukuran gambar About Us maksimal 2MB.',
            'image_story_us.max'              => 'Ukuran gambar Story Us maksimal 2MB.',
        ];
    }
}
