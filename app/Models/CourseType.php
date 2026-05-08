<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Translatable\HasTranslations;

use Illuminate\Database\Eloquent\Model;

class CourseType extends Model
{
    use SoftDeletes, HasTranslations;

    public $translatable = ['name'];

        protected $fillable = ['name'];

    public function programCourses()
    {
        return $this->hasMany(ProgramCourse::class);
    }

}
