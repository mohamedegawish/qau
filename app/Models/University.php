<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Translatable\HasTranslations;

use Illuminate\Database\Eloquent\Model;

class University extends Model
{
    use SoftDeletes, HasTranslations;

    public $translatable = ['name', 'description'];

        protected $fillable = ['name', 'description'];

    public function faculties()
    {
        return $this->hasMany(Faculty::class);
    }

}
