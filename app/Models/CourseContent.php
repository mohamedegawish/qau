<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CourseContent extends Model
{
    const STATUS_NOT_STARTED        = 'not_started';
    const STATUS_IN_PROGRESS        = 'in_progress';
    const STATUS_SUBMITTED          = 'submitted';
    const STATUS_APPROVED           = 'approved';
    const STATUS_REJECTED           = 'rejected';
    const STATUS_REVISION_REQUESTED = 'revision_requested';

    protected $fillable = [
        'course_id',
        'objectives',
        'ilos',
        'weekly_plan',
        'textbooks',
        'assessment_methods',
        'teaching_methods',
        'status',
        'rejection_comment',
        'revision_comment',
        'submitted_by',
        'reviewed_by',
        'submitted_at',
        'reviewed_at',
    ];

    protected function casts(): array
    {
        return [
            'ilos'         => 'array',
            'weekly_plan'  => 'array',
            'submitted_at' => 'datetime',
            'reviewed_at'  => 'datetime',
        ];
    }

    public static function statusLabels(): array
    {
        return [
            self::STATUS_NOT_STARTED        => 'Not Started',
            self::STATUS_IN_PROGRESS        => 'In Progress',
            self::STATUS_SUBMITTED          => 'Submitted',
            self::STATUS_APPROVED           => 'Approved',
            self::STATUS_REJECTED           => 'Rejected',
            self::STATUS_REVISION_REQUESTED => 'Revision Requested',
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

    public function submittedBy()
    {
        return $this->belongsTo(User::class, 'submitted_by');
    }

    public function reviewedBy()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }
}
