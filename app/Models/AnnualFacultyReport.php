<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AnnualFacultyReport extends Model
{
    protected $fillable = [
        'user_id', 'academic_year', 'report_number', 'status',
        'undergraduate_courses', 'described_courses', 'submitted_course_reports',
        'converted_to_elearning', 'submitted_annual_plan', 'has_cv_online',
        'postgraduate_courses',
        'published_research_count', 'authored_books_count', 'translated_books_count',
        'supervised_theses_count', 'research_projects_count', 'seminars_count', 'conferences_count',
        'university_committees', 'community_activities',
        'performance_development',
        'signatory_name', 'signatory_date',
        'rejection_reason', 'approved_by', 'approved_at',
    ];

    protected function casts(): array
    {
        return [
            'undergraduate_courses'  => 'array',
            'postgraduate_courses'   => 'array',
            'university_committees'  => 'array',
            'community_activities'   => 'array',
            'described_courses'      => 'boolean',
            'submitted_course_reports' => 'boolean',
            'converted_to_elearning' => 'boolean',
            'submitted_annual_plan'  => 'boolean',
            'has_cv_online'          => 'boolean',
            'signatory_date'         => 'date',
            'approved_at'            => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'draft'     => 'Draft',
            'submitted' => 'Submitted',
            'approved'  => 'Approved',
            'rejected'  => 'Rejected',
            default     => ucfirst($this->status),
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'draft'     => '#64748b',
            'submitted' => '#f59e0b',
            'approved'  => '#10b981',
            'rejected'  => '#ef4444',
            default     => '#64748b',
        };
    }
}
