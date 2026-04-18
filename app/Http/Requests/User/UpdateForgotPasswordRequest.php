<?php

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;

class UpdateForgotPasswordRequest extends FormRequest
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
            'token' => 'required|exists:password_resets,token',
            'new_password' => 'required|string|min:8',
            'confirm_password' => 'required|string|same:new_password'
        ];
    }

    public function messages()
    {
        return [
            'token.required' => 'Token harus ada',
            'token.exists' => 'Token tidak valid',

            'new_password.required' => 'Field password baru harus diisi',
            'new_password.min' => 'Password baru harus mengandung minimal 8 karakter',

            'confirm_password.required' => 'Field confirm password baru harus diisi',
            'confirm_password.same' => 'Confirm password harus sama dengan password baru'
        ];
    }
}
