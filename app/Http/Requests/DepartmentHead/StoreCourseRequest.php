<?php

namespace App\Http\Requests\DepartmentHead;

use Illuminate\Foundation\Http\FormRequest;

class StoreCourseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user()->hasRole('department_head');
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['is_active' => $this->boolean('is_active')]);
    }

    public function rules(): array
    {
        return [
            'code'          => ['required', 'string', 'max:20'],
            'name.ar'       => ['required', 'string', 'max:255'],
            'name.en'       => ['required', 'string', 'max:255'],
            'credits'       => ['required', 'integer', 'min:1', 'max:20'],
            'course_type'   => ['required', 'in:required,elective,transitional'],
            'description.ar'=> ['nullable', 'string', 'max:1000'],
            'description.en'=> ['nullable', 'string', 'max:1000'],
            'is_active'     => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'code.required'        => 'Course code is required.',
            'code.max'             => 'Course code may not exceed 20 characters.',
            'name.ar.required'     => 'Arabic course name is required.',
            'name.en.required'     => 'English course name is required.',
            'credits.required'     => 'Number of credits is required.',
            'credits.integer'      => 'Credits must be an integer.',
            'credits.min'          => 'Credits must be at least 1.',
            'course_type.required' => 'Course type is required.',
            'course_type.in'       => 'Invalid course type.',
        ];
    }
}
