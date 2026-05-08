<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CourseReport extends Model
{
    use SoftDeletes;

    const STATUS_DRAFT        = 'draft';
    const STATUS_UNDER_REVIEW = 'under_review';
    const STATUS_APPROVED     = 'approved';
    const STATUS_REJECTED     = 'rejected';

    protected $fillable = [
        'course_id', 'status', 'rejection_reason', 'admin_comments', 'submitted_at',
        'academic_year', 'basic_info', 'student_statistics', 'teaching_info',
        'resources_info', 'admin_constraints', 'student_evaluation_results',
        'external_reviewer_comments', 'development_implementation', 'action_plan',
        'improvement_proposals', 'difficulties', 'course_effectiveness',
        'signatory_name', 'signatory_date'
    ];

    protected function casts(): array
    {
        return [
            'submitted_at'                => 'datetime',
            'signatory_date'              => 'date',
            'basic_info'                  => 'array',
            'student_statistics'          => 'array',
            'teaching_info'               => 'array',
            'resources_info'              => 'array',
            'development_implementation'  => 'array',
            'action_plan'                 => 'array',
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

    public function course()
    {
        return $this->belongsTo(Course::class);
    }
}
