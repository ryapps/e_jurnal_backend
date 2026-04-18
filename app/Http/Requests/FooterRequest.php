<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class FooterRequest extends FormRequest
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
            'section_id'  => 'nullable|uuid|exists:sections,id',
            'logo'        => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'description' => 'nullable|string|max:500',
            'address'     => 'nullable|string|max:255',
            'email'       => 'nullable|email|max:255',
            'phone'       => 'nullable|string|max:20',
            'youtube'     => 'nullable|url|max:255',
            'facebook'    => 'nullable|url|max:255',
            'twitter'     => 'nullable|url|max:255',
            'instagram'   => 'nullable|url|max:255',
            'linkedln'    => 'nullable|url|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'section_id.uuid'     => 'ID section tidak valid.',
            'section_id.exists'   => 'Section yang dipilih tidak ditemukan.',
            'logo.image'          => 'Logo harus berupa gambar.',
            'logo.mimes'          => 'Logo harus berformat JPG, JPEG, atau PNG.',
            'logo.max'            => 'Ukuran logo maksimal 2MB.',
            'description.string'  => 'Deskripsi harus berupa teks.',
            'description.max'     => 'Deskripsi maksimal 500 karakter.',
            'address.string'      => 'Alamat harus berupa teks.',
            'address.max'         => 'Alamat maksimal 255 karakter.',
            'email.email'         => 'Format email tidak valid.',
            'email.max'           => 'Email maksimal 255 karakter.',
            'phone.string'        => 'Nomor telepon harus berupa teks.',
            'phone.max'           => 'Nomor telepon maksimal 20 karakter.',
            'youtube.url'         => 'Link YouTube harus berupa URL yang valid.',
            'facebook.url'        => 'Link Facebook harus berupa URL yang valid.',
            'twitter.url'         => 'Link Twitter harus berupa URL yang valid.',
            'instagram.url'       => 'Link Instagram harus berupa URL yang valid.',
            'linkedln.url'        => 'Link LinkedIn harus berupa URL yang valid.',
        ];
    }
}
