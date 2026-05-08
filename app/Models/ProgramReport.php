<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Translatable\HasTranslations;

class ProgramReport extends Model
{
    use SoftDeletes, HasTranslations;

    const STATUS_DRAFT        = 'draft';
    const STATUS_UNDER_REVIEW = 'under_review';
    const STATUS_APPROVED     = 'approved';
    const STATUS_REJECTED     = 'rejected';

    public $translatable = [
        'program_title',
        'specialty',
    ];

    protected $fillable = [
        'academic_program_id',
        'academic_year',
        'status',
        'rejection_reason',
        'admin_comments',
        'submitted_at',
        
        'program_title',
        'specialty',
        'duration',
        'credit_hours',
        'examiners_committee_basis',
        'external_examiner_system',
        
        'statistics_data',
        'academic_standards_data',
        'student_assessment_data',
        'learning_resources_data',
        'quality_management_data',
        'development_proposals_data',
        
        'signatory_name',
        'signatory_date',
    ];

    protected function casts(): array
    {
        return [
            'submitted_at'               => 'datetime',
            'signatory_date'             => 'date',
            'examiners_committee_basis'  => 'array',
            'external_examiner_system'   => 'array',
            'statistics_data'            => 'array',
            'academic_standards_data'    => 'array',
            'student_assessment_data'    => 'array',
            'learning_resources_data'    => 'array',
            'quality_management_data'    => 'array',
            'development_proposals_data' => 'array',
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
}
