<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TeamRequest extends FormRequest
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
            'section_id'       => 'nullable|uuid|exists:sections,id',
            'title'            => 'nullable|string|max:255',
            'description'      => 'nullable|string',
            'items'            => 'nullable|array',
            'items.*.photo'    => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'items.*.position' => 'nullable|string|max:255',
        ];

        if ($this->isMethod('put') || $this->isMethod('patch')) {
            $rules = [
                'position' => ['sometimes', 'string'],
            ];
        }
        return $rules;
    }

public function messages(): array
{
    return [
        'section_id.exists'  => 'Section tidak valid.',
        'title.string'       => 'Title harus berupa teks.',
        'description.string' => 'Description harus berupa teks.',
        'photo.image'        => 'Photo harus berupa file gambar.',
        'photo.mimes'        => 'Format photo harus JPG, JPEG, atau PNG.',
        'photo.max'          => 'Ukuran photo maksimal 2MB.',
        'position.string'    => 'Position harus berupa teks.',
    ];
}
};
