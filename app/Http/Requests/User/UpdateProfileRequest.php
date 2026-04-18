<?php

namespace App\Http\Requests\User;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Http\Exceptions\HttpResponseException;

class UpdateProfileRequest extends FormRequest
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
            'name' => 'required|string',
            'email' => ['required', 'email', Rule::unique('users')->ignore(auth()->id())],
            'identity_number' => ['required', 'numeric', Rule::unique('profiles')->ignore(auth()->user()->profile->id)],
            'birthdate' => 'required|date',
            'gender' => 'required|string',
            'address' => 'required|string',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'telp' => 'required|string',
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
            'name.required' => 'Nama wajib diisi',
            'name.string' => 'Nama harus berupa string',
            'email.required' => 'Email wajib diisi',
            'email.email' => 'Email tidak valid',
            'email.unique' => 'Email sudah terdaftar',
            'identity_number.required' => 'Nomor identitas wajib diisi',
            'identity_number.numeric' => 'Nomor identitas harus berupa angka',
            'identity_number.unique' => 'Nomor identitas sudah terdaftar',
            'birthdate.date' => 'Tanggal lahir harus berupa tanggal',
            'birthdate.required' => 'Tanggal lahir wajib diisi',
            'gender.required' => 'Jenis kelamin wajib diisi',
            'gender.string' => 'Jenis kelamin harus berupa string',
            'address.required' => 'Alamat wajib diisi',
            'address.string' => 'Alamat harus berupa string',
            'photo.image' => 'Foto harus berupa gambar',
            'photo.mimes' => 'Foto harus berformat jpeg, png, jpg, gif, atau svg',
            'photo.max' => 'Foto maksimal 2MB',
            'telp.required' => 'Nomor telepon wajib diisi',
            'telp.string' => 'Nomor telepon harus berupa string',
        ];
    }

    protected function prepareForValidation()
    {
        if (!$this->gender) {
            $this->merge(['gender' => 'male']);
        }
        if (!$this->identity_number) {
            $this->merge(['identity_number' => (int) date('YmdHis')]);
        }
    }

    public function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([
            'success' => false,
            'message' => 'Invalid request, please check again',
            'data'    => $validator->errors()
        ], 422));
    }
}
