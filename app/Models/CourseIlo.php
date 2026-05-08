<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CourseIlo extends Model
{
    protected $fillable = ['course_id', 'category', 'code', 'description'];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }
}
