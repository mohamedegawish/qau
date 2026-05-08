<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Translatable\HasTranslations;

use Illuminate\Database\Eloquent\Model;

class ProgramEvaluationStakeholder extends Model
{
    use SoftDeletes, HasTranslations;

    public $translatable = ['name'];

        protected $fillable = ['name'];

    public function evaluationMethods()
    {
        return $this->hasMany(ProgramEvaluationMethod::class, 'stakeholder_id');
    }

}
