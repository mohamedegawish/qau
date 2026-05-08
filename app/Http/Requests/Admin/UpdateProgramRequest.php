<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProgramRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'department_id'   => ['required', 'exists:departments,id'],
            'name'            => ['required', 'array'],
            'name.ar'         => ['required', 'string', 'max:255'],
            'name.en'         => ['required', 'string', 'max:255'],
            'program_type'    => ['required', 'in:single,double,joint'],
            'degree'          => ['required', 'string', 'max:255'],
            'approval_date'   => ['nullable', 'date'],
            'total_credits'   => ['required', 'integer', 'min:0', 'max:500'],
            'description'     => ['nullable', 'array'],
            'description.ar'  => ['nullable', 'string', 'max:2000'],
            'description.en'  => ['nullable', 'string', 'max:2000'],
            'is_active'       => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'department_id.required'  => 'Please select the department for this program.',
            'department_id.exists'    => 'The selected department does not exist.',
            'name.ar.required'        => 'Arabic program name is required.',
            'name.en.required'        => 'English program name is required.',
            'program_type.required'   => 'Please specify the program type.',
            'program_type.in'         => 'Program type must be: single, double, or joint.',
            'degree.required'         => 'Degree is required.',
            'total_credits.required'  => 'Total credits are required.',
            'total_credits.min'       => 'Total credits must be at least 0.',
            'total_credits.max'       => 'Total credits may not exceed 500.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_active' => $this->boolean('is_active'),
        ]);
    }
}
