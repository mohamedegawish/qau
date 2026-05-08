<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Translatable\HasTranslations;

use Illuminate\Database\Eloquent\Model;

class ProgramEvaluationMethod extends Model
{
    use SoftDeletes, HasTranslations;

    public $translatable = ['method', 'sample'];

        protected $fillable = ['program_specification_id', 'stakeholder_id', 'method', 'sample'];

    public function programSpecification()
    {
        return $this->belongsTo(ProgramSpecification::class);
    }

    public function stakeholder()
    {
        return $this->belongsTo(ProgramEvaluationStakeholder::class, 'stakeholder_id');
    }

}
