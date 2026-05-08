<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class RejectProgramRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'rejection_reason' => ['required', 'string', 'min:10', 'max:2000'],
            'admin_comments'   => ['nullable', 'string', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [
            'rejection_reason.required' => 'Rejection reason is required.',
            'rejection_reason.min'      => 'Rejection reason must be at least 10 characters.',
            'rejection_reason.max'      => 'Rejection reason may not exceed 2000 characters.',
            'admin_comments.max'        => 'Admin comments may not exceed 2000 characters.',
        ];
    }
}
