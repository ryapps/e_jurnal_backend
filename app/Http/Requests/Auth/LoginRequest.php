<?php

namespace App\Http\Requests\Auth;

use App\Http\Resources\ErrorResource;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class LoginRequest extends FormRequest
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
            'password' => 'required|string',
            'phone_number' => 'required|string|exists:users,phone_number',
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'phone_number.required' => 'Nomor telepon harus diisi.',
            'phone_number.exists'   => 'Nomor telepon tidak ditemukan.',
            'phone_number.min'      => 'Nomor telepon tidak boleh kurang dari 10 digit.',
            'phone_number.max'      => 'Nomor telepon tidak boleh lebih dari 15 digit.',
            'password.required' => 'Password harus diisi',
            'password.string' => 'Password harus berupa string',
        ];
    }

    public function failedValidation(Validator $validator)
    {
        if($this->type == "web"){
            return redirect()->back()->withError($validator)->withInput();
        }else {
            throw new HttpResponseException(response()->json([
                'success' => false,
                'message' => 'Invalid request, please check again',
                'data'    => $validator->errors()
            ], 422));
        }
    }
}
