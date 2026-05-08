<?php

namespace App\Services;

use App\Models\University;
use App\Models\Faculty;
use App\Models\Department;
use App\Models\AcademicProgram;
use App\Models\ProgramSpecification;
use Illuminate\Support\Facades\DB;

class ProgramSpecificationService
{
    /**
     * Create the basic academic structure
     */
    public function setupBasicStructure(array $data)
    {
        return DB::transaction(function () use ($data) {
            $university = University::firstOrCreate(['name' => $data['university_name']]);
            
            $faculty = Faculty::firstOrCreate([
                'university_id' => $university->id,
                'name' => $data['faculty_name']
            ]);
            
            $department = Department::firstOrCreate([
                'faculty_id' => $faculty->id,
                'name' => $data['department_name']
            ]);
            
            $program = AcademicProgram::firstOrCreate([
                'department_id' => $department->id,
                'name' => $data['program_name'],
                'degree' => $data['degree'] ?? 'Bachelor',
                'total_credits' => $data['total_credits'] ?? 0,
            ]);

            return $program;
        });
    }

    /**
     * Initialize Program Specification Form 13
     */
    public function initializeSpecification(AcademicProgram $program, array $specificationData)
    {
        return DB::transaction(function () use ($program, $specificationData) {
            return ProgramSpecification::updateOrCreate(
                ['academic_program_id' => $program->id],
                $specificationData
            );
        });
    }
}
