<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Translatable\HasTranslations;

use Illuminate\Database\Eloquent\Model;

class LearningOutcome extends Model
{
    use SoftDeletes, HasTranslations;

    public $translatable = ['description'];

        protected $fillable = ['program_specification_id', 'type', 'code', 'description'];

    public function programSpecification()
    {
        return $this->belongsTo(ProgramSpecification::class);
    }

}
