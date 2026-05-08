<?php

namespace App\Http\Requests\DepartmentHead;

use Illuminate\Foundation\Http\FormRequest;

class ReviewCourseContentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user()->hasRole('department_head');
    }

    public function rules(): array
    {
        $action = $this->input('action');

        return [
            'action'            => ['required', 'in:approve,reject,request_revision'],
            'rejection_comment' => [
                'required_if:action,reject',
                'required_if:action,request_revision',
                'nullable', 'string', 'min:10', 'max:2000',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'action.required'                    => 'Action is required.',
            'action.in'                          => 'The selected action is invalid.',
            'rejection_comment.required_if'      => 'Rejection reason or revision notes are required.',
            'rejection_comment.min'              => 'The comment must be at least 10 characters.',
        ];
    }
}
