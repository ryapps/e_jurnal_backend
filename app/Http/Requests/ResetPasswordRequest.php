<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ResetPasswordRequest extends FormRequest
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
            'token' => 'required|string',
            'new_password' => 'required|string|min:8|confirmed',
        ];
    }

    public function messages(): array
    {
        return [
            'token.required' => 'Token OTP diperlukan.',
            'token.string' => 'Token OTP harus berupa string.',
            'new_password.required' => 'Kata sandi baru diperlukan.',
            'new_password.string' => 'Kata sandi baru harus berupa string.',
            'new_password.min' => 'Kata sandi baru harus terdiri dari minimal 8 karakter.',
            'new_password.confirmed' => 'Konfirmasi kata sandi tidak sesuai.',
        ];
    }
}
