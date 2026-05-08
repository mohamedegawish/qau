<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Translatable\HasTranslations;
use Illuminate\Database\Eloquent\Model;

class AcademicProgram extends Model
{
    use SoftDeletes, HasTranslations;

    const TYPE_SINGLE = 'single';
    const TYPE_DOUBLE = 'double';
    const TYPE_JOINT  = 'joint';

    public $translatable = ['name', 'description'];

    protected $fillable = [
        'department_id',
        'head_id',
        'name',
        'description',
        'degree',
        'total_credits',
        'program_type',
        'approval_date',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'approval_date' => 'date',
            'is_active'     => 'boolean',
        ];
    }

    public static function programTypeLabels(): array
    {
        return [
            self::TYPE_SINGLE => 'Single',
            self::TYPE_DOUBLE => 'Double',
            self::TYPE_JOINT  => 'Joint',
        ];
    }

    public function getProgramTypeLabelAttribute(): string
    {
        return self::programTypeLabels()[$this->program_type] ?? $this->program_type;
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function head()
    {
        return $this->belongsTo(User::class, 'head_id');
    }

    public function programSpecification()
    {
        return $this->hasOne(ProgramSpecification::class);
    }

    public function programReports()
    {
        return $this->hasMany(ProgramReport::class);
    }
}
