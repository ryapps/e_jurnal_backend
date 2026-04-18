<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LinkRequest extends FormRequest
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
            'link' => ['required' , 'url'],
        ];

        if ($this->isMethod('put') || $this->isMethod('patch')) {
            $rules = [
                'link' => ['sometimes', 'url'],
            ];
        }
        return $rules;
    }

    public function messages(): array
    {
        return [
            'link.required' => 'Link wajib diisi.',
            'link.url' => 'Link harus berupa URL yang valid.',
        ];
    }
}
