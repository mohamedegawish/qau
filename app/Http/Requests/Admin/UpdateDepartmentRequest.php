<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDepartmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'faculty_id'  => ['required', 'exists:faculties,id'],
            'head_id'     => ['nullable', 'exists:users,id'],
            'name'        => ['required', 'array'],
            'name.ar'     => ['required', 'string', 'max:255'],
            'name.en'     => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'notes'       => ['nullable', 'string', 'max:1000'],
            'is_active'   => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'faculty_id.required' => 'The faculty is required.',
            'faculty_id.exists'   => 'The selected faculty does not exist.',
            'head_id.exists'      => 'The selected department head does not exist.',
            'name.required'       => 'Department name is required.',
            'name.ar.required'    => 'Arabic department name is required.',
            'name.ar.max'         => 'Arabic department name may not exceed 255 characters.',
            'name.en.required'    => 'English department name is required.',
            'name.en.max'         => 'English department name may not exceed 255 characters.',
            'description.max'     => 'Description may not exceed 1000 characters.',
            'notes.max'           => 'Notes may not exceed 1000 characters.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_active' => $this->boolean('is_active'),
        ]);
    }
}
