<?php

namespace App\Actions;

use App\Models\AcademicProgram;
use Illuminate\Support\Facades\DB;

class CreateAcademicProgramAction
{
    public function execute(array $data): AcademicProgram
    {
        return DB::transaction(function () use ($data) {
            return AcademicProgram::create($data);
        });
    }
}
