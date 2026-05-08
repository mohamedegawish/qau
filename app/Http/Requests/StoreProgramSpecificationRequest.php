<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProgramSpecificationRequest extends FormRequest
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
            // A- Basic Information
            'academic_program_id' => ['required', 'exists:academic_programs,id'],
            'program_title' => ['required', 'array'],
            'program_title.ar' => ['required', 'string'],
            'program_type' => ['required', 'array'],
            'program_type.ar' => ['required', 'string'],
            'coordinator_name' => ['nullable', 'array'],
            'approval_date' => ['nullable', 'date'],
            
            // B- Specialized Information
            'general_objectives' => ['nullable', 'array'], // 1. Program General Objectives
            'general_objectives.ar' => ['nullable', 'array'], // Expecting array of text items
            
            // 2. Program Intended Learning Outcomes (ILOs)
            'learning_outcomes' => ['nullable', 'array'],
            'learning_outcomes.*.type' => ['required', 'in:knowledge_understanding,intellectual_skills,professional_skills,general_skills'],
            'learning_outcomes.*.code' => ['nullable', 'string'], // e.g., A1, B2
            'learning_outcomes.*.description' => ['required', 'array'],
            'learning_outcomes.*.description.ar' => ['required', 'string'],

            // 3. Academic Standards and Reference Points
            'academic_standards' => ['nullable', 'array'],
            'academic_standards.ar' => ['nullable', 'string'],
            'reference_points' => ['nullable', 'array'],
            'reference_points.ar' => ['nullable', 'string'],
            
            // 4. Program Structure
            'program_structure' => ['nullable', 'array'],
            'program_structure.ar' => ['nullable', 'array'], // e.g., ['duration' => '4 years', 'mandatory_percentage' => '70%', ...]
            'courses_distribution' => ['nullable', 'array'],
            'courses_distribution.ar' => ['nullable', 'array'], // e.g., ['basic_sciences' => '10%', 'specialized' => '60%', ...]
            
            // 8 & 9. Admission Requirements and Completion Rules
            'admission_requirements' => ['nullable', 'array'],
            'admission_requirements.ar' => ['nullable', 'string'],
            'completion_rules' => ['nullable', 'array'],
            'completion_rules.ar' => ['nullable', 'string'],

            // 10. Student Assessment Methods and Rules
            'student_assessment_methods' => ['nullable', 'array'],
            'student_assessment_methods.ar' => ['nullable', 'array'], // Array of objects e.g. [['method' => 'Exam', 'measures' => 'Knowledge']]

            // 11. Program Evaluation Methods
            'program_evaluation_summary' => ['nullable', 'array'],
            'program_evaluation_summary.ar' => ['nullable', 'array'], // Array of objects e.g. [['evaluator' => 'Students', 'method' => 'Survey']]
        ];
    }
}
