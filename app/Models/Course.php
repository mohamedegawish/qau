<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Translatable\HasTranslations;

class Course extends Model
{
    use SoftDeletes, HasTranslations;

    public $translatable = ['name', 'description'];

    protected $fillable = [
        'department_id',
        'code',
        'name',
        'credits',
        'description',
        'course_type',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'credits'   => 'integer',
        ];
    }

    public static function courseTypeLabels(): array
    {
        return [
            'required'     => 'Required',
            'elective'     => 'Elective',
            'transitional' => 'Transitional',
        ];
    }

    public function getCourseTypeLabelAttribute(): string
    {
        return self::courseTypeLabels()[$this->course_type] ?? $this->course_type;
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function instructors()
    {
        return $this->belongsToMany(User::class, 'course_assignments')
            ->withPivot(['assigned_by', 'academic_year', 'semester', 'status'])
            ->withTimestamps();
    }

    public function doctors()
    {
        return $this->instructors();
    }

    public function content()
    {
        return $this->hasOne(CourseContent::class);
    }

    public function courseSpecification()
    {
        return $this->hasOne(CourseSpecification::class);
    }

    public function courseReports()
    {
        return $this->hasMany(CourseReport::class);
    }

    public function ilos()
    {
        return $this->hasMany(CourseIlo::class);
    }
}
