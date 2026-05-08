<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AnnualFacultyPlan extends Model
{
    protected $fillable = [
        'user_id', 'academic_year', 'status',
        'courses_to_teach', 'courses_to_develop',
        'planned_research', 'research_funding',
        'university_activities', 'university_other',
        'community_consultations', 'community_other',
        'teaching_development', 'other_development',
        'signatory_name', 'signatory_date',
        'rejection_reason', 'approved_by', 'approved_at',
    ];

    protected function casts(): array
    {
        return [
            'courses_to_teach'       => 'array',
            'courses_to_develop'     => 'array',
            'planned_research'       => 'array',
            'research_funding'       => 'array',
            'university_activities'  => 'array',
            'university_other'       => 'array',
            'community_consultations'=> 'array',
            'community_other'        => 'array',
            'teaching_development'   => 'array',
            'other_development'      => 'array',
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
            'draft'        => 'Draft',
            'submitted'    => 'Submitted',
            'approved'     => 'Approved',
            'rejected'     => 'Rejected',
            default        => ucfirst($this->status),
        };
    }
}
