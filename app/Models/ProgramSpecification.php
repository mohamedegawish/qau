<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Translatable\HasTranslations;
use Illuminate\Database\Eloquent\Model;

class ProgramSpecification extends Model
{
    use SoftDeletes, HasTranslations;

    const STATUS_DRAFT        = 'draft';
    const STATUS_UNDER_REVIEW = 'under_review';
    const STATUS_APPROVED     = 'approved';
    const STATUS_REJECTED     = 'rejected';

    // Only truly bilingual fields use Spatie translations
    public $translatable = [
        'program_title',
        'program_type',
        'coordinator_name',
    ];

    protected $fillable = [
        'academic_program_id',
        'status',
        'rejection_reason',
        'admin_comments',
        'submitted_at',

        // A- Basic Information
        'program_title',
        'program_type',
        'coordinator_name',
        'approval_date',

        // B-1: General Objectives
        'general_objectives',

        // B-2: Intended Learning Outcomes (ILOs)
        'ilos_knowledge',      // A- Knowledge and Understanding
        'ilos_intellectual',   // B- Intellectual Skills
        'ilos_professional',   // C- Professional Skills
        'ilos_general',        // D- General Skills

        // B-3: Academic Standards
        'academic_standards',

        // B-4: Reference Points
        'reference_points',

        // B-5: Program Structure
        'program_duration',
        'program_structure',
        'courses_distribution',
        'program_levels_data',

        // B-6: Course Tables
        'required_courses_data',
        'transitional_courses_data',
        'elective_courses_data',

        // B-7: Course Contents
        'course_contents_summary',

        // B-8: Admission Requirements
        'admission_requirements',

        // B-9: Regulatory Rules
        'completion_rules',

        // B-10: Student Assessment Methods
        'student_assessment_methods',

        // B-11: Program Evaluation Summary
        'program_evaluation_summary',

        // B-12: Skill & Knowledge Matrix
        'skill_matrix_data',

        // Legacy fields kept for compatibility
        'vision',
        'mission',
        'ilos',
        'quality_assurance',

        // Signature
        'signatory_name',
        'signatory_title',
        'signatory_date',
    ];

    protected function casts(): array
    {
        return [
            'approval_date'               => 'date',
            'submitted_at'                => 'datetime',
            'signatory_date'              => 'date',

            // JSON fields (structured arrays/objects)
            'general_objectives'          => 'array',
            'ilos_knowledge'              => 'array',
            'ilos_intellectual'           => 'array',
            'ilos_professional'           => 'array',
            'ilos_general'                => 'array',
            'academic_standards'          => 'array',
            'reference_points'            => 'array',
            'program_structure'           => 'array',
            'courses_distribution'        => 'array',
            'program_levels_data'         => 'array',
            'required_courses_data'       => 'array',
            'transitional_courses_data'   => 'array',
            'elective_courses_data'       => 'array',
            'course_contents_summary'     => 'array',
            'admission_requirements'      => 'array',
            'completion_rules'            => 'array',
            'student_assessment_methods'  => 'array',
            'program_evaluation_summary'  => 'array',
            'skill_matrix_data'           => 'array',
        ];
    }

    public static function statusLabels(): array
    {
        return [
            self::STATUS_DRAFT        => 'Draft',
            self::STATUS_UNDER_REVIEW => 'Under Review',
            self::STATUS_APPROVED     => 'Approved',
            self::STATUS_REJECTED     => 'Rejected',
        ];
    }

    public function getStatusLabelAttribute(): string
    {
        return self::statusLabels()[$this->status] ?? $this->status;
    }

    public function academicProgram()
    {
        return $this->belongsTo(AcademicProgram::class);
    }

    public function learningOutcomes()
    {
        return $this->hasMany(LearningOutcome::class);
    }

    public function programLevels()
    {
        return $this->hasMany(ProgramLevel::class);
    }

    public function programCourses()
    {
        return $this->hasMany(ProgramCourse::class);
    }

    public function evaluationMethods()
    {
        return $this->hasMany(ProgramEvaluationMethod::class);
    }
}
