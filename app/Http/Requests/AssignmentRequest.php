<?php

namespace App\Http\Requests;

use App\Rules\LessonExistsInEitherTable;
use Illuminate\Foundation\Http\FormRequest;

class AssignmentRequest extends FormRequest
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
            'lesson_id' => ['required' , new LessonExistsInEitherTable],
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'due_date' => 'required|date',
            'type' => 'required|in:private,student',
        ];

        if ($this->isMethod('put') || $this->isMethod('patch')) {
            $rules = [
                'lesson_id' => ['sometimes', new LessonExistsInEitherTable],
                'name' => ['sometimes', 'string', 'max:255'],
                'description' => ['sometimes', 'string'],
                'due_date' => ['sometimes', 'date'],
                'type' => ['sometimes', 'in:private,student'],
            ];
        }
        return $rules;
    }

    public function messages(): array
    {
        return [
            'lesson_id.required' => 'Lesson id wajib diisi.',
            'name.required' => 'Nama wajib diisi.',
            'name.string' => 'Nama harus berupa teks.',
            'name.max' => 'Nama maksimal 255 karakter.',
            'description.required' => 'Deskripsi wajib diisi.',
            'description.string' => 'Deskripsi harus berupa teks.',
            'due_date.required' => 'Tanggal jatuh tempo wajib diisi.',
            'due_date.date' => 'Tanggal jatuh tempo harus berupa tanggal.',
            'type.required' => 'Tipe wajib diisi.',
            'type.in' => 'Tipe harus berupa "private" atau "student".',
        ];
    }
}
