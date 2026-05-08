<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;

use Illuminate\Database\Eloquent\Model;

class ProgramCourse extends Model
{
    use SoftDeletes;

        protected $fillable = [
        'program_specification_id', 'course_id', 'course_type_id', 'program_level_id',
        'semester', 'hours_theory', 'hours_exercise', 'hours_practical', 'total_credits'
    ];

    public function programSpecification()
    {
        return $this->belongsTo(ProgramSpecification::class);
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function courseType()
    {
        return $this->belongsTo(CourseType::class);
    }

    public function programLevel()
    {
        return $this->belongsTo(ProgramLevel::class);
    }

}
