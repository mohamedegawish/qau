<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Translatable\HasTranslations;
use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    use SoftDeletes, HasTranslations;

    public $translatable = ['name'];

    protected $fillable = [
        'faculty_id',
        'head_id',
        'name',
        'description',
        'notes',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function faculty()
    {
        return $this->belongsTo(Faculty::class);
    }

    public function head()
    {
        return $this->belongsTo(User::class, 'head_id');
    }

    public function academicPrograms()
    {
        return $this->hasMany(AcademicProgram::class);
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }
}
