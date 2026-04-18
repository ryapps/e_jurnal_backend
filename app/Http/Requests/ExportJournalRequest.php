<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ExportJournalRequest extends FormRequest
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
            'start_date' => 'date_format:Y-m-d',
            'end_date' => 'date_format:Y-m-d|after_or_equal:start_date',
            'classroom_id' => 'required|uuid|exists:classrooms,id',
            'filename' => 'nullable|string|max:100',
        ];
    }

    public function messages(): array
    {
        return [
            'start_date.required' => 'Tanggal mulai wajib diisi.',
            'start_date.date_format' => 'Format tanggal mulai tidak valid. Gunakan format YYYY-MM-DD.',
            'end_date.required' => 'Tanggal akhir wajib diisi.',
            'end_date.date_format' => 'Format tanggal akhir tidak valid. Gunakan format YYYY-MM-DD.',
            'end_date.after_or_equal' => 'Tanggal akhir harus sama dengan atau setelah tanggal mulai.',
            'classroom_id.required' => 'ID kelas wajib diisi.',
            'classroom_id.uuid' => 'ID kelas harus berupa UUID yang valid.',
            'classroom_id.exists' => 'Kelas dengan ID tersebut tidak ditemukan.',
            'filename.string' => 'Nama file harus berupa string.',
            'filename.max' => 'Nama file tidak boleh lebih dari 100 karakter.',
        ];
    }
}
