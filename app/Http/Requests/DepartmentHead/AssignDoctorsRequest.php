<?php

namespace App\Http\Requests\DepartmentHead;

use Illuminate\Foundation\Http\FormRequest;

class AssignDoctorsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user()->hasRole('department_head');
    }

    public function rules(): array
    {
        return [
            'doctor_ids'   => ['required', 'array', 'min:1'],
            'doctor_ids.*' => ['exists:users,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'doctor_ids.required' => 'At least one doctor must be selected.',
            'doctor_ids.array'    => 'Invalid doctor format.',
            'doctor_ids.*.exists' => 'One of the selected doctors does not exist.',
        ];
    }
}
