<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Translatable\HasTranslations;

use Illuminate\Database\Eloquent\Model;

class ProgramLevel extends Model
{
    use SoftDeletes, HasTranslations;

    public $translatable = ['name'];

        protected $fillable = ['program_specification_id', 'name', 'required_credits'];

    public function programSpecification()
    {
        return $this->belongsTo(ProgramSpecification::class);
    }

    public function programCourses()
    {
        return $this->hasMany(ProgramCourse::class);
    }

}
