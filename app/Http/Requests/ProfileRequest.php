<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'name'         => 'required|string|max:255',
            'email'        => 'sometimes|email',
            'phone_number' => 'sometimes|string|max:20',
            'address'      => 'sometimes|string|max:255',
            'photo'        => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'gender'       => 'required|in:male,female',
            'birthdate'    => 'required|date',
            'identity_number' => 'required|numeric',
        ];

        if ($this->isMethod('put') || $this->isMethod('patch')) {
            $rules['name']         = 'sometimes|string|max:255';
            $rules['email']        = 'sometimes|email';
            $rules['phone_number'] = 'sometimes|string|max:20';
            $rules['address']      = 'sometimes|string|max:255';
            $rules['photo']        = 'nullable|image|mimes:jpg,jpeg,png|max:2048';
            $rules['gender']       = 'sometimes|in:male,female';
            $rules['birthdate']    = 'sometimes|date';
            $rules['identity_number'] = 'sometimes|numeric';
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'email.email'    => 'Format email tidak valid.',
            'phone.string'   => 'Nomor telepon harus berupa teks.',
            'address.string' => 'Alamat harus berupa teks.',
            'gender.in'      => 'Gender hanya boleh male atau female.',
            'photo.image'    => 'Photo harus berupa file gambar.',
            'photo.mimes'    => 'Photo harus JPG, JPEG, atau PNG.',
            'photo.max'      => 'Ukuran photo maksimal 2MB.',
            'identity_number.numeric' => 'Nomor identitas harus berupa angka.',
            'birthdate.date' => 'Tanggal lahir harus berupa tanggal.',
        ];
    }
}
