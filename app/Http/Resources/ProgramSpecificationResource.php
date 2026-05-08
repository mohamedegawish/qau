<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProgramSpecificationResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'academic_program' => new AcademicProgramResource($this->whenLoaded('academicProgram')),
            
            'basic_information' => [
                'program_title' => $this->getTranslations('program_title'),
                'program_type' => $this->getTranslations('program_type'),
                'coordinator_name' => $this->getTranslations('coordinator_name'),
                'approval_date' => $this->approval_date,
            ],
            
            'specialized_information' => [
                '1_general_objectives' => $this->getTranslations('general_objectives'),
                '2_learning_outcomes' => [
                    'knowledge_understanding' => $this->whenLoaded('learningOutcomes', function() {
                        return $this->learningOutcomes->where('type', 'knowledge_understanding')->values();
                    }),
                    'intellectual_skills' => $this->whenLoaded('learningOutcomes', function() {
                        return $this->learningOutcomes->where('type', 'intellectual_skills')->values();
                    }),
                    'professional_skills' => $this->whenLoaded('learningOutcomes', function() {
                        return $this->learningOutcomes->where('type', 'professional_skills')->values();
                    }),
                    'general_skills' => $this->whenLoaded('learningOutcomes', function() {
                        return $this->learningOutcomes->where('type', 'general_skills')->values();
                    }),
                ],
                '3_academic_standards' => $this->getTranslations('academic_standards'),
                '3_reference_points' => $this->getTranslations('reference_points'),
                '4_program_structure' => $this->getTranslations('program_structure'),
                '4_courses_distribution' => $this->getTranslations('courses_distribution'),
                '5_program_levels' => $this->whenLoaded('programLevels'),
                '6_program_courses' => ProgramCourseResource::collection($this->whenLoaded('programCourses')),
                // 7 is detailed course contents which usually comes nested in courses
                '8_admission_requirements' => $this->getTranslations('admission_requirements'),
                '9_completion_rules' => $this->getTranslations('completion_rules'),
                '10_student_assessment_methods' => $this->getTranslations('student_assessment_methods'),
                '11_program_evaluation_summary' => $this->getTranslations('program_evaluation_summary'),
                '11_detailed_evaluation_methods' => $this->whenLoaded('evaluationMethods'),
            ],

            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
