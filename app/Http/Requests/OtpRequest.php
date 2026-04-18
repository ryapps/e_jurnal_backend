<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class OtpRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'phone_number' => 'required|string|exists:users,phone_number',
        ];
    }

    public function messages(): array
    {
        return [
            'phone_number.required' => 'Nomor telepon wajib diisi.',
            'phone_number.exists'   => 'Nomor telepon tidak ditemukan.',
            'phone_number.min'      => 'Nomor telepon tidak boleh kurang dari 10 digit.',
            'phone_number.max'      => 'Nomor telepon tidak boleh lebih dari 15 digit.',
        ];
    }
}
