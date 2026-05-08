<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CourseSpecification extends Model
{
    use SoftDeletes;

    const STATUS_DRAFT        = 'draft';
    const STATUS_UNDER_REVIEW = 'under_review';
    const STATUS_APPROVED     = 'approved';
    const STATUS_REJECTED     = 'rejected';

    protected $fillable = [
        'course_id', 'status', 'rejection_reason', 'admin_comments', 'submitted_at',
        'academic_year', 'basic_info', 'course_objectives',
        'ilos_knowledge', 'ilos_intellectual', 'ilos_professional', 'ilos_general',
        'course_content', 'teaching_methods', 'teaching_methods_limited',
        'assessment_methods', 'assessment_schedule', 'assessment_weighting',
        'references', 'reference_items', 'skills_matrix', 'prerequisites', 'signatory_name', 'signatory_date',
    ];

    protected function casts(): array
    {
        return [
            'submitted_at'        => 'datetime',
            'signatory_date'      => 'date',
            'basic_info'          => 'array',
            'ilos_knowledge'      => 'array',
            'ilos_intellectual'   => 'array',
            'ilos_professional'   => 'array',
            'ilos_general'        => 'array',
            'course_content'      => 'array',
            'teaching_methods'    => 'array',
            'assessment_methods'  => 'array',
            'assessment_schedule' => 'array',
            'assessment_weighting'=> 'array',
            'reference_items'     => 'array',
            'prerequisites'       => 'array',
            'skills_matrix'       => 'array',
        ];
    }

    /**
     * @return list<string>
     */
    public static function normalizeIloList(mixed $value): array
    {
        if (is_array($value)) {
            return array_values(array_unique(array_filter(array_map('trim', $value), fn ($s) => $s !== '')));
        }
        if (is_string($value) && $value !== '') {
            return array_values(array_unique(array_filter(array_map('trim', explode(',', $value)), fn ($s) => $s !== '')));
        }

        return [];
    }

    public static function formatIloCellForDisplay(mixed $cell): string
    {
        $list = self::normalizeIloList($cell);

        return implode(', ', $list);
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
