<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ContactSettingRequest extends FormRequest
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
     */
    public function rules(): array
    {
        return [
            'email'              => 'nullable|email|max:255',
            'phone_number'       => 'nullable|string|max:20',
            'office_address'     => 'nullable|string|max:500',
            'google_maps_link'   => 'nullable|url',
        ];
    }

    public function messages(): array
    {
        return [
            'email.email'              => 'Email tidak valid.',
            'email.max'                => 'Email maksimal 255 karakter.',
            'phone_number.max'         => 'Nomor telepon maksimal 20 karakter.',
            'office_address.max'       => 'Alamat maksimal 500 karakter.',
            'google_maps_link.url'     => 'Link peta harus berupa URL yang valid.',
        ];
    }
}
