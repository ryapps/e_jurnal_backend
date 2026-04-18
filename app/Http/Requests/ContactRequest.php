<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ContactRequest extends FormRequest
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
            'name'          => 'required|string|max:255',
            'email'         => 'required|email|max:255',
            'message'       => 'required|string',
            'status'        => 'nullable|boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'    => 'Nama harus diisi.',
            'name.string'      => 'Nama harus berupa teks.',
            'name.max'         => 'Nama maksimal 255 karakter.',
            'email.required'   => 'Email harus diisi.',
            'email.email'      => 'Format email tidak valid.',
            'email.max'        => 'Email maksimal 255 karakter.',
            'message.required' => 'Pesan harus diisi.',
            'message.string'   => 'Pesan harus berupa teks.',
            'status.boolean'   => 'Status harus bernilai true atau false.',
        ];
    }
}
