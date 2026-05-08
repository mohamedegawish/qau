<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;

use Illuminate\Database\Eloquent\Model;

class SkillMatrix extends Model
{
    use SoftDeletes;

        protected $fillable = ['program_specification_id', 'program_course_id', 'learning_outcome_id'];

    public function programSpecification()
    {
        return $this->belongsTo(ProgramSpecification::class);
    }

    public function programCourse()
    {
        return $this->belongsTo(ProgramCourse::class);
    }

    public function learningOutcome()
    {
        return $this->belongsTo(LearningOutcome::class);
    }

}
