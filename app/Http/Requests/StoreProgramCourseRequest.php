<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProgramCourseRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'program_specification_id' => ['required', 'exists:program_specifications,id'],
            'course_id' => ['required', 'exists:courses,id'],
            'course_type_id' => ['required', 'exists:course_types,id'],
            'program_level_id' => ['nullable', 'exists:program_levels,id'],
            'semester' => ['nullable', 'integer', 'min:1', 'max:12'],
            'hours_theory' => ['required', 'integer', 'min:0'],
            'hours_exercise' => ['required', 'integer', 'min:0'],
            'hours_practical' => ['required', 'integer', 'min:0'],
            'total_credits' => ['required', 'integer', 'min:0'],
        ];
    }
}
