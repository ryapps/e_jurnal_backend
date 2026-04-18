<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MarkRequest extends FormRequest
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

        $rules = [
            'mark' => ['required', 'integer', 'min:0', 'max:100'],
        ];

        if ($this->isMethod('put') || $this->isMethod('patch')) {
            $rules = [
                'mark' => ['sometimes', 'integer', 'min:0', 'max:100'],
            ];
        }
        return $rules;
    }

    public function messages(): array
    {
        return [
            'mark.required' => 'Nilai wajib diisi.',
            'mark.integer' => 'Nilai harus berupa angka.',
            'mark.min' => 'Nilai minimal adalah 0.',
            'mark.max' => 'Nilai maksimal adalah 100.',
        ];
    }
}
