<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Translatable\HasTranslations;

use Illuminate\Database\Eloquent\Model;

class Faculty extends Model
{
    use SoftDeletes, HasTranslations;

    public $translatable = ['name'];

        protected $fillable = ['university_id', 'name'];

    public function university()
    {
        return $this->belongsTo(University::class);
    }

    public function departments()
    {
        return $this->hasMany(Department::class);
    }

}
