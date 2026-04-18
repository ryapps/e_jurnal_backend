<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PromotionRequest extends FormRequest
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
            'section_id' => 'nullable|uuid|exists:sections,id',
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'button_label' => 'nullable|string|max:100',
            'button_link' => 'nullable|url|max:255',
            'active_users' => 'nullable|string|max:255',
            'app_users' => 'nullable|string|max:255',
            'app_rating' => 'nullable|string|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'section_id.uuid' => 'ID section tidak valid.',
            'section_id.exists' => 'Section yang dipilih tidak ditemukan.',
            'title.required' => 'Judul wajib diisi.',
            'title.string' => 'Judul harus berupa teks.',
            'title.max' => 'Judul maksimal 255 karakter.',
            'subtitle.string' => 'Subjudul harus berupa teks.',
            'subtitle.max' => 'Subjudul maksimal 255 karakter.',
            'button_label.string' => 'Label tombol harus berupa teks.',
            'button_label.max' => 'Label tombol maksimal 100 karakter.',
            'button_link.url' => 'Link tombol harus berupa URL yang valid.',
            'button_link.max' => 'Link tombol maksimal 255 karakter.',
            'active_users.string' => 'Jumlah pengguna aktif maksimal 255 karakter.',
            'app_users.string' => 'Jumlah pengguna aplikasi maksimal 255 karakter.',
            'app_rating.string' => 'Rating aplikasi maksimal 255 karakter.',
        ];
    }
}
