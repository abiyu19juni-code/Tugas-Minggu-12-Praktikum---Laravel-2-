<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TaskRequest extends FormRequest
{
    public function rules(): array
    {
        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:4000'],
        ];

        if ($this->isMethod('PUT')) {
            $rules['status'] = ['bail', 'required', 'string', Rule::in(['pending', 'completed'])];
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama tugas wajib diisi.',
            'name.string' => 'Nama tugas harus berupa teks.',
            'name.max' => 'Nama tugas maksimal 255 karakter.',
            'description.required' => 'Deskripsi wajib diisi.',
            'description.string' => 'Deskripsi harus berupa teks.',
            'description.max' => 'Deskripsi maksimal 4.000 karakter.',
            'status.required' => 'Pilih status tugas.',
            'status.string' => 'Status harus pending atau completed.',
            'status.in' => 'Status harus pending atau completed.',
        ];
    }
}
